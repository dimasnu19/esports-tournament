<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\InteractsWithEsportsSchema;

class HomeController extends Controller
{
    use InteractsWithEsportsSchema;

    /**
     * Menampilkan halaman utama (Beranda) publik.
     */
    public function index()
    {
        $games = collect();
        $tournaments = collect();
        $upcomingMatches = collect();
        $latestArticles = collect();

        if ($this->hasModelTable(\App\Models\Game::class, 'games')) {
            $games = \App\Models\Game::orderBy('name')->take(6)->get();
        }

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $tournaments = \App\Models\Tournament::with(['game'])
                ->withCount(['registrations as approved_teams_count' => function ($query) {
                    $query->where('status', 'approved');
                }])
                ->whereIn('status', ['open', 'ongoing', 'closed'])
                ->orderByRaw("FIELD(status, 'open', 'ongoing', 'closed')")
                ->orderBy('start_date')
                ->take(4)
                ->get();
        }

        if ($matchModel = $this->resolveMatchModel()) {
            $upcomingMatches = $matchModel::with(['tournament.game', 'team1', 'team2'])
                ->where('status', 'scheduled')
                ->whereNotNull('scheduled_at')
                ->orderBy('scheduled_at')
                ->take(6)
                ->get();
        }

        if ($this->hasModelTable(\App\Models\Article::class, 'articles')) {
            $latestArticles = \App\Models\Article::with('author')
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->latest()
                ->take(3)
                ->get();
        }

        return view('landing.home', compact(
            'games',
            'tournaments',
            'upcomingMatches',
            'latestArticles'
        ));
    }
}
