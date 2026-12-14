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

        $regularRounds = collect();
        $finalMatch = null;
        $thirdPlaceMatch = null;
        $approvedCount = 0;

        if ($tournament) {
            $approvedCount = $tournament->approvedRegistrations()->count();

            $matches = $tournament->matches()
                ->with(['team1', 'team2', 'winner'])
                ->orderBy('round')
                ->orderBy('match_number')
                ->get();

            $finalMatch = $matches->firstWhere('match_type', 'final');
            $thirdPlaceMatch = $matches->firstWhere('match_type', 'third_place');
            $regularRounds = $matches->where('match_type', 'regular')->groupBy('round');
        }

        return view('admin.brackets.show', compact(
            'tournaments',
            'tournament',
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
