<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventBlacklist;
use App\Models\Registration;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Services\BracketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * Level 1: Daftar event turnamen beserta ringkasan jumlah pendaftar.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->filled('tournament_id')) {
            return redirect()->route('admin.registrations.tournament', [
                'tournament' => $request->query('tournament_id'),
                'status' => $request->query('status'),
            ]);
        }

        $search = trim((string) $request->query('q', ''));
        $statusFilter = $request->query('status');

        $tournaments = Tournament::with('game')
            ->withCount([
                'registrations',
                'registrations as pending_count' => fn ($q) => $q->where('status', 'pending'),
                'registrations as approved_count' => fn ($q) => $q->where('status', 'approved'),
            ])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter))
            ->orderByDesc('start_date')
            ->paginate(12)
            ->withQueryString();

        return view('admin.registrations.index', compact('tournaments', 'search', 'statusFilter'));
    }

    /**
     * Level 2: Daftar tim pendaftar pada satu event turnamen.
     */
    public function byTournament(Request $request, Tournament $tournament): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $tournament->load('game');

        $registrations = Registration::with([
            'tournament.game',
            'team.captain',
            'team.acceptedMembers.user',
            'payment',
        ])
            ->where('tournament_id', $tournament->id)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('team', function ($tq) use ($search) {
                    $tq->where('name', 'like', "%{$search}%")
                        ->orWhereHas('captain', fn ($cq) => $cq->where('name', 'like', "%{$search}%")->orWhere('nickname', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.registrations.event', compact('tournament', 'registrations', 'status', 'search'));
    }

    /**
     * Level 3: Detail tim pendaftar beserta daftar pemain yang berpartisipasi.
     */
    public function show(Registration $registration): View
    {
        $registration->load([
            'tournament.game',
            'team.captain',
            'team.acceptedMembers.user',
            'payment',
        ]);

        return view('admin.registrations.show', compact('registration'));
    }

    public function approve(Request $request, Registration $registration): RedirectResponse
    {
        $registration->load(['tournament', 'team.captain', 'payment']);

        if ($registration->team->is_blacklisted || $registration->team->captain->is_blacklisted) {
            return back()->with('error', 'Tim atau kapten tim sedang berstatus blacklist.');
        }

        $eventBlacklisted = Schema::hasTable('event_blacklists')
            ? EventBlacklist::where('tournament_id', $registration->tournament_id)
                ->where('is_active', true)
                ->where(function ($q) use ($registration) {
                    $q->where('team_id', $registration->team_id)
                        ->orWhere('user_id', $registration->team->captain_id);
                })
                ->exists()
            : false;

        if ($eventBlacklisted) {
            return back()->with('error', 'Tim atau kapten tim sedang di-blacklist pada event ini.');
        }

        $tournament = $registration->tournament;

        if ($tournament->isPaid() && (!$registration->payment || $registration->payment->status !== 'paid')) {
            return back()->with('error', "Tim {$registration->team->name} belum menyelesaikan pembayaran ({$tournament->formattedFee()}) pada event berbayar.");
        }
        $approvedCount = $tournament->approvedRegistrations()->count();

        if ($registration->status === 'approved') {
            return back()->with('success', "Tim {$registration->team->name} sudah berstatus Diterima (Approved).");
        }

        if ($approvedCount >= $tournament->max_teams) {
            return back()->with('error', "Kuota maksimal tim ({$tournament->max_teams}) untuk turnamen ini sudah penuh.");
        }

        $requestedWave = $request->input('wave_number') ?: $registration->wave_number;
        $assignedWave = null;

        if ($requestedWave) {
            $waveNum = (int) $requestedWave;
            if ($waveNum < 1 || $waveNum > 10) {
                return back()->with('error', 'Nomor Wave harus berada di antara Wave 1 sampai Wave 10.');
            }
            $waveCount = $tournament->approvedRegistrations()
                ->where('wave_number', $waveNum)
                ->count();
            if ($waveCount >= 10) {
                return back()->with('error', "Wave {$waveNum} sudah penuh (maksimal 10 tim per Wave).");
            }
            $assignedWave = $waveNum;
        } else {
            for ($w = 1; $w <= 10; $w++) {
                $count = $tournament->approvedRegistrations()->where('wave_number', $w)->count();
                if ($count < 10) {
                    $assignedWave = $w;
                    break;
                }
            }
        }

        $registration->update([
            'status' => 'approved',
            'wave_number' => $assignedWave,
            'admin_note' => $request->input('admin_note') ?: 'Pendaftaran disetujui panitia.',
        ]);

        $waveMsg = $assignedWave ? " ke Wave {$assignedWave}" : '';

        return back()->with('success', "Tim {$registration->team->name} berhasil disetujui (Approved){$waveMsg}.");
    }

    public function reject(Request $request, Registration $registration): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:500'],
        ]);

        $registration->update([
            'status' => 'rejected',
            'admin_note' => $validated['admin_note'],
        ]);

        return back()->with('success', "Pendaftaran tim {$registration->team->name} ditolak (Rejected).");
    }

    public function disqualify(Request $request, Registration $registration, BracketService $bracketService): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $registration->load(['tournament', 'team']);

        $registration->update([
            'status' => 'disqualified',
            'admin_note' => $validated['admin_note'] ?: 'Didiskualifikasi oleh panitia karena pelanggaran aturan.',
        ]);

        if ($registration->tournament->status === 'ongoing') {
            $bracketService->handleDisqualificationWalkover($registration);
        }

        return back()->with('success', "Tim {$registration->team->name} telah didiskualifikasi.");
    }

    public function rejectOrDisqualify(Request $request, Registration $registration, BracketService $bracketService): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:rejected,disqualified'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['action'] === 'rejected') {
            if (empty(trim((string) ($validated['admin_note'] ?? '')))) {
                return back()->with('error', 'Alasan penolakan wajib diisi jika memilih Tolak.');
            }

            return $this->reject($request, $registration);
        }

        return $this->disqualify($request, $registration, $bracketService);
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->load(['team']);

        $inBracket = TournamentMatch::where('tournament_id', $registration->tournament_id)
            ->where(function ($query) use ($registration) {
                $query->where('team1_id', $registration->team_id)
                    ->orWhere('team2_id', $registration->team_id);
            })
            ->exists();

        if ($inBracket) {
            return back()->with('error', 'Pendaftaran tidak dapat dihapus karena tim sudah masuk ke bracket pertandingan. Gunakan Tolak / DQ untuk mendiskualifikasi.');
        }

        $teamName = $registration->team->name;
        $registration->delete();

        return back()->with('success', "Pendaftaran tim {$teamName} berhasil dibatalkan dan dihapus.");
    }
}
