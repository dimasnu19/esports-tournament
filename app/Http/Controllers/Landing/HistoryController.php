<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\EventHistoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class HistoryController extends Controller
{
    public function __construct(
        protected EventHistoryService $historyService
    ) {}

    /**
     * Riwayat event & koleksi title juara berada di Dashboard Profil peserta.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user && $user->role !== 'admin') {
            return redirect()->to(route('user.profile.edit', $request->only('filter')) . '#riwayat');
        }

        $filter = $request->query('filter');
        $result = $this->historyService->getUserEventHistory((int) $user->id, $filter);

        return view('landing.history', [
            'profileUser' => $user,
            'histories' => $result['histories'],
            'titles' => $result['titles'],
            'stats' => $result['stats'],
            'filter' => $filter,
            'isOwnProfile' => true,
        ]);
    }

    /**
     * Menampilkan riwayat event & koleksi title juara publik berdasarkan nickname atau ID pemain.
     */
    public function player(Request $request, string $identifier)
    {
        $query = User::query();

        if (Schema::hasColumn('users', 'nickname')) {
            $query->where('nickname', $identifier)->orWhere('id', $identifier);
        } else {
            $query->where('id', $identifier);
        }

        $player = $query->firstOrFail();
        $filter = $request->query('filter');

        $result = $this->historyService->getUserEventHistory((int) $player->id, $filter);

        return view('landing.history', [
            'profileUser' => $player,
            'histories' => $result['histories'],
            'titles' => $result['titles'],
            'stats' => $result['stats'],
            'filter' => $filter,
            'isOwnProfile' => Auth::check() && (int) Auth::id() === (int) $player->id,
        ]);
    }
}
