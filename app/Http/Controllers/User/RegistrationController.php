<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\EventBlacklist;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Services\MidtransPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('user.tournaments.index');
    }

    public function store(Request $request, Tournament $tournament, MidtransPaymentService $paymentService): RedirectResponse
    {
        $user = Auth::user();
        $team = Team::with(['game', 'acceptedMembers.user'])->where('captain_id', $user->id)->first();

        if (!$team) {
            return back()->with('error', 'Hanya kapten tim yang dapat mendaftarkan tim ke turnamen.');
        }

        if ($tournament->status !== 'open') {
            return back()->with('error', 'Pendaftaran untuk turnamen ini belum dibuka atau sudah ditutup.');
        }

        if ((int) $team->game_id !== (int) $tournament->game_id) {
            return back()->with('error', 'Divisi game tim tidak sesuai dengan turnamen ini.');
        }

        $requiredSize = (int) ($tournament->game->team_size ?? 5);
        $acceptedCount = $team->acceptedMembers->count();

        if ($acceptedCount !== $requiredSize) {
            return back()->with('error', "Jumlah anggota aktif tim harus tepat {$requiredSize} pemain (saat ini: {$acceptedCount} pemain).");
        }

        if ($team->is_blacklisted || $user->is_blacklisted) {
            return back()->with('error', 'Tim atau akun Anda sedang berstatus blacklist.');
        }

        $blacklistedMember = $team->acceptedMembers->first(fn ($m) => (bool) ($m->user?->is_blacklisted));
        if ($blacklistedMember) {
            return back()->with('error', 'Salah satu anggota tim Anda berstatus blacklist.');
        }

        $participatingUserIds = collect([$user->id])
            ->merge($team->acceptedMembers->pluck('user_id'))
            ->filter()
            ->unique()
            ->values();

        $eventBlacklist = Schema::hasTable('event_blacklists')
            ? EventBlacklist::where('tournament_id', $tournament->id)
                ->where('is_active', true)
                ->where(function ($q) use ($team, $participatingUserIds) {
                    $q->where('team_id', $team->id)
                        ->orWhereIn('user_id', $participatingUserIds);
                })
                ->latest()
                ->first()
            : null;

        if ($eventBlacklist) {
            return back()->with('error', $eventBlacklist->warning_message);
        }

        if ($tournament->approvedRegistrations()->count() >= $tournament->max_teams) {
            return back()->with('error', 'Kuota tim maksimal pada turnamen ini sudah penuh.');
        }

        if (Registration::where('tournament_id', $tournament->id)->where('team_id', $team->id)->exists()) {
            return back()->with('error', 'Tim Anda sudah terdaftar pada turnamen ini.');
        }

        $waveNumber = $request->input('wave_number');
        if ($waveNumber !== null && $waveNumber !== '') {
            $waveNum = (int) $waveNumber;
            if ($waveNum < 1 || $waveNum > 10) {
                return back()->with('error', 'Pilihan Wave harus antara Wave 1 sampai Wave 10.');
            }
            $waveApprovedCount = $tournament->approvedRegistrations()->where('wave_number', $waveNum)->count();
            if ($waveApprovedCount >= 10) {
                return back()->with('error', "Slot tim untuk Wave {$waveNum} sudah penuh (maksimal 10 tim).");
            }
        } else {
            $waveNumber = null;
        }

        $registration = Registration::create([
            'tournament_id' => $tournament->id,
            'team_id' => $team->id,
            'wave_number' => $waveNumber,
            'status' => 'pending',
        ]);

        if ($tournament->isPaid()) {
            $payment = $paymentService->createInvoiceForRegistration($registration, (int) $user->id);

            return redirect()->route('user.payments.show', $payment)
                ->with('success', "Tim {$team->name} terdaftar di {$tournament->name}. Silakan selesaikan pembayaran {$tournament->formattedFee()} melalui Midtrans Sandbox.");
        }

        return redirect()->route('user.tournaments.index')
            ->with('success', "Tim {$team->name} berhasil didaftarkan ke {$tournament->name}. Menunggu verifikasi panitia.");
    }
}
