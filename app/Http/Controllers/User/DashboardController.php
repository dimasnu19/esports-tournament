<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TournamentMatch;
use App\Services\EventHistoryService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(EventHistoryService $historyService): View
    {
        $user = Auth::user();

        $activeTeam = Team::with(['game', 'captain', 'acceptedMembers.user'])
            ->where('captain_id', $user->id)
            ->orWhereHas('acceptedMembers', fn ($q) => $q->where('user_id', $user->id))
            ->first();

        $pendingInvitations = TeamMember::with(['team.game', 'team.captain'])
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $upcomingMatches = collect();
        if ($activeTeam) {
            $upcomingMatches = TournamentMatch::with(['tournament', 'team1', 'team2'])
                ->where('status', 'scheduled')
                ->where(function ($q) use ($activeTeam) {
                    $q->where('team1_id', $activeTeam->id)
                        ->orWhere('team2_id', $activeTeam->id);
                })
                ->orderBy('scheduled_at')
                ->take(5)
                ->get();
        }

        $historyData = $historyService->getUserEventHistory((int) $user->id);

        $participantStats = [
            'team_name' => $activeTeam?->name ?? 'Belum Punya Tim',
            'member_count' => $activeTeam?->acceptedMembers->count() ?? 0,
            'pending_invites' => $pendingInvitations->count(),
            'total_events' => $historyData['stats']['total_events'],
            'total_titles' => $historyData['stats']['total_titles'],
        ];

        return view('admin.dashboard', [
            'participantStats' => $participantStats,
            'activeTeam' => $activeTeam,
            'pendingInvitations' => $pendingInvitations,
            'upcomingMatches' => $upcomingMatches,
            'earnedTitles' => $historyData['titles'],
        ]);
    }
}
