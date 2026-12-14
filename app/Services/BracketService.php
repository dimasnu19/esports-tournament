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
     * Generate a Single Elimination bracket for a closed tournament.
     * Supports automatic first-round byes when team count is not a power of 2,
     * and creates a third-place match between semifinal losers.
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

        $power = 1;
        while ($power < $totalTeams) {
            $power *= 2;
        }

        $totalRounds = (int) log($power, 2);
        $round1MatchesCount = (int) ($power / 2);
        $numByes = $power - $totalTeams;

        DB::transaction(function () use ($tournament, $teamIds, $totalRounds, $round1MatchesCount, $numByes) {
            $createdMatches = [];

            // Create Final & Third-Place matches first so lower rounds can reference their IDs.
            $finalMatch = TournamentMatch::create([
                'tournament_id' => $tournament->id,
                'round' => $totalRounds,
                'match_number' => 1,
                'match_type' => 'final',
                'status' => 'pending',
            ]);

            $thirdPlaceMatch = TournamentMatch::create([
                'tournament_id' => $tournament->id,
                'round' => $totalRounds,
                'match_number' => 2,
                'match_type' => 'third_place',
                'status' => 'pending',
            ]);

            $createdMatches[$totalRounds][1] = $finalMatch;

            // Create earlier rounds from semifinal down to Round 1.
            for ($round = $totalRounds - 1; $round >= 1; $round--) {
                $matchesInRound = (int) pow(2, $totalRounds - $round);

                for ($matchNumber = 1; $matchNumber <= $matchesInRound; $matchNumber++) {
                    $parentMatchNumber = (int) ceil($matchNumber / 2);
                    $nextMatch = $createdMatches[$round + 1][$parentMatchNumber];
                    $nextMatchSlot = ($matchNumber % 2 === 1) ? 1 : 2;
                    $loserNextMatchId = ($round === $totalRounds - 1) ? $thirdPlaceMatch->id : null;

                    $createdMatches[$round][$matchNumber] = TournamentMatch::create([
                        'tournament_id' => $tournament->id,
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

            // Spread bye slots evenly across top and bottom bracket halves (odd match numbers first, then even).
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
        });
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
}
