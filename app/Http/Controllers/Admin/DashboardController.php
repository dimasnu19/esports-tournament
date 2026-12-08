<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Game;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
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
            'pending_registrations' => Registration::where('status', 'pending')->count(),
            'total_games' => Game::count(),
            'total_articles' => Article::count(),
        ];

        $recentRegistrations = Registration::with(['tournament', 'team.captain'])
            ->latest()
            ->take(5)
            ->get();

        $activeTournaments = Tournament::with('game')
            ->withCount('approvedRegistrations')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRegistrations', 'activeTournaments'));
    }
}
