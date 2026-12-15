<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TournamentController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $captainedTeam = Team::with(['game', 'acceptedMembers.user'])
            ->where('captain_id', $user->id)
            ->first();

        $tournaments = Tournament::with(['game', 'approvedRegistrations'])
            ->withCount('approvedRegistrations')
            ->whereIn('status', ['open', 'closed', 'ongoing'])
            ->orderByRaw("CASE status WHEN 'open' THEN 1 WHEN 'ongoing' THEN 2 WHEN 'closed' THEN 3 ELSE 4 END")
            ->orderBy('start_date')
            ->get();

        $registeredTournamentIds = $captainedTeam
            ? $captainedTeam->registrations()->pluck('status', 'tournament_id')
            : collect();

        return view('admin.participant.tournaments.index', compact(
            'tournaments',
            'captainedTeam',
            'registeredTournamentIds'
        ));
    }
}
