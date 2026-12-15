<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Services\EventHistoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request, EventHistoryService $historyService): View
    {
        $user = Auth::user();
        $filter = $request->query('filter');

        $activeTeam = Team::with(['game', 'captain', 'members.user', 'registrations.tournament'])
            ->where('captain_id', $user->id)
            ->orWhereHas('acceptedMembers', fn ($q) => $q->where('user_id', $user->id))
            ->first();

        $isCaptain = $activeTeam && (int) $activeTeam->captain_id === (int) $user->id;
        $isLocked = $activeTeam
            ? Registration::where('team_id', $activeTeam->id)
                ->where('status', 'approved')
                ->whereHas('tournament', fn ($q) => $q->where('status', 'ongoing'))
                ->exists()
            : false;

        $pendingInvitations = TeamMember::with(['team.game', 'team.captain'])
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $historyData = $historyService->getUserEventHistory((int) $user->id, $filter);

        return view('landing.participant.profile', [
            'user' => $user,
            'activeTeam' => $activeTeam,
            'isCaptain' => $isCaptain,
            'isLocked' => $isLocked,
            'pendingInvitations' => $pendingInvitations,
            'histories' => $historyData['histories'],
            'titles' => $historyData['titles'],
            'stats' => $historyData['stats'],
            'filter' => $filter,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nickname' => ['required', 'string', 'max:100', Rule::unique('users', 'nickname')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $avatarPath = $user->avatar;

        if ($request->boolean('remove_avatar') && $avatarPath) {
            Storage::disk('public')->delete($avatarPath);
            $avatarPath = null;
        }

        if ($request->hasFile('avatar')) {
            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $data = [
            'name' => $validated['name'],
            'nickname' => $validated['nickname'],
            'email' => $validated['email'],
            'avatar' => $avatarPath,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return back()->with('success', 'Profil peserta berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'confirm_delete' => ['required', 'string', 'in:delete'],
        ], [
            'confirm_delete.required' => 'Ketik kata "delete" untuk mengonfirmasi penghapusan akun.',
            'confirm_delete.in' => 'Konfirmasi tidak sesuai. Anda harus mengetik kata "delete" dengan tepat.',
        ]);

        $user = Auth::user();

        $captainedTeam = Team::with('acceptedMembers')->where('captain_id', $user->id)->first();
        if ($captainedTeam) {
            $inOngoing = Registration::where('team_id', $captainedTeam->id)
                ->where('status', 'approved')
                ->whereHas('tournament', fn ($q) => $q->where('status', 'ongoing'))
                ->exists();

            if ($inOngoing) {
                return back()
                    ->with('open_settings', true)
                    ->with('error', "Akun tidak dapat dihapus selama tim {$captainedTeam->name} sedang bertanding pada turnamen Ongoing.");
            }

            $otherAcceptedCount = $captainedTeam->acceptedMembers
                ->filter(fn ($m) => (int) $m->user_id !== (int) $user->id)
                ->count();

            if ($otherAcceptedCount > 0) {
                return back()
                    ->with('open_settings', true)
                    ->with('error', "Anda masih menjadi Kapten Tim {$captainedTeam->name}. Serahkan wewenang kapten ke anggota lain atau bubarkan tim terlebih dahulu.");
            }

            if ($captainedTeam->logo) {
                Storage::disk('public')->delete($captainedTeam->logo);
            }
            $captainedTeam->delete();
        } else {
            // Jika anggota biasa di tim yang sedang ongoing, cegah penghapusan agar roster 5v5 tetap utuh
            $memberTeam = Team::whereHas('acceptedMembers', fn ($q) => $q->where('user_id', $user->id))->first();
            if ($memberTeam) {
                $inOngoing = Registration::where('team_id', $memberTeam->id)
                    ->where('status', 'approved')
                    ->whereHas('tournament', fn ($q) => $q->where('status', 'ongoing'))
                    ->exists();

                if ($inOngoing) {
                    return back()
                        ->with('open_settings', true)
                        ->with('error', "Akun tidak dapat dihapus selama tim {$memberTeam->name} sedang bertanding pada turnamen Ongoing.");
                }
            }
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Akun Anda telah dihapus secara permanen.');
    }
}
