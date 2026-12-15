<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Team;
use App\Services\SandboxPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('user.tournaments.index');
    }

    public function show(Payment $payment, SandboxPaymentService $paymentService): View
    {
        $this->authorizeTeamAccess($payment);

        $payment->load(['tournament.game', 'team.captain', 'registration']);
        $methods = $paymentService->availableMethods();
        $isCaptain = (int) $payment->team->captain_id === (int) Auth::id();

        return view('landing.participant.payments.show', compact('payment', 'methods', 'isCaptain'));
    }

    public function checkout(Request $request, Payment $payment, SandboxPaymentService $paymentService): RedirectResponse
    {
        $this->authorizeCaptain($payment);

        if ($payment->status === 'paid') {
            return redirect()->route('user.payments.show', $payment)
                ->with('success', 'Invoice ini sudah lunas.');
        }

        $allowedMethods = implode(',', array_keys($paymentService->availableMethods()));
        $validated = $request->validate([
            'payment_method' => ['required', 'in:' . $allowedMethods],
        ]);

        $paymentService->initializeCheckout($payment, $validated['payment_method']);

        return redirect()->route('user.payments.show', $payment)
            ->with('success', 'Kode pembayaran Sandbox berhasil dibuat. Gunakan Panel Simulator di kanan untuk menguji pembayaran.');
    }

    public function simulate(Request $request, Payment $payment, SandboxPaymentService $paymentService): RedirectResponse
    {
        $this->authorizeCaptain($payment);

        $validated = $request->validate([
            'outcome' => ['required', 'in:paid,failed,expired,reset'],
        ]);

        if ($payment->status === 'paid' && $validated['outcome'] !== 'reset') {
            return redirect()->route('user.payments.show', $payment)
                ->with('success', 'Tagihan sudah berstatus LUNAS (Paid).');
        }

        if (in_array($validated['outcome'], ['paid', 'failed', 'expired'], true) && empty($payment->payment_method)) {
            $paymentService->initializeCheckout($payment, 'qris');
        }

        $paymentService->simulateWebhook($payment->fresh(), $validated['outcome'], 'Peserta Sandbox Simulator');

        $message = match ($validated['outcome']) {
            'paid' => "Simulasi BERHASIL! Invoice {$payment->invoice_code} kini berstatus PAID dan siap diverifikasi panitia.",
            'failed' => "Simulasi GAGAL tercatat untuk {$payment->invoice_code}. Silakan pilih metode lain atau coba lagi.",
            'expired' => "Simulasi EXPIRED tercatat untuk {$payment->invoice_code}. Klik Reset / Pilih Metode untuk membuat tagihan baru.",
            'reset' => "Invoice {$payment->invoice_code} di-reset. Silakan pilih metode pembayaran kembali.",
        };

        return redirect()->route('user.payments.show', $payment)
            ->with($validated['outcome'] === 'paid' || $validated['outcome'] === 'reset' ? 'success' : 'error', $message);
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
            abort(403, 'Hanya kapten tim yang dapat memproses pembayaran Sandbox.');
        }
    }
}
