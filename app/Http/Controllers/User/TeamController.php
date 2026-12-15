<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $activeTeam = Team::with(['game', 'captain', 'acceptedMembers.user'])
            ->where('captain_id', $user->id)
            ->orWhereHas('acceptedMembers', fn ($q) => $q->where('user_id', $user->id))
            ->first();

        $pendingInvitations = TeamMember::with(['team.game', 'team.captain'])
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.participant.teams.index', compact('activeTeam', 'pendingInvitations'));
    }

    public function create(): View|RedirectResponse
    {
        if ($this->userHasActiveTeam((int) Auth::id())) {
            return redirect()->route('user.teams.index')
                ->with('error', 'Anda sudah tergabung dalam tim aktif. Satu akun hanya boleh bergabung dalam 1 tim.');
        }

        $defaultGame = Game::firstOrCreate(
            ['name' => 'Mobile Legends: Bang Bang'],
            [
                'description' => 'Turnamen MOBA 5v5 Mobile Legends: Bang Bang.',
                'team_size' => 5,
            ]
        );

        return view('admin.participant.teams.create', compact('defaultGame'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($this->userHasActiveTeam((int) $user->id)) {
            return redirect()->route('user.teams.index')
                ->with('error', 'Anda sudah tergabung dalam tim aktif.');
        }

        $defaultGame = Game::firstOrCreate(
            ['name' => 'Mobile Legends: Bang Bang'],
            [
                'description' => 'Turnamen MOBA 5v5 Mobile Legends: Bang Bang.',
                'team_size' => 5,
            ]
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:teams,name'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('teams', 'public');
        }

        $team = DB::transaction(function () use ($validated, $defaultGame, $user, $logoPath) {
            $team = Team::create([
                'game_id' => $defaultGame->id,
                'captain_id' => $user->id,
                'name' => $validated['name'],
                'logo' => $logoPath,
                'is_blacklisted' => false,
            ]);

            TeamMember::create([
                'team_id' => $team->id,
                'user_id' => $user->id,
                'status' => 'accepted',
            ]);

            // Tolak undangan pending lain otomatis setelah membuat tim
            TeamMember::where('user_id', $user->id)
                ->where('team_id', '!=', $team->id)
                ->where('status', 'pending')
                ->delete();

            return $team;
        });

        return redirect()->route('user.teams.show', $team)
            ->with('success', "Tim {$team->name} berhasil dibuat! Undang 4 anggota lain agar roster berjumlah 5 pemain.");
    }

    public function show(Team $team): View|RedirectResponse
    {
        $user = Auth::user();

        $isMember = (int) $team->captain_id === (int) $user->id
            || $team->members()->where('user_id', $user->id)->where('status', 'accepted')->exists();

        if (!$isMember) {
            abort(403, 'Anda tidak tergabung dalam tim ini.');
        }

        $team->load(['game', 'captain', 'members.user', 'registrations.tournament']);
        $isLocked = $this->isTeamRosterLocked($team);

        return view('admin.participant.teams.show', compact('team', 'isLocked'));
    }

    public function inviteMember(Request $request, Team $team): RedirectResponse
    {
        $user = Auth::user();
        if ((int) $team->captain_id !== (int) $user->id) {
            abort(403, 'Hanya kapten tim yang dapat mengundang anggota.');
        }

        if ($this->isTeamRosterLocked($team)) {
            return back()->with('error', 'Roster tim terkunci karena tim sudah berstatus Approved pada turnamen yang sedang Ongoing.');
        }

        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
        ]);

        $identifier = trim($validated['identifier']);
        $target = User::where('role', 'user')
            ->where(function ($q) use ($identifier) {
                $q->where('email', $identifier)->orWhere('nickname', $identifier);
            })
            ->first();

        if (!$target) {
            return back()->with('error', 'Akun peserta dengan email atau nickname tersebut tidak ditemukan.');
        }

        if ($target->is_blacklisted) {
            return back()->with('error', 'Akun tersebut sedang berstatus blacklist dan tidak dapat diundang.');
        }

        if ($this->userHasActiveTeam((int) $target->id)) {
            return back()->with('error', 'Pemain tersebut sudah tergabung dalam tim aktif lain.');
        }

        if ($team->members()->where('user_id', $target->id)->exists()) {
            return back()->with('error', 'Pemain tersebut sudah ada di daftar anggota/undangan tim ini.');
        }

        $maxSize = (int) ($team->game->team_size ?? 5);
        if ($team->acceptedMembers()->count() >= $maxSize) {
            return back()->with('error', "Jumlah anggota aktif sudah mencapai batas maksimal ({$maxSize} pemain).");
        }

        TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $target->id,
            'status' => 'pending',
        ]);

        return back()->with('success', "Undangan berhasil dikirim ke {$target->name} ({$target->nickname}).");
    }

    public function respondInvitation(Request $request, TeamMember $member): RedirectResponse
    {
        $user = Auth::user();
        if ((int) $member->user_id !== (int) $user->id || $member->status !== 'pending') {
            abort(403, 'Undangan tidak valid.');
        }

        $validated = $request->validate([
            'action' => ['required', 'in:accept,reject'],
        ]);

        if ($validated['action'] === 'reject') {
            $member->delete();

            return back()->with('success', 'Undangan tim berhasil ditolak.');
        }

        if ($this->userHasActiveTeam((int) $user->id)) {
            return back()->with('error', 'Anda sudah tergabung dalam tim aktif lain.');
        }

        $team = $member->team()->with('game')->firstOrFail();
        $maxSize = (int) ($team->game->team_size ?? 5);

        if ($team->acceptedMembers()->count() >= $maxSize) {
            return back()->with('error', 'Slot anggota aktif tim ini sudah penuh.');
        }

        DB::transaction(function () use ($member, $user) {
            $member->update(['status' => 'accepted']);

            TeamMember::where('user_id', $user->id)
                ->where('id', '!=', $member->id)
                ->where('status', 'pending')
                ->delete();
        });

        return redirect()->route('user.teams.show', $team)
            ->with('success', "Anda resmi bergabung dengan tim {$team->name}.");
    }

    public function removeMember(Team $team, TeamMember $member): RedirectResponse
    {
        $user = Auth::user();
        if ((int) $team->captain_id !== (int) $user->id) {
            abort(403, 'Hanya kapten tim yang dapat mengeluarkan anggota.');
        }

        if ((int) $member->team_id !== (int) $team->id) {
            abort(404);
        }

        if ((int) $member->user_id === (int) $team->captain_id) {
            return back()->with('error', 'Kapten tidak dapat dikeluarkan dari tim.');
        }

        if ($this->isTeamRosterLocked($team)) {
            return back()->with('error', 'Roster terkunci karena tim berstatus Approved pada turnamen Ongoing.');
        }

        $member->delete();

        return back()->with('success', 'Anggota/undangan berhasil dihapus dari tim.');
    }

    public function destroy(Team $team): RedirectResponse
    {
        $user = Auth::user();
        if ((int) $team->captain_id !== (int) $user->id) {
            abort(403, 'Hanya kapten tim yang dapat membubarkan tim.');
        }

        if ($this->isTeamRosterLocked($team)) {
            return back()->with('error', 'Tim tidak dapat dibubarkan selama berstatus Approved pada turnamen Ongoing.');
        }

        if ($team->logo) {
            Storage::disk('public')->delete($team->logo);
        }

        $team->delete();

        return redirect()->route('user.teams.index')
            ->with('success', 'Tim berhasil dibubarkan.');
    }

    protected function userHasActiveTeam(int $userId): bool
    {
        return Team::where('captain_id', $userId)->exists()
            || TeamMember::where('user_id', $userId)->where('status', 'accepted')->exists();
    }

    protected function isTeamRosterLocked(Team $team): bool
    {
        return Registration::where('team_id', $team->id)
            ->where('status', 'approved')
            ->whereHas('tournament', fn ($q) => $q->where('status', 'ongoing'))
            ->exists();
    }
}
