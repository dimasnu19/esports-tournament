<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EventHistoryService
{
    /**
     * Ambil seluruh riwayat pendaftaran event dan pencapaian title juara (1, 2, 3) untuk satu akun user.
     *
     * @return array{
     *     histories: Collection<int, object>,
     *     titles: Collection<int, object>,
     *     stats: array<string, int>
     * }
     */
    public function getUserEventHistory(int $userId, ?string $filter = null): array
    {
        $empty = [
            'histories' => collect(),
            'titles' => collect(),
            'stats' => [
                'total_events' => 0,
                'approved_events' => 0,
                'champion_count' => 0,
                'runner_up_count' => 0,
                'third_place_count' => 0,
                'total_titles' => 0,
            ],
        ];

        if (!Schema::hasTable('teams') || !Schema::hasTable('registrations') || !Schema::hasTable('tournaments')) {
            return $empty;
        }

        $teamRoles = $this->resolveUserTeamRoles($userId);

        if ($teamRoles->isEmpty()) {
            return $empty;
        }

        $hasGames = Schema::hasTable('games');
        $hasMatches = Schema::hasTable('matches');

        $query = DB::table('registrations')
            ->join('tournaments', 'registrations.tournament_id', '=', 'tournaments.id')
            ->join('teams', 'registrations.team_id', '=', 'teams.id')
            ->whereIn('registrations.team_id', $teamRoles->keys()->all())
            ->where('tournaments.status', '!=', 'draft')
            ->select([
                'registrations.id as registration_id',
                'registrations.tournament_id',
                'registrations.team_id',
                'registrations.status as registration_status',
                'registrations.admin_note',
                'registrations.created_at as registered_at',
                'tournaments.name as tournament_name',
                'tournaments.status as tournament_status',
                'tournaments.start_date',
                'tournaments.registration_deadline',
                'tournaments.prize_info',
                'teams.name as team_name',
                'teams.logo as team_logo',
            ]);

        if ($hasGames) {
            $query->leftJoin('games', 'tournaments.game_id', '=', 'games.id')
                ->addSelect([
                    'games.name as game_name',
                    'games.logo as game_logo',
                    'games.team_size',
                ]);
        }

        $rows = $query->orderByDesc('tournaments.start_date')
            ->orderByDesc('registrations.created_at')
            ->get();

        if ($rows->isEmpty()) {
            return $empty;
        }

        $podiumMatchesByTournament = collect();
        if ($hasMatches) {
            $tournamentIds = $rows->pluck('tournament_id')->unique()->values()->all();
            $matchQuery = DB::table('matches')
                ->whereIn('tournament_id', $tournamentIds)
                ->whereIn('match_type', ['final', 'third_place']);

            if (Schema::hasColumn('matches', 'stage')) {
                $matchQuery->where('stage', '!=', 'wave');
            }

            $podiumMatchesByTournament = $matchQuery->get()->groupBy('tournament_id');
        }

        $histories = $rows->map(function ($row) use ($teamRoles, $podiumMatchesByTournament) {
            $placement = null;
            $matchScore = null;

            if ($row->tournament_status === 'completed' && $row->registration_status === 'approved') {
                $tourMatches = $podiumMatchesByTournament->get($row->tournament_id, collect());
                $finalMatch = $tourMatches->firstWhere('match_type', 'final');
                $thirdMatch = $tourMatches->firstWhere('match_type', 'third_place');

                if ($finalMatch && $finalMatch->winner_id) {
                    if ((int) $finalMatch->winner_id === (int) $row->team_id) {
                        $placement = 1;
                        $matchScore = ($finalMatch->score1 ?? 0) . ' - ' . ($finalMatch->score2 ?? 0);
                    } elseif (
                        (int) $finalMatch->team1_id === (int) $row->team_id
                        || (int) $finalMatch->team2_id === (int) $row->team_id
                    ) {
                        $placement = 2;
                        $matchScore = ($finalMatch->score1 ?? 0) . ' - ' . ($finalMatch->score2 ?? 0);
                    }
                }

                if ($placement === null && $thirdMatch && $thirdMatch->winner_id) {
                    if ((int) $thirdMatch->winner_id === (int) $row->team_id) {
                        $placement = 3;
                        $matchScore = ($thirdMatch->score1 ?? 0) . ' - ' . ($thirdMatch->score2 ?? 0);
                    }
                }
            }

            $title = match ($placement) {
                1 => 'Juara 1 — ' . $row->tournament_name,
                2 => 'Juara 2 — ' . $row->tournament_name,
                3 => 'Juara 3 — ' . $row->tournament_name,
                default => ($row->registration_status === 'approved' && $row->tournament_status === 'completed')
                    ? 'Pernah Mengikuti — ' . $row->tournament_name
                    : null,
            };

            $shortTitle = match ($placement) {
                1 => 'Juara 1',
                2 => 'Juara 2',
                3 => 'Juara 3',
                default => ($row->registration_status === 'approved' && $row->tournament_status === 'completed')
                    ? 'Pernah Mengikuti'
                    : null,
            };

            return (object) [
                'registration_id' => $row->registration_id,
                'tournament_id' => $row->tournament_id,
                'tournament_name' => $row->tournament_name,
                'tournament_status' => $row->tournament_status,
                'start_date' => $row->start_date,
                'prize_info' => $row->prize_info,
                'game_name' => $row->game_name ?? 'Mobile Legends: Bang Bang',
                'game_logo' => $row->game_logo ?? null,
                'team_id' => $row->team_id,
                'team_name' => $row->team_name,
                'team_logo' => $row->team_logo,
                'team_role' => $teamRoles->get((int) $row->team_id, 'Anggota'),
                'registration_status' => $row->registration_status,
                'admin_note' => $row->admin_note,
                'registered_at' => $row->registered_at,
                'placement' => $placement,
                'is_podium' => in_array($placement, [1, 2, 3], true),
                'title' => $title,
                'short_title' => $shortTitle,
                'match_score' => $matchScore,
            ];
        });

        $titles = $histories->filter(fn ($item) => $item->is_podium)->values();

        $stats = [
            'total_events' => $histories->count(),
            'approved_events' => $histories->where('registration_status', 'approved')->count(),
            'champion_count' => $titles->where('placement', 1)->count(),
            'runner_up_count' => $titles->where('placement', 2)->count(),
            'third_place_count' => $titles->where('placement', 3)->count(),
            'total_titles' => $titles->count(),
        ];

        if ($filter === 'podium') {
            $histories = $histories->filter(fn ($item) => $item->is_podium)->values();
        } elseif ($filter === 'completed') {
            $histories = $histories->filter(fn ($item) => $item->tournament_status === 'completed')->values();
        } elseif (in_array($filter, ['pending', 'approved', 'rejected', 'disqualified'], true)) {
            $histories = $histories->filter(fn ($item) => $item->registration_status === $filter)->values();
        }

        return [
            'histories' => $histories,
            'titles' => $titles,
            'stats' => $stats,
        ];
    }

    /**
     * Ambil ringkasan riwayat/title akun pada satu turnamen tertentu (untuk halaman detail turnamen).
     */
    public function getUserTournamentEntry(int $userId, int $tournamentId): ?object
    {
        $history = $this->getUserEventHistory($userId);

        return $history['histories']->firstWhere('tournament_id', $tournamentId);
    }

    /**
     * Mengambil mapping team_id => peran user ('Kapten' atau 'Anggota') untuk tim yang pernah diikuti user.
     *
     * @return Collection<int, string>
     */
    protected function resolveUserTeamRoles(int $userId): Collection
    {
        $roles = collect();

        if (Schema::hasTable('team_members')) {
            $memberTeamIds = DB::table('team_members')
                ->where('user_id', $userId)
                ->where('status', 'accepted')
                ->pluck('team_id');

            foreach ($memberTeamIds as $teamId) {
                $roles->put((int) $teamId, 'Anggota');
            }
        }

        $captainedTeamIds = DB::table('teams')
            ->where('captain_id', $userId)
            ->pluck('id');

        foreach ($captainedTeamIds as $teamId) {
            $roles->put((int) $teamId, 'Kapten');
        }

        return $roles;
    }
}
