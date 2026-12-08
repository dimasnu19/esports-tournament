<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Tournament;
use App\Services\BracketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $tournamentId = $request->query('tournament_id');
        $status = $request->query('status');

        $tournaments = Tournament::orderBy('name')->get();

        $registrations = Registration::with([
            'tournament.game',
            'team.captain',
            'team.acceptedMembers.user',
        ])
            ->when($tournamentId, fn ($q) => $q->where('tournament_id', $tournamentId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12);

        return view('admin.registrations.index', compact('registrations', 'tournaments', 'tournamentId', 'status'));
    }

    public function approve(Request $request, Registration $registration): RedirectResponse
    {
        $registration->load(['tournament', 'team.captain']);

        if ($registration->team->is_blacklisted || $registration->team->captain->is_blacklisted) {
            return back()->with('error', 'Tim atau kapten tim sedang berstatus blacklist.');
        }

        $tournament = $registration->tournament;
        $approvedCount = $tournament->approvedRegistrations()->count();

        if ($registration->status !== 'approved' && $approvedCount >= $tournament->max_teams) {
            return back()->with('error', "Kuota maksimal tim ({$tournament->max_teams}) untuk turnamen ini sudah penuh.");
        }

        $registration->update([
            'status' => 'approved',
            'admin_note' => $request->input('admin_note') ?: 'Pendaftaran disetujui panitia.',
        ]);

        return back()->with('success', "Tim {$registration->team->name} berhasil disetujui (Approved).");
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
}
