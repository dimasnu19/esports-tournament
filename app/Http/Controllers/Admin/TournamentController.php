<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TournamentController extends Controller
{
    public function index(): View
    {
        $tournaments = Tournament::with('game')
            ->withCount(['approvedRegistrations', 'registrations', 'matches'])
            ->latest()
            ->paginate(10);

        return view('admin.tournaments.index', compact('tournaments'));
    }

    public function create(): View
    {
        $defaultGame = Game::firstOrCreate(
            ['name' => 'Mobile Legends: Bang Bang'],
            [
                'description' => 'Turnamen MOBA 5v5 Mobile Legends: Bang Bang.',
                'team_size' => 5,
            ]
        );

        return view('admin.tournaments.create', compact('defaultGame'));
    }

    public function store(Request $request): RedirectResponse
    {
        $defaultGame = Game::firstOrCreate(
            ['name' => 'Mobile Legends: Bang Bang'],
            [
                'description' => 'Turnamen MOBA 5v5 Mobile Legends: Bang Bang.',
                'team_size' => 5,
            ]
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date', 'after_or_equal:registration_deadline'],
            'playoff_date' => ['nullable', 'date', 'after:start_date'],
            'registration_deadline' => ['required', 'date'],
            'min_teams' => ['required', 'integer', 'min:4', 'max:128'],
            'max_teams' => ['required', 'integer', 'gte:min_teams', 'max:256'],
            'prize_info' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'event_type' => ['nullable', 'in:free,paid'],
            'registration_fee' => ['nullable', 'integer', 'min:0', 'max:50000000'],
            'status' => ['required', 'in:draft,open,closed,ongoing,completed'],
        ]);

        $eventType = $validated['event_type'] ?? 'free';
        $registrationFee = $eventType === 'paid' ? (int) ($validated['registration_fee'] ?? 0) : 0;

        if ($eventType === 'paid' && $registrationFee < 1000) {
            return back()->withInput()
                ->withErrors(['registration_fee' => 'Biaya pendaftaran minimal Rp 1.000 untuk event berbayar.']);
        }

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('tournaments', 'public');
        }

        Tournament::create([
            ...$validated,
            'thumbnail' => $thumbnailPath,
            'event_type' => $eventType,
            'registration_fee' => $registrationFee,
            'game_id' => $defaultGame->id,
            'is_bracket_published' => false,
        ]);

        return redirect()->route('admin.tournaments.index')
            ->with('success', 'Turnamen Mobile Legends: Bang Bang berhasil dibuat.');
    }

    public function show(Tournament $tournament): View
    {
        $tournament->load([
            'game',
            'registrations.team.captain',
            'registrations.team.acceptedMembers',
            'registrations.payment',
            'matches.team1',
            'matches.team2',
            'matches.winner',
        ]);

        return view('admin.tournaments.show', compact('tournament'));
    }

    public function edit(Tournament $tournament): View
    {
        $defaultGame = $tournament->game ?? Game::firstOrFail();

        return view('admin.tournaments.edit', compact('tournament', 'defaultGame'));
    }

    public function update(Request $request, Tournament $tournament): RedirectResponse
    {
        $defaultGame = Game::first() ?? $tournament->game;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date', 'after_or_equal:registration_deadline'],
            'playoff_date' => ['nullable', 'date', 'after:start_date'],
            'registration_deadline' => ['required', 'date'],
            'min_teams' => ['required', 'integer', 'min:4', 'max:128'],
            'max_teams' => ['required', 'integer', 'gte:min_teams', 'max:256'],
            'prize_info' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'event_type' => ['nullable', 'in:free,paid'],
            'registration_fee' => ['nullable', 'integer', 'min:0', 'max:50000000'],
            'status' => ['required', 'in:draft,open,closed,ongoing,completed'],
        ]);

        $eventType = $validated['event_type'] ?? ($tournament->event_type ?? 'free');
        $registrationFee = $eventType === 'paid'
            ? (int) ($validated['registration_fee'] ?? $tournament->registration_fee ?? 0)
            : 0;

        if ($eventType === 'paid' && $registrationFee < 1000) {
            return back()->withInput()
                ->withErrors(['registration_fee' => 'Biaya pendaftaran minimal Rp 1.000 untuk event berbayar.']);
        }

        if ($validated['status'] === 'ongoing' && !$tournament->matches()->exists()) {
            return back()->withInput()
                ->with('error', 'Generate bracket terlebih dahulu sebelum mengubah status turnamen menjadi Ongoing.');
        }

        $thumbnailPath = $tournament->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($tournament->thumbnail) {
                Storage::disk('public')->delete($tournament->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('tournaments', 'public');
        } elseif ($request->boolean('remove_thumbnail') && $tournament->thumbnail) {
            Storage::disk('public')->delete($tournament->thumbnail);
            $thumbnailPath = null;
        }

        unset($validated['remove_thumbnail']);

        $tournament->update([
            ...$validated,
            'thumbnail' => $thumbnailPath,
            'event_type' => $eventType,
            'registration_fee' => $registrationFee,
            'game_id' => $defaultGame->id,
        ]);

        return redirect()->route('admin.tournaments.index')
            ->with('success', 'Data turnamen berhasil diperbarui.');
    }

    public function destroy(Tournament $tournament): RedirectResponse
    {
        $tournament->delete();

        return redirect()->route('admin.tournaments.index')
            ->with('success', 'Turnamen berhasil dihapus.');
    }

    public function updateStatus(Request $request, Tournament $tournament): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,open,closed,ongoing,completed'],
        ]);

        if ($validated['status'] === 'ongoing' && !$tournament->matches()->exists()) {
            return back()->with('error', 'Generate bracket terlebih dahulu sebelum mengubah status ke Ongoing.');
        }

        $tournament->status = $validated['status'];
        $tournament->save();

        return back()->with('success', 'Status turnamen berhasil diubah menjadi ' . strtoupper($validated['status']) . '.');
    }

    public function toggleBracketPublish(Tournament $tournament): RedirectResponse
    {
        if (!$tournament->is_bracket_published && !$tournament->matches()->exists()) {
            return back()->with('error', 'Bracket belum di-generate untuk turnamen ini.');
        }

        $tournament->is_bracket_published = !$tournament->is_bracket_published;
        $tournament->save();

        $msg = $tournament->is_bracket_published
            ? 'Bracket turnamen dipublikasikan ke halaman publik.'
            : 'Publikasi bracket disembunyikan dari halaman publik.';

        return back()->with('success', $msg);
    }
}
