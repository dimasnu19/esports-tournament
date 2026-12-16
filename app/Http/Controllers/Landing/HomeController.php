<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\InteractsWithEsportsSchema;
use App\Models\ScheduleThumbnail;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    use InteractsWithEsportsSchema;

    /**
     * Menampilkan halaman utama (Beranda) publik khusus Turnamen Mobile Legends: Bang Bang.
     */
    public function index()
    {
        $tournaments = collect();
        $upcomingMatches = collect();
        $latestArticles = collect();
        $roleArticles = collect();
        $sponsorArticles = collect();

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $tournaments = \App\Models\Tournament::with(['game'])
                ->withCount(['registrations as approved_teams_count' => function ($query) {
                    $query->where('status', 'approved');
                }])
                ->whereIn('status', ['open', 'ongoing', 'closed'])
                ->orderByRaw("CASE status WHEN 'open' THEN 1 WHEN 'ongoing' THEN 2 WHEN 'closed' THEN 3 ELSE 4 END")
                ->orderBy('start_date')
                ->take(4)
                ->get();
        }

        if ($matchModel = $this->resolveMatchModel()) {
            $rawMatches = $matchModel::with(['tournament.game', 'team1', 'team2'])
                ->where('status', 'scheduled')
                ->whereNotNull('scheduled_at')
                ->orderBy('scheduled_at')
                ->take(6)
                ->get();

            $upcomingMatches = $rawMatches->map(function ($match) {
                $match->format_meta = $this->resolveMatchFormat($match);

                return $match;
            });
        }

        if ($this->hasModelTable(\App\Models\Article::class, 'articles')) {
            $hasCategory = Schema::hasColumn('articles', 'category');

            $latestArticles = \App\Models\Article::with('author')
                ->where('is_published', true)
                ->when($hasCategory, fn ($q) => $q->where('category', 'news'))
                ->orderByDesc('published_at')
                ->latest()
                ->take(3)
                ->get();

            if ($hasCategory) {
                $roleArticles = \App\Models\Article::where('is_published', true)
                    ->where('category', 'role')
                    ->orderBy('id')
                    ->get();

                $sponsorArticles = \App\Models\Article::where('is_published', true)
                    ->where('category', 'sponsor')
                    ->orderBy('id')
                    ->get();
            }
        }

        $schedulePhaseThumbnails = ScheduleThumbnail::resolvedMap();

        return view('landing.home', compact(
            'tournaments',
            'upcomingMatches',
            'latestArticles',
            'roleArticles',
            'sponsorArticles',
            'schedulePhaseThumbnails'
        ));
    }
}
