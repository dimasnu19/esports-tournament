<?php

namespace App\Http\Controllers\Landing\Concerns;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

trait InteractsWithEsportsSchema
{
    /**
     * Resolve the Eloquent model class used for the `matches` table, if available.
     */
    protected function resolveMatchModel(): ?string
    {
        $candidates = [
            \App\Models\MatchModel::class,
            \App\Models\TournamentMatch::class,
            \App\Models\GameMatch::class,
        ];

        foreach ($candidates as $modelClass) {
            if (class_exists($modelClass)) {
                $table = (new $modelClass())->getTable();
                if (Schema::hasTable($table)) {
                    return $modelClass;
                }
            }
        }

        return null;
    }

    /**
     * Check whether a given Eloquent model exists and its backing table is present.
     */
    protected function hasModelTable(string $modelClass, ?string $expectedTable = null): bool
    {
        if (!class_exists($modelClass)) {
            return false;
        }

        $table = $expectedTable ?? (new $modelClass())->getTable();

        return Schema::hasTable($table);
    }

    /**
     * Menentukan fase pertandingan dan skema Best-Of (BO1, BO3, BO5, BO7):
     * - Babak Wave (sebelum Playoff): BO1 (1 kemenangan)
     * - Babak Playoff: BO3 (2 kemenangan)
     * - Semifinal (& Perebutan Juara 3): BO5 (3 kemenangan)
     * - Grand Final: BO7 (4 kemenangan)
     *
     * @return array{
     *     phase: string,
     *     stage_label: string,
     *     bo_code: string,
     *     bo_label: string,
     *     win_target: int
     * }
     */
    protected function resolveMatchFormat(object $match, ?int $maxPlayoffRound = null): array
    {
        $isWave = !empty($match->wave_number) || (($match->stage ?? null) === 'wave');
        $matchType = $match->match_type ?? 'regular';
        $round = (int) ($match->round ?? 1);

        if ($isWave) {
            $waveNum = (int) ($match->wave_number ?? 1);
            $phase = 'wave';
            $waveSubLabel = $matchType === 'final'
                ? 'Final Tiket Playoff'
                : ($maxPlayoffRound !== null ? $this->resolveMlbbRoundName($round, $maxPlayoffRound) : "Ronde {$round}");
            $stageLabel = "Wave {$waveNum} • {$waveSubLabel}";
            $boNumber = 1;
        } elseif ($matchType === 'final') {
            $phase = 'final';
            $stageLabel = 'Grand Final';
            $boNumber = 7;
        } elseif ($matchType === 'third_place') {
            $phase = 'third_place';
            $stageLabel = 'Perebutan Juara 3';
            $boNumber = 5;
        } else {
            $isSemifinal = ($maxPlayoffRound !== null && $maxPlayoffRound >= 2 && $round === $maxPlayoffRound - 1)
                || ($maxPlayoffRound === null && !empty($match->loser_next_match_id));

            if ($isSemifinal) {
                $phase = 'semifinal';
                $stageLabel = 'Semifinal';
                $boNumber = 5;
            } else {
                $phase = 'playoff';
                $stageLabel = $maxPlayoffRound !== null
                    ? $this->resolveMlbbRoundName($round, $maxPlayoffRound)
                    : "Playoff Ronde {$round}";
                $boNumber = 3;
            }
        }

        if (!empty($match->best_of) && in_array((int) $match->best_of, [1, 3, 5, 7], true)) {
            $boNumber = (int) $match->best_of;
        }

        $winTarget = (int) ceil($boNumber / 2);

        return [
            'phase' => $phase,
            'stage_label' => $stageLabel,
            'bo_code' => "BO{$boNumber}",
            'bo_label' => "Best of {$boNumber} (BO{$boNumber})",
            'win_target' => $winTarget,
        ];
    }

    /**
     * Penamaan ronde turnamen ala Mobile Legends (Play-In, Quarterfinal, Semifinal, Grand Final).
     */
    protected function resolveMlbbRoundName(int $round, int $totalRounds): string
    {
        if ($round >= $totalRounds) {
            return 'Grand Final';
        }

        $diff = $totalRounds - $round;

        return match ($diff) {
            1 => 'Semifinal',
            2 => 'Quarterfinal (8 Besar)',
            3 => 'Play-In (16 Besar)',
            default => "Eliminasi R{$round}",
        };
    }

    /**
     * Menyusun struktur 10 Wave (masing-masing maksimal 10 Tim, skema BO1) untuk sebuah Event MLBB.
     *
     * @return Collection<int, object>
     */
    protected function buildEventWaves(Collection $approvedRegistrations, ?Collection $allMatches = null): Collection
    {
        $hasWaveColumn = $approvedRegistrations->contains(fn ($reg) => !empty($reg->wave_number));
        $chunks = $hasWaveColumn ? collect() : $approvedRegistrations->values()->chunk(10);
        $waveMatches = ($allMatches ?? collect())->filter(
            fn ($m) => !empty($m->wave_number) || (($m->stage ?? null) === 'wave')
        );

        $waves = collect();

        for ($w = 1; $w <= 10; $w++) {
            if ($hasWaveColumn) {
                $teamsInWave = $approvedRegistrations
                    ->filter(fn ($reg) => (int) ($reg->wave_number ?? 0) === $w)
                    ->values();
            } else {
                $teamsInWave = ($chunks->get($w - 1) ?? collect())->values();
            }

            $thisWaveMatches = $waveMatches
                ->filter(fn ($m) => (int) ($m->wave_number ?? 0) === $w)
                ->sortByDesc('round');

            $waveWinner = null;
            $topWaveMatch = $thisWaveMatches->first();
            if ($topWaveMatch && !empty($topWaveMatch->winner)) {
                $waveWinner = $topWaveMatch->winner;
            }

            $waves->push((object) [
                'wave_number' => $w,
                'label' => "Wave {$w}",
                'max_teams' => 10,
                'bo_code' => 'BO1',
                'win_target' => 1,
                'registrations' => $teamsInWave,
                'filled_count' => $teamsInWave->count(),
                'winner_team' => $waveWinner,
            ]);
        }

        return $waves;
    }
}
