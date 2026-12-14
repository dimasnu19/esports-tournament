<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\InteractsWithEsportsSchema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ScheduleController extends Controller
{
    use InteractsWithEsportsSchema;

    /**
     * Menampilkan jadwal pertandingan publik Event Mobile Legends (Wave BO1, Playoff BO3, Semifinal BO5, Final BO7).
     */
    public function index(Request $request)
    {
        $schedules = collect();
        $tournaments = collect();

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $tournaments = \App\Models\Tournament::with('game')
                ->whereIn('status', ['closed', 'ongoing'])
                ->orderBy('start_date')
                ->get();
        }

        if ($matchModel = $this->resolveMatchModel()) {
            $table = (new $matchModel())->getTable();
            $hasWaveCol = Schema::hasColumn($table, 'wave_number');

            $query = $matchModel::with(['tournament.game', 'team1', 'team2'])
                ->where('status', 'scheduled')
                ->whereHas('tournament', function ($tq) {
                    $tq->where('is_bracket_published', true);
                });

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

            $schedules = $query->orderBy('scheduled_at')
                ->paginate(10)
                ->withQueryString();

            $schedules->getCollection()->transform(function ($match) {
                $match->format_meta = $this->resolveMatchFormat($match);

                return $match;
            });
        }

        return view('landing.schedule', compact('schedules', 'tournaments'));
    }
}
