<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');

        $teams = Team::with(['game', 'captain', 'acceptedMembers.user'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('captain', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('nickname', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10, ['*'], 'teams_page');

        $players = User::where('role', 'user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('nickname', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'players_page');

        return view('admin.teams.index', compact('teams', 'players', 'search'));
    }

    public function toggleTeamBlacklist(Request $request, Team $team): RedirectResponse
    {
        if (!$team->is_blacklisted) {
            $validated = $request->validate([
                'blacklist_reason' => ['required', 'string', 'max:500'],
            ]);

            $team->update([
                'is_blacklisted' => true,
                'blacklist_reason' => $validated['blacklist_reason'],
            ]);

            return back()->with('success', "Tim {$team->name} berhasil di-blacklist.");
        }

        $team->update([
            'is_blacklisted' => false,
            'blacklist_reason' => null,
        ]);

        return back()->with('success', "Status blacklist tim {$team->name} telah dicabut.");
    }

    public function toggleUserBlacklist(Request $request, User $user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Akun admin tidak dapat di-blacklist.');
        }

        if (!$user->is_blacklisted) {
            $validated = $request->validate([
                'blacklist_reason' => ['required', 'string', 'max:500'],
            ]);

            $user->update([
                'is_blacklisted' => true,
                'blacklist_reason' => $validated['blacklist_reason'],
            ]);

            return back()->with('success', "Pemain {$user->name} ({$user->nickname}) berhasil di-blacklist.");
        }

        $user->update([
            'is_blacklisted' => false,
            'blacklist_reason' => null,
        ]);

        return back()->with('success', "Status blacklist pemain {$user->name} telah dicabut.");
    }
}
