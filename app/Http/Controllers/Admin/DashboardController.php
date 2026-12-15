<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Game;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_teams' => Team::count(),
            'active_tournaments' => Tournament::whereIn('status', ['open', 'closed', 'ongoing'])->count(),
            'completed_tournaments' => Tournament::where('status', 'completed')->count(),
            'pending_registrations' => Registration::where('status', 'pending')->count(),
            'approved_registrations' => Registration::where('status', 'approved')->count(),
            'playoff_tickets' => TournamentMatch::where('stage', 'wave')
                ->where('match_type', 'final')
                ->whereNotNull('winner_id')
                ->count(),
            'scheduled_matches' => TournamentMatch::where('status', 'scheduled')->count(),
            'total_games' => Game::count(),
            'total_articles' => Article::count(),
            'paid_revenue' => (int) Payment::where('status', 'paid')->sum('amount'),
            'pending_payments' => Payment::whereIn('status', ['unpaid', 'pending'])->count(),
        ];

        $recentRegistrations = Registration::with(['tournament', 'team.captain', 'team.acceptedMembers'])
            ->latest()
            ->take(6)
            ->get();

        $activeTournaments = Tournament::with('game')
            ->withCount([
                'approvedRegistrations',
                'matches as wave_matches_count' => fn ($q) => $q->where('stage', 'wave'),
                'matches as wave_winners_count' => fn ($q) => $q->where('stage', 'wave')->where('match_type', 'final')->whereNotNull('winner_id'),
                'matches as playoff_matches_count' => fn ($q) => $q->where('stage', '!=', 'wave'),
            ])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRegistrations', 'activeTournaments'));
    }
}
