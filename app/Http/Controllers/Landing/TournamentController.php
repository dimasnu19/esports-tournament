<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Landing\Concerns\InteractsWithEsportsSchema;
use App\Models\EventBlacklist;
use App\Services\EventHistoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class TournamentController extends Controller
{
    use InteractsWithEsportsSchema;

    public function __construct(
        protected EventHistoryService $historyService
    ) {}

    /**
     * Menampilkan daftar event turnamen Mobile Legends: Bang Bang publik (selain status draft).
     */
    public function index(Request $request)
    {
        $tournaments = collect();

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
                        ->orWhere('prize_info', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->query('sort') === 'newest') {
                $query->orderByDesc('created_at');
            } else {
                $query->orderByRaw("CASE status WHEN 'open' THEN 1 WHEN 'ongoing' THEN 2 WHEN 'closed' THEN 3 WHEN 'completed' THEN 4 ELSE 5 END")
                    ->orderBy('start_date');
            }

            $tournaments = $query->paginate(8)->withQueryString();
        }

        return view('landing.tournaments', compact('tournaments'));
    }

    /**
     * Menampilkan detail event MLBB, pembagian 10 Wave (10 tim/wave, BO1), dan bracket Playoff (BO3/BO5/BO7).
     */
    public function show($id)
    {
        $tournament = null;
        $approvedRegistrations = collect();
        $waves = collect();
        $waveMatchesByWave = collect();
        $matchesByRound = collect();
        $maxPlayoffRound = null;
        $thirdPlaceMatch = null;
        $finalMatch = null;
        $userTournamentEntry = null;
        $eventBlacklistWarning = null;

        if ($this->hasModelTable(\App\Models\Tournament::class, 'tournaments')) {
            $relations = ['game', 'registrations' => function ($q) {
                $q->where('status', 'approved')->with(['team.captain']);
            }];

            $tournament = \App\Models\Tournament::with($relations)
                ->where('status', '!=', 'draft')
                ->findOrFail($id);

            $approvedRegistrations = $tournament->registrations ?? collect();
            $allMatches = collect();

            if ($tournament->is_bracket_published && ($matchModel = $this->resolveMatchModel())) {
                $allMatches = $matchModel::with(['team1', 'team2', 'winner'])
                    ->where('tournament_id', $tournament->id)
                    ->orderBy('round')
                    ->orderBy('match_number')
                    ->get();

                $waveMatches = $allMatches->filter(
                    fn ($m) => !empty($m->wave_number) || (($m->stage ?? null) === 'wave')
                );
                $playoffMatches = $allMatches->reject(
                    fn ($m) => !empty($m->wave_number) || (($m->stage ?? null) === 'wave')
                );

                $thirdPlaceMatch = $playoffMatches->firstWhere('match_type', 'third_place');
                $finalMatch = $playoffMatches->firstWhere('match_type', 'final');

                $mainPlayoffMatches = $playoffMatches->where('match_type', '!=', 'third_place');
                $maxPlayoffRound = $mainPlayoffMatches->max('round');

                $matchesByRound = $mainPlayoffMatches
                    ->map(function ($match) use ($maxPlayoffRound) {
                        $match->format_meta = $this->resolveMatchFormat($match, $maxPlayoffRound ? (int) $maxPlayoffRound : null);

                        return $match;
                    })
                    ->groupBy('round');

                if ($thirdPlaceMatch) {
                    $thirdPlaceMatch->format_meta = $this->resolveMatchFormat($thirdPlaceMatch, $maxPlayoffRound ? (int) $maxPlayoffRound : null);
                }

                $waveMatchesByWave = $waveMatches
                    ->map(function ($match) {
                        $match->format_meta = $this->resolveMatchFormat($match);

                        return $match;
                    })
                    ->groupBy(fn ($m) => (int) ($m->wave_number ?? 1));
            }

            $waves = $this->buildEventWaves($approvedRegistrations, $allMatches);

            if (Auth::check()) {
                $userTournamentEntry = $this->historyService->getUserTournamentEntry((int) Auth::id(), (int) $tournament->id);
                if (Schema::hasTable('event_blacklists')) {
                    $eventBlacklistWarning = EventBlacklist::where('tournament_id', $tournament->id)
                        ->where('user_id', Auth::id())
                        ->where('is_active', true)
                        ->latest()
                        ->first();
                }
            }
        } else {
            abort(404);
        }

        return view('landing.tournament-detail', compact(
            'tournament',
            'approvedRegistrations',
            'waves',
            'waveMatchesByWave',
            'matchesByRound',
            'maxPlayoffRound',
            'thirdPlaceMatch',
            'finalMatch',
            'userTournamentEntry',
            'eventBlacklistWarning'
        ));
    }
}
