<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Services\BracketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class BracketController extends Controller
{
    public function show(?Tournament $tournament = null): View
    {
        $tournaments = Tournament::with('game')->latest()->get();

        if (!$tournament) {
            $tournament = Tournament::with('game')
                ->whereHas('matches')
                ->latest()
                ->first() ?? $tournaments->first();
        } else {
            $tournament->load('game');
        }

        $waveGroups = collect();
        $regularRounds = collect();
        $finalMatch = null;
        $thirdPlaceMatch = null;
        $approvedCount = 0;
        $waveWinnersCount = 0;

        if ($tournament) {
            $approvedCount = $tournament->approvedRegistrations()->count();

            $matches = $tournament->matches()
                ->with(['team1', 'team2', 'winner'])
                ->orderBy('round')
                ->orderBy('match_number')
                ->get();

            $waveMatches = $matches->where('stage', 'wave');
            $playoffMatches = $matches->where('stage', '!=', 'wave');

            $waveGroups = $waveMatches->groupBy('wave_number')->sortKeys();
            $waveWinnersCount = $waveMatches
                ->where('match_type', 'final')
                ->whereNotNull('winner_id')
                ->count();

            $finalMatch = $playoffMatches->firstWhere('match_type', 'final');
            $thirdPlaceMatch = $playoffMatches->firstWhere('match_type', 'third_place');
            $regularRounds = $playoffMatches->where('match_type', 'regular')->groupBy('round');
        }

        return view('admin.brackets.show', compact(
            'tournaments',
            'tournament',
            'waveGroups',
            'waveWinnersCount',
            'regularRounds',
            'finalMatch',
            'thirdPlaceMatch',
            'approvedCount'
        ));
    }

    public function generate(Tournament $tournament, BracketService $bracketService): RedirectResponse
    {
        try {
            $bracketService->generateSingleElimination($tournament);

            return redirect()->route('admin.brackets.show', $tournament)
                ->with('success', 'Bracket Single Elimination berhasil di-generate.');
        } catch (Throwable $e) {
            return redirect()->route('admin.brackets.show', $tournament)
                ->with('error', $e->getMessage());
        }
    }

    public function generateWaves(Tournament $tournament, BracketService $bracketService): RedirectResponse
    {
        try {
            $activeWaves = $bracketService->generateWaveBrackets($tournament);

            return redirect()->route('admin.brackets.show', $tournament)
                ->with('success', "Bracket kualifikasi untuk {$activeWaves} Wave (skema BO1) berhasil di-generate.");
        } catch (Throwable $e) {
            return redirect()->route('admin.brackets.show', $tournament)
                ->with('error', $e->getMessage());
        }
    }

    public function generatePlayoff(Tournament $tournament, BracketService $bracketService): RedirectResponse
    {
        try {
            $qualifiersCount = $bracketService->generatePlayoffBracket($tournament);

            return redirect()->route('admin.brackets.show', $tournament)
                ->with('success', "Bracket Playoff ({$qualifiersCount} pemenang Wave &bull; Playoff BO3, Semifinal BO5, Final BO7) berhasil di-generate.");
        } catch (Throwable $e) {
            return redirect()->route('admin.brackets.show', $tournament)
                ->with('error', $e->getMessage());
        }
    }

    public function togglePublish(Tournament $tournament): RedirectResponse
    {
        if (!$tournament->is_bracket_published && !$tournament->matches()->exists()) {
            return back()->with('error', 'Generate bracket terlebih dahulu sebelum mempublikasikan.');
        }

        $tournament->is_bracket_published = !$tournament->is_bracket_published;
        $tournament->save();

        return back()->with(
            'success',
            $tournament->is_bracket_published
                ? 'Bracket berhasil dipublikasikan ke halaman pengunjung.'
                : 'Bracket disembunyikan dari halaman pengunjung.'
        );
    }
}
