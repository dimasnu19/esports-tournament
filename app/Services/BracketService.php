<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BracketService
{
    /**
     * Generate a single-stage Single Elimination bracket (kompatibel mode klasik 4+ tim).
     */
    public function generateSingleElimination(Tournament $tournament): void
    {
        if ($tournament->status !== 'closed') {
            throw new RuntimeException('Bracket hanya dapat di-generate jika status turnamen adalah Closed Registration.');
        }

        if ($tournament->matches()->exists()) {
            throw new RuntimeException('Bracket untuk turnamen ini sudah pernah di-generate.');
        }

        $teamIds = $tournament->approvedRegistrations()
            ->pluck('team_id')
            ->values()
            ->all();

        $totalTeams = count($teamIds);
        $minRequired = max(4, (int) $tournament->min_teams);

        if ($totalTeams < $minRequired) {
            throw new RuntimeException("Minimal {$minRequired} tim berstatus Approved diperlukan untuk membuat bracket (saat ini: {$totalTeams} tim).");
        }

        shuffle($teamIds);

        DB::transaction(function () use ($tournament, $teamIds) {
            $this->buildBracketTree(
                tournamentId: $tournament->id,
                teamIds: $teamIds,
                stage: 'playoff',
                waveNumber: null,
                withThirdPlace: true,
                bestOfResolver: null
            );
        });
    }

    /**
     * Generate bracket kualifikasi per Wave (10 Wave, maks 10 tim per Wave, skema BO1).
     * Pemenang final setiap Wave otomatis mendapatkan Tiket Playoff.
     */
    public function generateWaveBrackets(Tournament $tournament): int
    {
        if ($tournament->status !== 'closed') {
            throw new RuntimeException('Bracket Wave hanya dapat di-generate jika status turnamen adalah Closed Registration.');
        }

        if ($tournament->matches()->where('stage', 'wave')->exists()) {
            throw new RuntimeException('Bracket Wave untuk turnamen ini sudah pernah di-generate.');
        }

        $approved = $tournament->approvedRegistrations()->orderBy('id')->get();
        if ($approved->count() < 2) {
            throw new RuntimeException('Minimal terdapat tim berstatus Approved untuk membuat bracket Wave.');
        }

        $grouped = $this->partitionRegistrationsIntoWaves($approved);

        DB::transaction(function () use ($tournament, $grouped) {
            foreach ($grouped as $waveNumber => $waveRegs) {
                if ($waveRegs->isEmpty()) {
                    continue;
                }

                // Pastikan registration memiliki wave_number tersimpan
                foreach ($waveRegs as $reg) {
                    if ((int) $reg->wave_number !== (int) $waveNumber) {
                        $reg->wave_number = (int) $waveNumber;
                        $reg->save();
                    }
                }

                $teamIds = $waveRegs->pluck('team_id')->values()->all();
                if (count($teamIds) < 2) {
                    // Jika 1 tim saja di Wave ini, buat final wave berstatus bye agar langsung pegang Tiket Playoff
                    TournamentMatch::create([
                        'tournament_id' => $tournament->id,
                        'stage' => 'wave',
                        'wave_number' => (int) $waveNumber,
                        'best_of' => 1,
                        'round' => 1,
                        'match_number' => 1,
                        'match_type' => 'final',
                        'team1_id' => $teamIds[0],
                        'team2_id' => null,
                        'winner_id' => $teamIds[0],
                        'status' => 'bye',
                    ]);
                    continue;
                }

                shuffle($teamIds);

                $this->buildBracketTree(
                    tournamentId: $tournament->id,
                    teamIds: $teamIds,
                    stage: 'wave',
                    waveNumber: (int) $waveNumber,
                    withThirdPlace: false,
                    bestOfResolver: fn () => 1 // Seluruh babak Wave menggunakan BO1
                );
            }
        });

        return $grouped->filter(fn ($regs) => $regs->isNotEmpty())->count();
    }

    /**
     * Generate bracket Babak Playoff dari 10 pemenang Wave (Tiket Playoff).
     * Skema: Playoff BO3, Semifinal & Juara 3 BO5, Grand Final BO7.
     */
    public function generatePlayoffBracket(Tournament $tournament): int
    {
        if ($tournament->matches()->where('stage', 'playoff')->exists()) {
            throw new RuntimeException('Bracket Playoff untuk turnamen ini sudah pernah di-generate.');
        }

        $waveFinals = $tournament->matches()
            ->where('stage', 'wave')
            ->where('match_type', 'final')
            ->orderBy('wave_number')
            ->get();

        if ($waveFinals->isEmpty()) {
            throw new RuntimeException('Bracket Wave belum di-generate. Jalankan Generate Bracket 10 Wave terlebih dahulu.');
        }

        $unfinished = $waveFinals->filter(fn ($m) => empty($m->winner_id));
        if ($unfinished->isNotEmpty()) {
            $waveList = $unfinished->pluck('wave_number')->implode(', ');
            throw new RuntimeException("Babak Wave {$waveList} belum memiliki pemenang Tiket Playoff.");
        }

        $winnerTeamIds = $waveFinals->pluck('winner_id')->unique()->values()->all();
        if (count($winnerTeamIds) < 4) {
            throw new RuntimeException('Minimal 4 pemenang Wave diperlukan untuk menjalankan Babak Playoff & perebutan Juara 3.');
        }

        shuffle($winnerTeamIds);

        DB::transaction(function () use ($tournament, $winnerTeamIds) {
            $this->buildBracketTree(
                tournamentId: $tournament->id,
                teamIds: $winnerTeamIds,
                stage: 'playoff',
                waveNumber: null,
                withThirdPlace: true,
                bestOfResolver: function (int $round, int $totalRounds, string $matchType): int {
                    if ($matchType === 'final') {
                        return 7; // Grand Final BO7
                    }
                    if ($matchType === 'third_place' || $round === $totalRounds - 1) {
                        return 5; // Semifinal & Perebutan Juara 3 BO5
                    }

                    return 3; // Playoff awal BO3
                }
            );
        });

        return count($winnerTeamIds);
    }

    /**
     * Advance match winner to the next round and send semifinal loser to third-place match.
     */
    public function advanceWinner(TournamentMatch $match, int $winnerId): void
    {
        if ($match->next_match_id) {
            $nextMatch = TournamentMatch::find($match->next_match_id);
            if ($nextMatch) {
                if ((int) $match->next_match_slot === 1) {
                    $nextMatch->team1_id = $winnerId;
                } else {
                    $nextMatch->team2_id = $winnerId;
                }
                $nextMatch->save();
            }
        }

        if ($match->loser_next_match_id) {
            $loserId = null;
            if ((int) $match->team1_id === $winnerId) {
                $loserId = $match->team2_id;
            } elseif ((int) $match->team2_id === $winnerId) {
                $loserId = $match->team1_id;
            }

            if ($loserId) {
                $thirdPlaceMatch = TournamentMatch::find($match->loser_next_match_id);
                if ($thirdPlaceMatch) {
                    if ((int) $match->match_number === 1) {
                        $thirdPlaceMatch->team1_id = $loserId;
                    } else {
                        $thirdPlaceMatch->team2_id = $loserId;
                    }
                    $thirdPlaceMatch->save();
                }
            }
        }
    }

    /**
     * When a team is disqualified during an ongoing tournament,
     * award active matches to the opponent by Walkover (WO) and advance them.
     */
    public function handleDisqualificationWalkover(Registration $registration): void
    {
        $teamId = (int) $registration->team_id;

        $activeMatches = TournamentMatch::where('tournament_id', $registration->tournament_id)
            ->whereIn('status', ['pending', 'scheduled'])
            ->where(function ($query) use ($teamId) {
                $query->where('team1_id', $teamId)
                    ->orWhere('team2_id', $teamId);
            })
            ->get();

        foreach ($activeMatches as $match) {
            $opponentId = ((int) $match->team1_id === $teamId)
                ? $match->team2_id
                : $match->team1_id;

            $match->status = 'walkover';
            $match->winner_id = $opponentId;
            $match->save();

            if ($opponentId) {
                $this->advanceWinner($match, (int) $opponentId);
            }
        }
    }

    /**
     * Bangun pohon Single Elimination secara seragam untuk Wave maupun Playoff.
     */
    protected function buildBracketTree(
        int $tournamentId,
        array $teamIds,
        string $stage,
        ?int $waveNumber,
        bool $withThirdPlace,
        ?callable $bestOfResolver
    ): void {
        $totalTeams = count($teamIds);
        $power = 1;
        while ($power < $totalTeams) {
            $power *= 2;
        }

        $totalRounds = (int) log($power, 2);
        $round1MatchesCount = (int) ($power / 2);
        $numByes = $power - $totalTeams;

        $createdMatches = [];

        $finalMatch = TournamentMatch::create([
            'tournament_id' => $tournamentId,
            'stage' => $stage,
            'wave_number' => $waveNumber,
            'best_of' => $bestOfResolver ? $bestOfResolver($totalRounds, $totalRounds, 'final') : null,
            'round' => $totalRounds,
            'match_number' => 1,
            'match_type' => 'final',
            'status' => 'pending',
        ]);

        $thirdPlaceMatch = null;
        if ($withThirdPlace && $totalRounds >= 2) {
            $thirdPlaceMatch = TournamentMatch::create([
                'tournament_id' => $tournamentId,
                'stage' => $stage,
                'wave_number' => $waveNumber,
                'best_of' => $bestOfResolver ? $bestOfResolver($totalRounds, $totalRounds, 'third_place') : null,
                'round' => $totalRounds,
                'match_number' => 2,
                'match_type' => 'third_place',
                'status' => 'pending',
            ]);
        }

        $createdMatches[$totalRounds][1] = $finalMatch;

        for ($round = $totalRounds - 1; $round >= 1; $round--) {
            $matchesInRound = (int) pow(2, $totalRounds - $round);

            for ($matchNumber = 1; $matchNumber <= $matchesInRound; $matchNumber++) {
                $parentMatchNumber = (int) ceil($matchNumber / 2);
                $nextMatch = $createdMatches[$round + 1][$parentMatchNumber];
                $nextMatchSlot = ($matchNumber % 2 === 1) ? 1 : 2;
                $loserNextMatchId = ($thirdPlaceMatch && $round === $totalRounds - 1) ? $thirdPlaceMatch->id : null;

                $createdMatches[$round][$matchNumber] = TournamentMatch::create([
                    'tournament_id' => $tournamentId,
                    'stage' => $stage,
                    'wave_number' => $waveNumber,
                    'best_of' => $bestOfResolver ? $bestOfResolver($round, $totalRounds, 'regular') : null,
                    'round' => $round,
                    'match_number' => $matchNumber,
                    'match_type' => 'regular',
                    'next_match_id' => $nextMatch->id,
                    'next_match_slot' => $nextMatchSlot,
                    'loser_next_match_id' => $loserNextMatchId,
                    'status' => 'pending',
                ]);
            }
        }

        $byeOrder = [];
        for ($i = 1; $i <= $round1MatchesCount; $i += 2) {
            $byeOrder[] = $i;
        }
        for ($i = 2; $i <= $round1MatchesCount; $i += 2) {
            $byeOrder[] = $i;
        }
        $byeMatchNumbers = array_slice($byeOrder, 0, $numByes);

        $teamIndex = 0;
        for ($matchNumber = 1; $matchNumber <= $round1MatchesCount; $matchNumber++) {
            /** @var TournamentMatch $match */
            $match = $createdMatches[1][$matchNumber];
            $isBye = in_array($matchNumber, $byeMatchNumbers, true);

            $team1Id = $teamIds[$teamIndex++] ?? null;
            $team2Id = $isBye ? null : ($teamIds[$teamIndex++] ?? null);

            $match->team1_id = $team1Id;
            $match->team2_id = $team2Id;

            if ($team1Id && !$team2Id) {
                $match->status = 'bye';
                $match->winner_id = $team1Id;
                $match->save();

                $this->advanceWinner($match, $team1Id);
            } else {
                $match->save();
            }
        }
    }

    /**
     * Distribusikan registrasi approved ke Wave 1..10 (maks 10 tim per Wave).
     */
    protected function partitionRegistrationsIntoWaves($approved)
    {
        $waves = collect();
        for ($w = 1; $w <= 10; $w++) {
            $waves->put($w, collect());
        }

        $unassigned = collect();
        foreach ($approved as $reg) {
            $w = (int) ($reg->wave_number ?? 0);
            if ($w >= 1 && $w <= 10 && $waves->get($w)->count() < 10) {
                $waves->get($w)->push($reg);
            } else {
                $unassigned->push($reg);
            }
        }

        foreach ($unassigned as $reg) {
            for ($w = 1; $w <= 10; $w++) {
                if ($waves->get($w)->count() < 10) {
                    $waves->get($w)->push($reg);
                    break;
                }
            }
        }

        return $waves;
    }
}
