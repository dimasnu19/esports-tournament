<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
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

        $isCaptain = $activeTeam && (int) $activeTeam->captain_id === (int) $user->id;

        $pendingInvitations = TeamMember::with(['team.game', 'team.captain'])
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $upcomingMatches = collect();
        $unpaidPaymentsCount = 0;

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

            $unpaidPaymentsCount = Payment::where('team_id', $activeTeam->id)
                ->whereIn('status', ['unpaid', 'pending'])
                ->count();
        }

        $historyData = $historyService->getUserEventHistory((int) $user->id);

        $participantStats = [
            'team_name' => $activeTeam?->name ?? 'Belum Punya Tim',
            'member_count' => $activeTeam?->acceptedMembers->count() ?? 0,
            'pending_invites' => $pendingInvitations->count(),
            'approved_events' => $historyData['stats']['approved_events'],
            'total_events' => $historyData['stats']['total_events'],
            'total_titles' => $historyData['stats']['total_titles'],
            'unpaid_payments' => $unpaidPaymentsCount,
        ];

        return view('landing.participant.dashboard', [
            'user' => $user,
            'participantStats' => $participantStats,
            'activeTeam' => $activeTeam,
            'isCaptain' => $isCaptain,
            'pendingInvitations' => $pendingInvitations,
            'upcomingMatches' => $upcomingMatches,
            'earnedTitles' => $historyData['titles'],
            'recentHistories' => $historyData['histories']->take(5),
        ]);
    }
}
