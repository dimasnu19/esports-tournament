<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\InteractsWithEsportsSchema;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    use InteractsWithEsportsSchema;

    /**
     * Menampilkan rekap skor dan pemenang pertandingan yang telah selesai.
     */
    public function index(Request $request)
    {
        $results = collect();
        $tournaments = collect();
        $games = collect();

        if ($this->hasModelTable(\App\Models\Game::class, 'games')) {
            $games = \App\Models\Game::orderBy('name')->get();
        }

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $tournaments = \App\Models\Tournament::with('game')
                ->whereIn('status', ['ongoing', 'completed'])
                ->orderByDesc('start_date')
                ->get();
        }

        if ($matchModel = $this->resolveMatchModel()) {
            $query = $matchModel::with(['tournament.game', 'team1', 'team2', 'winner'])
                ->whereIn('status', ['completed', 'walkover']);

            if ($request->filled('tournament')) {
                $query->where('tournament_id', $request->tournament);
            }

            if ($request->filled('game')) {
                $gameId = $request->game;
                $query->whereHas('tournament', function ($tq) use ($gameId) {
                    $tq->where('game_id', $gameId);
                });
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->whereHas('team1', fn ($t) => $t->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('team2', fn ($t) => $t->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('tournament', fn ($tr) => $tr->where('name', 'like', "%{$search}%"));
                });
            }

            $results = $query->orderByDesc('updated_at')
                ->orderByDesc('round')
                ->paginate(10)
                ->withQueryString();
        }

        return view('landing.results', compact('results', 'tournaments', 'games'));
    }
}
