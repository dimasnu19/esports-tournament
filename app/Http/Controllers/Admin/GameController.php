<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(): View
    {
        $games = Game::withCount(['tournaments', 'teams'])
            ->latest()
            ->paginate(10);

        return view('admin.games.index', compact('games'));
    }

    public function create(): View|RedirectResponse
    {
        if (Game::exists()) {
            return redirect()->route('admin.games.index')
                ->with('error', 'Sistem ini hanya menggunakan 1 game (Mobile Legends: Bang Bang).');
        }

        return view('admin.games.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (Game::exists()) {
            return redirect()->route('admin.games.index')
                ->with('error', 'Tidak dapat menambah game baru karena sistem dikhususkan untuk 1 game.');
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'team_size' => ['required', 'integer', 'min:1', 'max:20'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('games', 'public');
        }

        Game::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'team_size' => $validated['team_size'],
            'logo' => $logoPath,
        ]);

        return redirect()->route('admin.games.index')
            ->with('success', 'Master game berhasil ditambahkan.');
    }

    public function edit(Game $game): View
    {
        return view('admin.games.edit', compact('game'));
    }

    public function update(Request $request, Game $game): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'team_size' => ['required', 'integer', 'min:1', 'max:20'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($game->logo) {
                Storage::disk('public')->delete($game->logo);
            }
            $game->logo = $request->file('logo')->store('games', 'public');
        }

        $game->name = $validated['name'];
        $game->description = $validated['description'] ?? null;
        $game->team_size = $validated['team_size'];
        $game->save();

        return redirect()->route('admin.games.index')
            ->with('success', 'Data game berhasil diperbarui.');
    }

    public function destroy(Game $game): RedirectResponse
    {
        if ($game->tournaments()->exists()) {
            return redirect()->route('admin.games.index')
                ->with('error', 'Game tidak dapat dihapus karena masih terhubung dengan data turnamen.');
        }

        if ($game->teams()->exists()) {
            return redirect()->route('admin.games.index')
                ->with('error', 'Game tidak dapat dihapus karena masih memiliki tim terdaftar.');
        }

        if ($game->logo) {
            Storage::disk('public')->delete($game->logo);
        }

        $game->delete();

        return redirect()->route('admin.games.index')
            ->with('success', 'Data game berhasil dihapus.');
    }
}
