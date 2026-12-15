<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TournamentController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $activeTeam = Team::with(['game', 'captain', 'acceptedMembers.user'])
            ->where('captain_id', $user->id)
            ->orWhereHas('acceptedMembers', fn ($q) => $q->where('user_id', $user->id))
            ->first();

        $isCaptain = $activeTeam && (int) $activeTeam->captain_id === (int) $user->id;
        $captainedTeam = $isCaptain ? $activeTeam : null;

        $myRegistrations = $activeTeam
            ? Registration::with(['tournament.game', 'team.captain', 'payment'])
                ->where('team_id', $activeTeam->id)
                ->latest()
                ->get()
            : collect();

        $activeMatches = $activeTeam
            ? TournamentMatch::with(['tournament', 'team1', 'team2', 'winner'])
                ->whereHas('tournament', fn ($q) => $q->whereIn('status', ['open', 'closed', 'ongoing']))
                ->where(function ($q) use ($activeTeam) {
                    $q->where('team1_id', $activeTeam->id)
                        ->orWhere('team2_id', $activeTeam->id);
                })
                ->orderBy('scheduled_at')
                ->orderBy('round')
                ->get()
            : collect();

        $tournaments = Tournament::with(['game', 'approvedRegistrations'])
            ->withCount('approvedRegistrations')
            ->whereIn('status', ['open', 'closed', 'ongoing'])
            ->orderByRaw("CASE status WHEN 'open' THEN 1 WHEN 'ongoing' THEN 2 WHEN 'closed' THEN 3 ELSE 4 END")
            ->orderBy('start_date')
            ->get();

        $registeredRegistrations = $myRegistrations->keyBy('tournament_id');
        $registeredTournamentIds = $registeredRegistrations->map(fn ($reg) => $reg->status);

        return view('landing.participant.tournaments.index', compact(
            'tournaments',
            'activeTeam',
            'captainedTeam',
            'isCaptain',
            'myRegistrations',
            'activeMatches',
            'registeredTournamentIds',
            'registeredRegistrations'
        ));
    }
}
