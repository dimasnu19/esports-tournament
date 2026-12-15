<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\InteractsWithEsportsSchema;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    use InteractsWithEsportsSchema;

    /**
     * Menampilkan podium Juara 1, 2, dan 3 dari setiap Event Mobile Legends yang telah selesai.
     */
    public function index(Request $request)
    {
        $podiums = collect();
        $completedTournaments = collect();

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $completedTournaments = \App\Models\Tournament::with('game')
                ->where('status', 'completed')
                ->orderByDesc('start_date')
                ->get();

            $relations = ['game'];
            $hasMatchesRelation = method_exists(\App\Models\Tournament::class, 'matches');
            if ($hasMatchesRelation) {
                $relations = ['game', 'matches.team1.captain', 'matches.team2.captain', 'matches.winner.captain'];
            }

            $query = \App\Models\Tournament::with($relations)
                ->where('status', 'completed');

            if ($request->filled('tournament')) {
                $query->where('id', $request->tournament);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where('name', 'like', "%{$search}%");
            }

            $tours = $query->orderByDesc('start_date')->get();

            $podiums = $tours->map(function ($tour) use ($hasMatchesRelation) {
                $matches = $hasMatchesRelation ? $tour->matches : collect();

                if ($matches->isEmpty() && ($matchModel = $this->resolveMatchModel())) {
                    $matches = $matchModel::with(['team1.captain', 'team2.captain', 'winner.captain'])
                        ->where('tournament_id', $tour->id)
                        ->get();
                }

                $playoffMatches = $matches->reject(fn ($m) => ($m->stage ?? null) === 'wave');
                $finalMatch = $playoffMatches->firstWhere('match_type', 'final');
                $thirdMatch = $playoffMatches->firstWhere('match_type', 'third_place');

                $champion = $finalMatch?->winner;
                $runnerUp = null;
                if ($finalMatch && $finalMatch->winner_id) {
                    $runnerUp = ($finalMatch->winner_id == $finalMatch->team1_id)
                        ? $finalMatch->team2
                        : $finalMatch->team1;
                }
                $thirdPlace = $thirdMatch?->winner;

                return (object) [
                    'tournament' => $tour,
                    'champion' => $champion,
                    'runner_up' => $runnerUp,
                    'third_place' => $thirdPlace,
                    'final_match' => $finalMatch,
                    'third_match' => $thirdMatch,
                ];
            });
        }

        return view('landing.leaderboard', compact('podiums', 'completedTournaments'));
    }
}
