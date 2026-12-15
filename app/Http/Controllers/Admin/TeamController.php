<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventBlacklist;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Services\BracketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Daftar Event beserta jumlah pendaftar untuk menu Tim & Blacklist.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $tournaments = Tournament::with('game')
            ->withCount([
                'registrations',
                'registrations as approved_count' => fn ($q) => $q->where('status', 'approved'),
                'eventBlacklists as active_blacklists_count' => fn ($q) => $q->where('is_active', true),
            ])
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.teams.index', compact('tournaments', 'search'));
    }

    /**
     * Daftar keseluruhan tim pendaftar pada satu event dan kontrol blacklist berbasis laporan aduan.
     */
    public function byTournament(Request $request, Tournament $tournament): View
    {
        $search = trim((string) $request->query('q', ''));

        $tournament->load('game');

        $registrations = Registration::with([
            'team.captain',
            'team.acceptedMembers.user',
            'payment',
        ])
            ->where('tournament_id', $tournament->id)
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('team', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('captain', fn ($cq) => $cq->where('name', 'like', "%{$search}%")->orWhere('nickname', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $activeBlacklists = EventBlacklist::with(['user', 'reporter'])
            ->where('tournament_id', $tournament->id)
            ->where('is_active', true)
            ->latest()
            ->get()
            ->groupBy('team_id');

        $severityOptions = EventBlacklist::severityOptions();

        return view('admin.teams.event', compact(
            'tournament',
            'registrations',
            'activeBlacklists',
            'severityOptions',
            'search'
        ));
    }

    /**
     * Mengaktifkan blacklist event untuk tim & akun pesertanya setelah admin mengisi laporan aduan.
     */
    public function blacklistForEvent(
        Request $request,
        Tournament $tournament,
        Team $team,
        BracketService $bracketService
    ): RedirectResponse {
        $validated = $request->validate([
            'severity_level' => ['required', 'in:ringan,sedang,berat'],
            'complaint_report' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'severity_level.required' => 'Tingkatan peringatan wajib dipilih.',
            'complaint_report.required' => 'Laporan aduan wajib diisi untuk mengaktifkan blacklist.',
            'complaint_report.min' => 'Laporan aduan minimal 5 karakter.',
        ]);

        $team->load(['captain', 'acceptedMembers.user']);

        $affectedUserIds = collect([$team->captain_id])
            ->merge($team->acceptedMembers->pluck('user_id'))
            ->filter()
            ->unique()
            ->values();

        $warningMessage = EventBlacklist::buildWarningMessage(
            $validated['severity_level'],
            $tournament->name,
            trim($validated['complaint_report'])
        );

        foreach ($affectedUserIds as $userId) {
            EventBlacklist::updateOrCreate(
                [
                    'tournament_id' => $tournament->id,
                    'team_id' => $team->id,
                    'user_id' => $userId,
                ],
                [
                    'reported_by' => auth()->id(),
                    'severity_level' => $validated['severity_level'],
                    'complaint_report' => trim($validated['complaint_report']),
                    'warning_message' => $warningMessage,
                    'is_active' => true,
                ]
            );
        }

        // Batalkan / diskualifikasi pendaftaran aktif tim ini pada event tersebut.
        $registration = Registration::where('tournament_id', $tournament->id)
            ->where('team_id', $team->id)
            ->first();

        if ($registration && in_array($registration->status, ['pending', 'approved'], true)) {
            $wasApproved = $registration->status === 'approved';
            $newStatus = $wasApproved ? 'disqualified' : 'rejected';

            $registration->update([
                'status' => $newStatus,
                'admin_note' => $warningMessage,
            ]);

            if ($wasApproved && $tournament->status === 'ongoing') {
                $bracketService->handleDisqualificationWalkover($registration);
            }
        }

        $severityLabel = EventBlacklist::severityOptions()[$validated['severity_level']]['short'] ?? $validated['severity_level'];

        return back()->with(
            'success',
            "Tim {$team->name} beserta akun pesertanya telah di-blacklist dari event {$tournament->name} dengan {$severityLabel}."
        );
    }

    /**
     * Mencabut status blacklist event untuk tim terkait.
     */
    public function unblacklistForEvent(Tournament $tournament, Team $team): RedirectResponse
    {
        EventBlacklist::where('tournament_id', $tournament->id)
            ->where('team_id', $team->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        return back()->with('success', "Status blacklist tim {$team->name} pada event {$tournament->name} telah dicabut.");
    }

    public function toggleTeamBlacklist(Request $request, Team $team): RedirectResponse
    {
        if (!$team->is_blacklisted) {
            $validated = $request->validate([
                'blacklist_reason' => ['required', 'string', 'max:500'],
            ]);

            $team->update([
                'is_blacklisted' => true,
                'blacklist_reason' => $validated['blacklist_reason'],
            ]);

            return back()->with('success', "Tim {$team->name} berhasil di-blacklist.");
        }

        $team->update([
            'is_blacklisted' => false,
            'blacklist_reason' => null,
        ]);

        return back()->with('success', "Status blacklist tim {$team->name} telah dicabut.");
    }

    public function toggleUserBlacklist(Request $request, User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Akun admin tidak dapat di-blacklist.');
        }

        if (!$user->is_blacklisted) {
            $validated = $request->validate([
                'blacklist_reason' => ['required', 'string', 'max:500'],
            ]);

            $user->update([
                'is_blacklisted' => true,
                'blacklist_reason' => $validated['blacklist_reason'],
            ]);

            return back()->with('success', "Pemain {$user->name} ({$user->nickname}) berhasil di-blacklist.");
        }

        $user->update([
            'is_blacklisted' => false,
            'blacklist_reason' => null,
        ]);

        return back()->with('success', "Status blacklist pemain {$user->name} telah dicabut.");
    }
}
