<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\MidtransPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class PaymentController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('user.tournaments.index');
    }

    public function show(Request $request, Payment $payment, MidtransPaymentService $paymentService): View
    {
        $this->authorizeTeamAccess($payment);

        // Jika pengguna baru kembali dari halaman redirect Midtrans, sinkronkan status terbaru secara otomatis.
        if (
            $payment->status !== 'paid'
            && $request->filled('order_id')
            && $request->query('order_id') === $payment->invoice_code
            && $paymentService->isConfigured()
        ) {
            try {
                $payment = $paymentService->syncTransactionStatus($payment);
            } catch (RuntimeException $e) {
                // Abaikan jika transaksi belum dipilih di sisi Midtrans.
            }
        }

        $payment->load(['tournament.game', 'team.captain', 'registration']);
        $isCaptain = (int) $payment->team->captain_id === (int) Auth::id();
        $isMidtransConfigured = $paymentService->isConfigured();
        $hasClientKey = $paymentService->hasClientKey();
        $clientKey = $paymentService->clientKey();
        $snapScriptUrl = $paymentService->snapScriptUrl();

        return view('landing.participant.payments.show', compact(
            'payment',
            'isCaptain',
            'isMidtransConfigured',
            'hasClientKey',
            'clientKey',
            'snapScriptUrl'
        ));
    }

    public function checkout(Request $request, Payment $payment, MidtransPaymentService $paymentService): RedirectResponse|JsonResponse
    {
        $this->authorizeCaptain($payment);

        if ($payment->status === 'paid') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Invoice ini sudah lunas.',
                    'status' => 'paid',
                ]);
            }

            return redirect()->route('user.payments.show', $payment)
                ->with('success', 'Invoice ini sudah lunas.');
        }

        try {
            $payment = $paymentService->createSnapTransaction($payment, $request->boolean('force_new'));
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return redirect()->route('user.payments.show', $payment)
                ->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'invoice_code' => $payment->invoice_code,
                'snap_token' => $payment->snap_token,
                'redirect_url' => $payment->snap_redirect_url,
                'status' => $payment->status,
            ]);
        }

        return redirect()->route('user.payments.show', $payment)
            ->with('success', 'Sesi pembayaran berhasil dibuat. Silakan selesaikan transaksi melalui jendela pembayaran Midtrans.');
    }

    public function syncStatus(Payment $payment, MidtransPaymentService $paymentService): RedirectResponse
    {
        $this->authorizeCaptain($payment);

        try {
            $payment = $paymentService->syncTransactionStatus($payment);
        } catch (RuntimeException $e) {
            return redirect()->route('user.payments.show', $payment)
                ->with('error', $e->getMessage());
        }

        $message = match ($payment->status) {
            'paid' => "Pembayaran untuk invoice {$payment->invoice_code} telah lunas dan terkonfirmasi. Pendaftaran tim Anda menunggu verifikasi panitia.",
            'pending' => "Status invoice {$payment->invoice_code} masih menunggu penyelesaian pembayaran di Midtrans.",
            'expired' => "Sesi pembayaran untuk invoice {$payment->invoice_code} telah kedaluwarsa. Silakan buat sesi pembayaran baru.",
            'failed' => "Transaksi untuk invoice {$payment->invoice_code} gagal atau dibatalkan. Silakan buat sesi pembayaran baru.",
            default => "Status terbaru untuk invoice {$payment->invoice_code}: {$payment->status}.",
        };

        return redirect()->route('user.payments.show', $payment)
            ->with(in_array($payment->status, ['paid', 'pending'], true) ? 'success' : 'error', $message);
    }

    protected function authorizeTeamAccess(Payment $payment): void
    {
        $userId = (int) Auth::id();
        $team = $payment->team;

        $isCaptain = (int) $team->captain_id === $userId;
        $isMember = $team->acceptedMembers()->where('user_id', $userId)->exists();

        if (!$isCaptain && !$isMember) {
            abort(403, 'Anda tidak memiliki akses ke tagihan pembayaran tim ini.');
        }
    }

    protected function authorizeCaptain(Payment $payment): void
    {
        if ((int) $payment->team->captain_id !== (int) Auth::id()) {
            abort(403, 'Hanya kapten tim yang dapat memproses pembayaran Midtrans.');
        }
    }
}
