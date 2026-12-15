<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Services\BracketService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MatchController extends Controller
{
    public function index(Request $request): View
    {
        $tournaments = Tournament::with('game')->latest()->get();
        $selectedTournamentId = $request->query('tournament_id') ?: ($tournaments->firstWhere('status', 'ongoing')?->id ?? $tournaments->first()?->id);
        $stageFilter = $request->query('stage');

        $matches = collect();
        $selectedTournament = null;

        if ($selectedTournamentId) {
            $selectedTournament = $tournaments->firstWhere('id', (int) $selectedTournamentId);
            $matches = TournamentMatch::with(['team1', 'team2', 'winner'])
                ->where('tournament_id', $selectedTournamentId)
                ->when($stageFilter === 'wave', fn ($q) => $q->where('stage', 'wave'))
                ->when($stageFilter === 'playoff', fn ($q) => $q->where('stage', '!=', 'wave'))
                ->orderByRaw("CASE WHEN stage = 'wave' THEN 0 ELSE 1 END")
                ->orderBy('wave_number')
                ->orderBy('round')
                ->orderBy('match_number')
                ->get();
        }

        return view('admin.matches.index', compact('tournaments', 'selectedTournament', 'matches', 'stageFilter'));
    }

    public function updateSchedule(Request $request, TournamentMatch $match): RedirectResponse
    {
        $validated = $request->validate([
            'scheduled_at' => ['required', 'date'],
        ]);

        if ($match->status === 'bye') {
            return back()->with('error', 'Match berstatus Bye tidak memerlukan jadwal.');
        }

        $scheduledAt = Carbon::parse($validated['scheduled_at']);
        $tournament = $match->tournament;

        // Validasi Jeda 1 Hari antara selesainya Wave dan mulainya Babak Playoff
        if ($match->stage === 'playoff') {
            $latestWaveAt = $tournament->matches()
                ->where('stage', 'wave')
                ->whereNotNull('scheduled_at')
                ->max('scheduled_at');

            if ($latestWaveAt) {
                $minPlayoffDate = Carbon::parse($latestWaveAt)->startOfDay()->addDays(2);
                if ($scheduledAt->lt($minPlayoffDate)) {
                    return back()->with('error', 'Babak Playoff wajib memiliki jeda minimal 1 hari setelah pertandingan Wave terakhir (' . Carbon::parse($latestWaveAt)->format('d M Y') . '). Tanggal paling awal: ' . $minPlayoffDate->format('d M Y') . '.');
                }
            }

            if ($tournament->playoff_date && $scheduledAt->lt(Carbon::parse($tournament->playoff_date)->startOfDay())) {
                return back()->with('error', 'Jadwal Playoff tidak boleh mendahului tanggal Playoff resmi turnamen (' . $tournament->playoff_date->format('d M Y') . ').');
            }
        }

        $match->scheduled_at = $scheduledAt;
        if ($match->status === 'pending') {
            $match->status = 'scheduled';
        }
        $match->save();

        return back()->with('success', "Jadwal Match #{$match->match_number} (Ronde {$match->round}) berhasil disimpan.");
    }

    public function results(Request $request): View
    {
        $tournaments = Tournament::with('game')->latest()->get();
        $selectedTournamentId = $request->query('tournament_id') ?: ($tournaments->firstWhere('status', 'ongoing')?->id ?? $tournaments->first()?->id);
        $stageFilter = $request->query('stage');

        $matches = collect();
        $selectedTournament = null;
        $podium = null;

        if ($selectedTournamentId) {
            $selectedTournament = $tournaments->firstWhere('id', (int) $selectedTournamentId);
            $allMatches = TournamentMatch::with(['team1', 'team2', 'winner'])
                ->where('tournament_id', $selectedTournamentId)
                ->orderByRaw("CASE WHEN stage = 'wave' THEN 0 ELSE 1 END")
                ->orderBy('wave_number')
                ->orderBy('round')
                ->orderBy('match_number')
                ->get();

            $playoffMatches = $allMatches->where('stage', '!=', 'wave');
            $final = $playoffMatches->firstWhere('match_type', 'final');
            $thirdPlace = $playoffMatches->firstWhere('match_type', 'third_place');

            if ($final && $final->winner_id) {
                $runnerUp = ((int) $final->team1_id === (int) $final->winner_id) ? $final->team2 : $final->team1;
                $podium = [
                    'first' => $final->winner,
                    'second' => $runnerUp,
                    'third' => $thirdPlace?->winner,
                ];
            }

            $matches = $allMatches
                ->when($stageFilter === 'wave', fn ($c) => $c->where('stage', 'wave'))
                ->when($stageFilter === 'playoff', fn ($c) => $c->where('stage', '!=', 'wave'))
                ->values();
        }

        return view('admin.matches.results', compact('tournaments', 'selectedTournament', 'matches', 'podium', 'stageFilter'));
    }

    public function updateScore(Request $request, TournamentMatch $match, BracketService $bracketService): RedirectResponse
    {
        $validated = $request->validate([
            'score1' => ['required', 'integer', 'min:0'],
            'score2' => ['required', 'integer', 'min:0'],
        ]);

        if (!$match->team1_id || !$match->team2_id) {
            return back()->with('error', 'Kedua tim harus terisi sebelum menginput skor.');
        }

        if (in_array($match->status, ['bye', 'walkover'], true)) {
            return back()->with('error', 'Match berstatus Bye/Walkover tidak dapat diubah skornya.');
        }

        $score1 = (int) $validated['score1'];
        $score2 = (int) $validated['score2'];

        if ($score1 === $score2) {
            return back()->with('error', 'Skor tidak boleh seri pada format Single Elimination.');
        }

        // Validasi target kemenangan sesuai skema Best-Of (BO1=1, BO3=2, BO5=3, BO7=4)
        if (!empty($match->best_of)) {
            $winTarget = (int) ceil(((int) $match->best_of) / 2);
            $high = max($score1, $score2);
            $low = min($score1, $score2);

            if ($high !== $winTarget || $low >= $winTarget) {
                return back()->with('error', "Skor tidak sesuai skema BO{$match->best_of}: pemenang wajib tepat {$winTarget} kemenangan dan skor kalah di bawah {$winTarget}.");
            }
        }

        $winnerId = $score1 > $score2 ? (int) $match->team1_id : (int) $match->team2_id;

        $match->update([
            'score1' => $score1,
            'score2' => $score2,
            'winner_id' => $winnerId,
            'status' => 'completed',
        ]);

        $bracketService->advanceWinner($match, $winnerId);

        // Hanya tandai turnamen Completed apabila Final & Third Place Babak Playoff telah selesai
        if ($match->stage !== 'wave') {
            $tournament = $match->tournament;
            $finalDone = $tournament->matches()
                ->where('stage', '!=', 'wave')
                ->where('match_type', 'final')
                ->whereIn('status', ['completed', 'walkover'])
                ->exists();
            $thirdDone = $tournament->matches()
                ->where('stage', '!=', 'wave')
                ->where('match_type', 'third_place')
                ->whereIn('status', ['completed', 'walkover'])
                ->exists();

            if ($finalDone && $thirdDone && $tournament->status !== 'completed') {
                $tournament->update(['status' => 'completed']);
            }
        }

        return back()->with('success', 'Skor pertandingan berhasil disimpan dan pemenang otomatis melaju ke ronde berikutnya.');
    }
}
