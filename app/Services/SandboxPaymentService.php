<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Support\Str;

class SandboxPaymentService
{
    /**
     * Daftar channel pembayaran yang tersedia pada simulator sandbox.
     *
     * @return array<string, array{label: string, category: string, prefix: string, fee_note: string}>
     */
    public function availableMethods(): array
    {
        return [
            'qris' => [
                'label' => 'QRIS (All E-Wallet & Mobile Banking)',
                'category' => 'QRIS',
                'prefix' => 'QR-SBX',
                'fee_note' => 'Instan • Scan Simulasi QRIS',
            ],
            'va_bca' => [
                'label' => 'BCA Virtual Account',
                'category' => 'Virtual Account',
                'prefix' => '80777',
                'fee_note' => 'Verifikasi Otomatis Sandbox',
            ],
            'va_bri' => [
                'label' => 'BRI Virtual Account (BRIVA)',
                'category' => 'Virtual Account',
                'prefix' => '88810',
                'fee_note' => 'Verifikasi Otomatis Sandbox',
            ],
            'va_mandiri' => [
                'label' => 'Mandiri Virtual Account',
                'category' => 'Virtual Account',
                'prefix' => '89022',
                'fee_note' => 'Verifikasi Otomatis Sandbox',
            ],
            'ewallet_gopay' => [
                'label' => 'GoPay Sandbox',
                'category' => 'E-Wallet',
                'prefix' => 'GP-901',
                'fee_note' => 'Simulasi Deep-Link / Kode Bayar',
            ],
            'ewallet_dana' => [
                'label' => 'DANA Sandbox',
                'category' => 'E-Wallet',
                'prefix' => 'DN-902',
                'fee_note' => 'Simulasi Deep-Link / Kode Bayar',
            ],
        ];
    }

    /**
     * Membuat tagihan pembayaran baru untuk pendaftaran event berbayar.
     */
    public function createInvoiceForRegistration(Registration $registration, int $userId): Payment
    {
        $tournament = $registration->tournament;
        $invoiceCode = 'INV-MLBB-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        return Payment::updateOrCreate(
            ['registration_id' => $registration->id],
            [
                'tournament_id' => $registration->tournament_id,
                'team_id' => $registration->team_id,
                'user_id' => $userId,
                'invoice_code' => $invoiceCode,
                'payment_gateway' => 'sandbox_sim',
                'amount' => (int) ($tournament->registration_fee ?? 0),
                'status' => 'unpaid',
                'expired_at' => now()->addHours(24),
                'payload' => [
                    'gateway' => 'ArenaPay Sandbox Simulator v1.0',
                    'event' => 'invoice.created',
                    'created_at' => now()->toIso8601String(),
                ],
            ]
        );
    }

    /**
     * Memilih channel pembayaran dan menerbitkan nomor VA / kode QRIS simulasi.
     */
    public function initializeCheckout(Payment $payment, string $method): Payment
    {
        $methods = $this->availableMethods();
        if (!array_key_exists($method, $methods)) {
            $method = 'qris';
        }

        $meta = $methods[$method];
        $randomDigits = (string) random_int(10000000, 99999999);
        $vaOrCode = $method === 'qris'
            ? '00020101021226610014ID.ARENAPAY.SBX0215' . str_replace('-', '', $payment->invoice_code)
            : $meta['prefix'] . $randomDigits;

        $reference = 'SBX-TRX-' . strtoupper(Str::random(8));

        $payment->update([
            'payment_method' => $method,
            'status' => 'pending',
            'va_number' => $vaOrCode,
            'sandbox_reference' => $reference,
            'expired_at' => now()->addHours(24),
            'payload' => [
                'gateway' => 'ArenaPay Sandbox Simulator v1.0',
                'mode' => 'SANDBOX',
                'event' => 'checkout.initialized',
                'method' => $method,
                'method_label' => $meta['label'],
                'payment_code' => $vaOrCode,
                'reference_id' => $reference,
                'amount' => (int) $payment->amount,
                'initialized_at' => now()->toIso8601String(),
            ],
        ]);

        return $payment->fresh();
    }

    /**
     * Menjalankan simulasi webhook callback dari Payment Gateway Sandbox.
     *
     * @param  string  $outcome  Salah satu: paid | failed | expired | reset
     */
    public function simulateWebhook(Payment $payment, string $outcome, ?string $actorLabel = 'Sandbox User Simulator'): Payment
    {
        $signature = hash_hmac(
            'sha256',
            $payment->invoice_code . '|' . $payment->amount . '|' . $outcome,
            (string) config('app.key', 'sandbox-secret')
        );

        $basePayload = is_array($payment->payload) ? $payment->payload : [];

        if ($outcome === 'reset') {
            $payment->update([
                'status' => 'unpaid',
                'payment_method' => null,
                'va_number' => null,
                'sandbox_reference' => null,
                'paid_at' => null,
                'expired_at' => now()->addHours(24),
                'payload' => array_merge($basePayload, [
                    'last_event' => 'invoice.reset',
                    'actor' => $actorLabel,
                    'updated_at' => now()->toIso8601String(),
                ]),
            ]);

            return $payment->fresh();
        }

        if ($outcome === 'paid') {
            $reference = $payment->sandbox_reference ?: ('SBX-TRX-' . strtoupper(Str::random(8)));
            $payment->update([
                'status' => 'paid',
                'payment_method' => $payment->payment_method ?: 'qris',
                'sandbox_reference' => $reference,
                'paid_at' => now(),
                'payload' => array_merge($basePayload, [
                    'gateway' => 'ArenaPay Sandbox Simulator v1.0',
                    'mode' => 'SANDBOX',
                    'last_event' => 'payment.settlement',
                    'status_code' => '200',
                    'transaction_status' => 'settlement',
                    'reference_id' => $reference,
                    'settlement_time' => now()->toIso8601String(),
                    'actor' => $actorLabel,
                    'signature' => $signature,
                ]),
            ]);

            if ($payment->registration && $payment->registration->status === 'pending') {
                $payment->registration->update([
                    'admin_note' => 'Pembayaran lunas terverifikasi via Sandbox (' . $payment->invoice_code . '). Menunggu persetujuan panitia.',
                ]);
            }

            return $payment->fresh();
        }

        $statusCode = $outcome === 'expired' ? '408' : '402';
        $payment->update([
            'status' => $outcome === 'expired' ? 'expired' : 'failed',
            'paid_at' => null,
            'payload' => array_merge($basePayload, [
                'gateway' => 'ArenaPay Sandbox Simulator v1.0',
                'mode' => 'SANDBOX',
                'last_event' => $outcome === 'expired' ? 'payment.expired' : 'payment.failed',
                'status_code' => $statusCode,
                'transaction_status' => $outcome,
                'actor' => $actorLabel,
                'updated_at' => now()->toIso8601String(),
                'signature' => $signature,
            ]),
        ]);

        return $payment->fresh();
    }
}
