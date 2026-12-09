<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\InteractsWithEsportsSchema;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    use InteractsWithEsportsSchema;

    /**
     * Menampilkan daftar turnamen publik (selain status draft).
     */
    public function index(Request $request)
    {
        $tournaments = collect();
        $games = collect();

        if ($this->hasModelTable(\App\Models\Game::class, 'games')) {
            $games = \App\Models\Game::orderBy('name')->get();
        }

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $query = \App\Models\Tournament::with('game')
                ->withCount(['registrations as approved_teams_count' => function ($q) {
                    $q->where('status', 'approved');
                }])
                ->where('status', '!=', 'draft');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('game', function ($gq) use ($search) {
                            $gq->where('name', 'like', "%{$search}%");
                        });
                });
            }

            if ($request->filled('game')) {
                $query->where('game_id', $request->game);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $tournaments = $query->orderByRaw("FIELD(status, 'open', 'ongoing', 'closed', 'completed')")
                ->orderBy('start_date')
                ->paginate(8)
                ->withQueryString();
        }

        return view('landing.tournaments', compact('tournaments', 'games'));
    }

    /**
     * Menampilkan detail turnamen, tim lolos (approved), dan bracket jika sudah dipublikasikan.
     */
    public function show($id)
    {
        $tournament = null;
        $approvedRegistrations = collect();
        $matchesByRound = collect();
        $thirdPlaceMatch = null;
        $finalMatch = null;

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $relations = ['game', 'registrations' => function ($q) {
                $q->where('status', 'approved')->with(['team.captain']);
            }];

            $tournament = \App\Models\Tournament::with($relations)
                ->where('status', '!=', 'draft')
                ->findOrFail($id);

            $approvedRegistrations = $tournament->registrations ?? collect();

            if ($tournament->is_bracket_published && ($matchModel = $this->resolveMatchModel())) {
                $allMatches = $matchModel::with(['team1', 'team2', 'winner'])
                    ->where('tournament_id', $tournament->id)
                    ->orderBy('round')
                    ->orderBy('match_number')
                    ->get();

                $thirdPlaceMatch = $allMatches->firstWhere('match_type', 'third_place');
                $finalMatch = $allMatches->firstWhere('match_type', 'final');

                $matchesByRound = $allMatches
                    ->where('match_type', '!=', 'third_place')
                    ->groupBy('round');
            }
        } else {
            abort(404);
        }

        return view('landing.tournament-detail', compact(
            'tournament',
            'approvedRegistrations',
            'matchesByRound',
            'thirdPlaceMatch',
            'finalMatch'
        ));
    }
}
