<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Tournament;
use App\Services\MidtransPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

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

        $isMidtransConfigured = app(MidtransPaymentService::class)->isConfigured();

        return view('admin.payments.index', compact(
            'payments',
            'tournaments',
            'tournamentId',
            'status',
            'summary',
            'isMidtransConfigured'
        ));
    }

    public function syncStatus(Payment $payment, MidtransPaymentService $paymentService): RedirectResponse
    {
        try {
            $payment = $paymentService->syncTransactionStatus($payment);
        } catch (RuntimeException $e) {
            return back()->with('error', "{$payment->invoice_code}: {$e->getMessage()}");
        }

        $label = match ($payment->status) {
            'paid' => 'Status tersinkron: LUNAS (Paid) di Midtrans.',
            'pending' => 'Status tersinkron: masih PENDING di Midtrans.',
            'expired' => 'Status tersinkron: KEDALUWARSA (Expired) di Midtrans.',
            'failed' => 'Status tersinkron: GAGAL / DIBATALKAN di Midtrans.',
            default => "Status terbaru: {$payment->status}.",
        };

        return back()->with('success', "{$payment->invoice_code}: {$label}");
    }
}
