<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\InteractsWithEsportsSchema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ResultController extends Controller
{
    use InteractsWithEsportsSchema;

    /**
     * Menampilkan rekap skor dan pemenang pertandingan Event Mobile Legends (BO1, BO3, BO5, BO7).
     */
    public function index(Request $request)
    {
        $results = collect();
        $tournaments = collect();

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $tournaments = \App\Models\Tournament::with('game')
                ->whereIn('status', ['ongoing', 'completed'])
                ->orderByDesc('start_date')
                ->get();
        }

        if ($matchModel = $this->resolveMatchModel()) {
            $table = (new $matchModel())->getTable();
            $hasWaveCol = Schema::hasColumn($table, 'wave_number');

            $query = $matchModel::with(['tournament.game', 'team1', 'team2', 'winner'])
                ->whereIn('status', ['completed', 'walkover']);

            if ($request->filled('tournament')) {
                $query->where('tournament_id', $request->tournament);
            }

            if ($request->filled('phase')) {
                $phase = $request->phase;
                if ($phase === 'wave') {
                    $hasWaveCol ? $query->whereNotNull('wave_number') : $query->whereRaw('1 = 0');
                } elseif ($phase === 'final') {
                    $query->where('match_type', 'final');
                } elseif ($phase === 'semifinal') {
                    $query->where(function ($q) {
                        $q->whereNotNull('loser_next_match_id')
                            ->orWhere('match_type', 'third_place');
                    });
                } elseif ($phase === 'playoff') {
                    if ($hasWaveCol) {
                        $query->whereNull('wave_number');
                    }
                    $query->where('match_type', 'regular')
                        ->whereNull('loser_next_match_id');
                }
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

            $results->getCollection()->transform(function ($match) {
                $match->format_meta = $this->resolveMatchFormat($match);

                return $match;
            });
        }

        return view('landing.results', compact('results', 'tournaments'));
    }
}
