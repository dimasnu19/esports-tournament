<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Services\BracketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MatchController extends Controller
{
    public function index(Request $request): View
    {
        $tournaments = Tournament::with('game')->latest()->get();
        $selectedTournamentId = $request->query('tournament_id') ?: ($tournaments->firstWhere('status', 'ongoing')?->id ?? $tournaments->first()?->id);

        $matches = collect();
        $selectedTournament = null;

        if ($selectedTournamentId) {
            $selectedTournament = $tournaments->firstWhere('id', (int) $selectedTournamentId);
            $matches = TournamentMatch::with(['team1', 'team2', 'winner'])
                ->where('tournament_id', $selectedTournamentId)
                ->orderBy('round')
                ->orderBy('match_number')
                ->get();
        }

        return view('admin.matches.index', compact('tournaments', 'selectedTournament', 'matches'));
    }

    public function updateSchedule(Request $request, TournamentMatch $match): RedirectResponse
    {
        $validated = $request->validate([
            'scheduled_at' => ['required', 'date'],
        ]);

        if ($match->status === 'bye') {
            return back()->with('error', 'Match berstatus Bye tidak memerlukan jadwal.');
        }

        $match->scheduled_at = $validated['scheduled_at'];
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

        $matches = collect();
        $selectedTournament = null;
        $podium = null;

        if ($selectedTournamentId) {
            $selectedTournament = $tournaments->firstWhere('id', (int) $selectedTournamentId);
            $matches = TournamentMatch::with(['team1', 'team2', 'winner'])
                ->where('tournament_id', $selectedTournamentId)
                ->orderBy('round')
                ->orderBy('match_number')
                ->get();

            $final = $matches->firstWhere('match_type', 'final');
            $thirdPlace = $matches->firstWhere('match_type', 'third_place');

            if ($final && $final->winner_id) {
                $runnerUp = ((int) $final->team1_id === (int) $final->winner_id) ? $final->team2 : $final->team1;
                $podium = [
                    'first' => $final->winner,
                    'second' => $runnerUp,
                    'third' => $thirdPlace?->winner,
                ];
            }
        }

        return view('admin.matches.results', compact('tournaments', 'selectedTournament', 'matches', 'podium'));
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

        $winnerId = $score1 > $score2 ? (int) $match->team1_id : (int) $match->team2_id;

        $match->update([
            'score1' => $score1,
            'score2' => $score2,
            'winner_id' => $winnerId,
            'status' => 'completed',
        ]);

        $bracketService->advanceWinner($match, $winnerId);

        // Cek apakah Final dan Third Place telah selesai untuk menandai turnamen Completed
        $tournament = $match->tournament;
        $finalDone = $tournament->matches()->where('match_type', 'final')->whereIn('status', ['completed', 'walkover'])->exists();
        $thirdDone = $tournament->matches()->where('match_type', 'third_place')->whereIn('status', ['completed', 'walkover'])->exists();

        if ($finalDone && $thirdDone && $tournament->status !== 'completed') {
            $tournament->update(['status' => 'completed']);
        }

        return back()->with('success', 'Skor pertandingan berhasil disimpan dan pemenang otomatis melaju ke ronde berikutnya.');
    }
}
