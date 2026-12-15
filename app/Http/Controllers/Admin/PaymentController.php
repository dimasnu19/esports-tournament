<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Tournament;
use App\Services\SandboxPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $tournamentId = $request->query('tournament_id');
        $status = $request->query('status');

        $tournaments = Tournament::where('event_type', 'paid')
            ->orWhereHas('payments')
            ->orderBy('name')
            ->get();

        $payments = Payment::with(['tournament', 'team.captain', 'registration'])
            ->when($tournamentId, fn ($q) => $q->where('tournament_id', $tournamentId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $summary = [
            'total_paid_amount' => (int) Payment::where('status', 'paid')->sum('amount'),
            'paid_count' => Payment::where('status', 'paid')->count(),
            'pending_count' => Payment::whereIn('status', ['unpaid', 'pending'])->count(),
            'failed_count' => Payment::whereIn('status', ['failed', 'expired'])->count(),
        ];

        return view('admin.payments.index', compact(
            'payments',
            'tournaments',
            'tournamentId',
            'status',
            'summary'
        ));
    }

    public function simulateWebhook(Request $request, Payment $payment, SandboxPaymentService $paymentService): RedirectResponse
    {
        $validated = $request->validate([
            'outcome' => ['required', 'in:paid,failed,expired,reset'],
        ]);

        $paymentService->simulateWebhook($payment, $validated['outcome'], 'Admin Sandbox Simulator');

        $label = match ($validated['outcome']) {
            'paid' => 'Pembayaran ditandai LUNAS (Paid) via Sandbox.',
            'failed' => 'Pembayaran disimulasikan GAGAL (Failed).',
            'expired' => 'Tagihan disimulasikan KEDALUWARSA (Expired).',
            'reset' => 'Tagihan dikembalikan ke status UNPAID untuk uji ulang.',
        };

        return back()->with('success', "{$payment->invoice_code}: {$label}");
    }
}
