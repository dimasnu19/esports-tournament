<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransPaymentService
{
    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function serverKey(): string
    {
        return trim((string) config('services.midtrans.server_key', ''));
    }

    public function clientKey(): string
    {
        return trim((string) config('services.midtrans.client_key', ''));
    }

    public function merchantId(): string
    {
        return trim((string) config('services.midtrans.merchant_id', ''));
    }

    public function isConfigured(): bool
    {
        return $this->serverKey() !== '';
    }

    public function hasClientKey(): bool
    {
        return $this->clientKey() !== '';
    }

    public function snapApiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    public function coreApiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    public function snapScriptUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    /**
     * Membuat tagihan pembayaran baru untuk pendaftaran event berbayar.
     */
    public function createInvoiceForRegistration(Registration $registration, int $userId): Payment
    {
        $tournament = $registration->tournament;
        $invoiceCode = $this->generateInvoiceCode();

        return Payment::updateOrCreate(
            ['registration_id' => $registration->id],
            [
                'tournament_id' => $registration->tournament_id,
                'team_id' => $registration->team_id,
                'user_id' => $userId,
                'invoice_code' => $invoiceCode,
                'payment_gateway' => $this->isProduction() ? 'midtrans_production' : 'midtrans_sandbox',
                'amount' => (int) ($tournament->registration_fee ?? 0),
                'status' => 'unpaid',
                'expired_at' => now()->addHours(24),
                'payload' => [
                    'gateway' => 'Midtrans',
                    'environment' => $this->isProduction() ? 'production' : 'sandbox',
                    'event' => 'invoice.created',
                    'created_at' => now()->toIso8601String(),
                ],
            ]
        );
    }

    /**
     * Meminta Snap Token & Redirect URL ke Midtrans Snap API.
     */
    public function createSnapTransaction(Payment $payment, bool $forceNew = false): Payment
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('Server Key Midtrans belum dikonfigurasi pada file .env (MIDTRANS_SERVER_KEY).');
        }

        if ($payment->status === 'paid') {
            return $payment;
        }

        if (
            !$forceNew
            && !empty($payment->snap_token)
            && $payment->status === 'pending'
            && (!$payment->expired_at || $payment->expired_at->isFuture())
        ) {
            return $payment;
        }

        // Jika sebelumnya gagal/kedaluwarsa atau diminta sesi baru, gunakan order_id baru agar tidak ditolak Midtrans.
        if (in_array($payment->status, ['failed', 'expired'], true) || $forceNew) {
            $payment->update([
                'invoice_code' => $this->generateInvoiceCode(),
                'snap_token' => null,
                'snap_redirect_url' => null,
                'va_number' => null,
                'sandbox_reference' => null,
                'payment_method' => null,
                'status' => 'unpaid',
            ]);
            $payment->refresh();
        }

        $payment->loadMissing(['tournament', 'team.captain', 'user']);

        $grossAmount = max(1, (int) $payment->amount);
        $captain = $payment->team?->captain ?? $payment->user;
        $itemName = Str::limit((string) ($payment->tournament?->name ?? 'Pendaftaran Turnamen MLBB'), 50, '');

        $requestBody = [
            'transaction_details' => [
                'order_id' => $payment->invoice_code,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => [
                [
                    'id' => 'REG-' . $payment->tournament_id,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => $itemName,
                ],
            ],
            'customer_details' => [
                'first_name' => Str::limit((string) ($captain?->name ?? 'Kapten Tim'), 50, ''),
                'email' => (string) ($captain?->email ?? 'peserta@arenaesports.id'),
            ],
            'callbacks' => [
                'finish' => route('user.payments.show', $payment),
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->timeout(20)
            ->post($this->snapApiBaseUrl() . '/transactions', $requestBody);

        if (!$response->successful()) {
            $errorDetail = $response->json('error_messages.0')
                ?? $response->json('status_message')
                ?? $response->body();

            throw new RuntimeException('Gagal membuat transaksi Midtrans Snap: ' . $errorDetail);
        }

        $data = $response->json();
        $snapToken = $data['token'] ?? null;
        $redirectUrl = $data['redirect_url'] ?? null;

        if (empty($snapToken)) {
            throw new RuntimeException('Midtrans tidak mengembalikan Snap Token.');
        }

        $basePayload = is_array($payment->payload) ? $payment->payload : [];

        $payment->update([
            'payment_gateway' => $this->isProduction() ? 'midtrans_production' : 'midtrans_sandbox',
            'status' => 'pending',
            'snap_token' => $snapToken,
            'snap_redirect_url' => $redirectUrl,
            'expired_at' => now()->addHours(24),
            'payload' => array_merge($basePayload, [
                'gateway' => 'Midtrans',
                'environment' => $this->isProduction() ? 'production' : 'sandbox',
                'last_event' => 'snap.created',
                'snap_token' => $snapToken,
                'redirect_url' => $redirectUrl,
                'initialized_at' => now()->toIso8601String(),
            ]),
        ]);

        return $payment->fresh();
    }

    /**
     * Mengambil status transaksi terbaru dari Midtrans Core API (/v2/{order_id}/status),
     * dengan fallback otomatis ke Snap Status API jika Core API dibatasi (403 Access denied).
     */
    public function syncTransactionStatus(Payment $payment): Payment
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('Server Key Midtrans belum dikonfigurasi pada file .env (MIDTRANS_SERVER_KEY).');
        }

        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->timeout(20)
            ->get($this->coreApiBaseUrl() . '/' . urlencode($payment->invoice_code) . '/status');

        $data = $response->json();

        if ($response->status() === 404 || (is_array($data) && ($data['status_code'] ?? null) === '404')) {
            throw new RuntimeException('Transaksi belum dibuat/dipilih di jendela Midtrans. Silakan klik tombol Bayar via Midtrans terlebih dahulu.');
        }

        if ($response->status() === 403) {
            return $this->syncViaSnapStatus($payment);
        }

        if (!$response->successful() || !is_array($data)) {
            $errorDetail = is_array($data)
                ? ($data['status_message'] ?? $data['error'] ?? $response->body())
                : $response->body();

            throw new RuntimeException('Gagal memeriksa status transaksi Midtrans: ' . $errorDetail);
        }

        return $this->applyGatewayNotification($payment, $data, 'Midtrans Status API');
    }

    /**
     * Fallback pemeriksaan status melalui Snap API (/snap/v1/transactions/{token}/status).
     */
    protected function syncViaSnapStatus(Payment $payment): Payment
    {
        if (empty($payment->snap_token)) {
            throw new RuntimeException('Sesi pembayaran Midtrans belum dibuat. Silakan klik "Buat Sesi Pembayaran Midtrans" terlebih dahulu.');
        }

        $snapResponse = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->timeout(20)
            ->get($this->snapApiBaseUrl() . '/transactions/' . urlencode($payment->snap_token) . '/status');

        $snapData = $snapResponse->json();

        if (is_array($snapData) && !empty($snapData['error_messages'])) {
            $msg = (string) ($snapData['error_messages'][0] ?? '');
            if (str_contains(strtolower($msg), 'not been made') || str_contains(strtolower($msg), 'not found')) {
                throw new RuntimeException('Pembayaran belum dilakukan di jendela Midtrans. Silakan buka halaman pembayaran Midtrans dan pilih metode pembayaran terlebih dahulu.');
            }

            throw new RuntimeException('Status Midtrans Snap: ' . $msg);
        }

        if (!$snapResponse->successful() || !is_array($snapData) || empty($snapData['transaction_status'])) {
            $errorDetail = is_array($snapData)
                ? ($snapData['status_message'] ?? $snapData['error'] ?? $snapResponse->body())
                : $snapResponse->body();

            throw new RuntimeException('Gagal memeriksa status transaksi Midtrans Snap: ' . $errorDetail);
        }

        return $this->applyGatewayNotification($payment, $snapData, 'Midtrans Snap Status API');
    }

    /**
     * Memverifikasi signature_key SHA-512 pada HTTP Notification Webhook dari Midtrans.
     */
    public function verifyWebhookSignature(array $notification): bool
    {
        $serverKey = $this->serverKey();
        if ($serverKey === '') {
            return false;
        }

        $orderId = (string) ($notification['order_id'] ?? '');
        $statusCode = (string) ($notification['status_code'] ?? '');
        $grossAmount = (string) ($notification['gross_amount'] ?? '');
        $signatureKey = (string) ($notification['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Memproses payload status transaksi dari Midtrans Webhook maupun Status API.
     */
    public function applyGatewayNotification(Payment $payment, array $data, string $source = 'Midtrans Webhook'): Payment
    {
        $txStatus = strtolower((string) ($data['transaction_status'] ?? 'pending'));
        $fraudStatus = strtolower((string) ($data['fraud_status'] ?? 'accept'));

        $mappedStatus = match ($txStatus) {
            'settlement' => 'paid',
            'capture' => $fraudStatus === 'challenge' ? 'pending' : ($fraudStatus === 'deny' ? 'failed' : 'paid'),
            'pending' => 'pending',
            'expire' => 'expired',
            'deny', 'cancel', 'failure' => 'failed',
            default => $payment->status,
        };

        $resolvedMethod = $this->resolvePaymentMethod($data, $payment->payment_method);
        $resolvedVa = $this->resolvePaymentCode($data, $payment->va_number);
        $transactionId = $data['transaction_id'] ?? $payment->sandbox_reference;

        $basePayload = is_array($payment->payload) ? $payment->payload : [];

        $updateData = [
            'payment_gateway' => $this->isProduction() ? 'midtrans_production' : 'midtrans_sandbox',
            'status' => $mappedStatus,
            'payment_method' => $resolvedMethod,
            'va_number' => $resolvedVa,
            'sandbox_reference' => $transactionId,
            'payload' => array_merge($basePayload, [
                'gateway' => 'Midtrans',
                'environment' => $this->isProduction() ? 'production' : 'sandbox',
                'last_event' => 'midtrans.' . $txStatus,
                'source' => $source,
                'status_code' => $data['status_code'] ?? null,
                'transaction_status' => $txStatus,
                'fraud_status' => $data['fraud_status'] ?? null,
                'payment_type' => $data['payment_type'] ?? null,
                'transaction_id' => $transactionId,
                'settlement_time' => $data['settlement_time'] ?? null,
                'updated_at' => now()->toIso8601String(),
            ]),
        ];

        if ($mappedStatus === 'paid') {
            $updateData['paid_at'] = $payment->paid_at ?? now();
        } elseif (in_array($mappedStatus, ['failed', 'expired'], true)) {
            $updateData['paid_at'] = null;
        }

        $payment->update($updateData);

        if ($mappedStatus === 'paid' && $payment->registration && $payment->registration->status === 'pending') {
            $payment->registration->update([
                'admin_note' => 'Pembayaran lunas terverifikasi via Midtrans (' . $payment->invoice_code . '). Menunggu persetujuan panitia.',
            ]);
        }

        return $payment->fresh();
    }

    protected function resolvePaymentMethod(array $data, ?string $fallback): ?string
    {
        $paymentType = $data['payment_type'] ?? null;
        if (!$paymentType) {
            return $fallback;
        }

        if ($paymentType === 'bank_transfer') {
            if (!empty($data['va_numbers'][0]['bank'])) {
                return strtolower((string) $data['va_numbers'][0]['bank']) . '_va';
            }
            if (!empty($data['permata_va_number'])) {
                return 'permata_va';
            }
        }

        return (string) $paymentType;
    }

    protected function resolvePaymentCode(array $data, ?string $fallback): ?string
    {
        if (!empty($data['va_numbers'][0]['va_number'])) {
            return (string) $data['va_numbers'][0]['va_number'];
        }
        if (!empty($data['permata_va_number'])) {
            return (string) $data['permata_va_number'];
        }
        if (!empty($data['bill_key'])) {
            $biller = !empty($data['biller_code']) ? $data['biller_code'] . ' / ' : '';

            return $biller . $data['bill_key'];
        }
        if (!empty($data['payment_code'])) {
            return (string) $data['payment_code'];
        }

        return $fallback;
    }

    protected function generateInvoiceCode(): string
    {
        return 'INV-MLBB-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
    }
}
