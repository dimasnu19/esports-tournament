<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Tournament;
use Illuminate\Database\Seeder;

class TournamentSeeder extends Seeder
{
    public function run(): void
    {
        $mlbb = Game::where('name', 'Mobile Legends: Bang Bang')->firstOrFail();

        Tournament::updateOrCreate(
            ['name' => 'Campus Cup Mobile Legends: Bang Bang Season 1'],
            [
                'game_id' => $mlbb->id,
                'description' => 'Turnamen antar tim Mobile Legends: Bang Bang sistem Single Elimination.',
                'start_date' => now()->addDays(7)->toDateString(),
                'registration_deadline' => now()->addDays(5)->toDateString(),
                'min_teams' => 4,
                'max_teams' => 8,
                'prize_info' => 'Juara 1: Rp 3.000.000 | Juara 2: Rp 2.000.000 | Juara 3: Rp 1.000.000',
                'event_type' => 'free',
                'registration_fee' => 0,
                'status' => 'closed',
                'is_bracket_published' => false,
            ]
        );

        Tournament::updateOrCreate(
            ['name' => 'MLBB Campus Masters 2026'],
            [
                'game_id' => $mlbb->id,
                'description' => 'Kompetisi Mobile Legends: Bang Bang 5v5 terbuka (Event Gratis) untuk seluruh tim terdaftar.',
                'start_date' => now()->addDays(14)->toDateString(),
                'registration_deadline' => now()->addDays(10)->toDateString(),
                'min_teams' => 4,
                'max_teams' => 100,
                'prize_info' => 'Total Prize Pool Rp 5.000.000',
                'event_type' => 'free',
                'registration_fee' => 0,
                'status' => 'open',
                'is_bracket_published' => false,
            ]
        );

        Tournament::updateOrCreate(
            ['name' => 'Nusantara MLBB Pro Series 2026'],
            [
                'game_id' => $mlbb->id,
                'description' => 'Event resmi berbayar Mobile Legends: Bang Bang (10 Wave BO1 -> Playoff BO3/BO5/BO7). Pembayaran biaya registrasi tim menggunakan Simulator Sandbox.',
                'start_date' => now()->addDays(21)->toDateString(),
                'playoff_date' => now()->addDays(23)->toDateString(),
                'registration_deadline' => now()->addDays(18)->toDateString(),
                'min_teams' => 4,
                'max_teams' => 100,
                'prize_info' => 'Total Prize Pool Rp 25.000.000 + Trophy',
                'event_type' => 'paid',
                'registration_fee' => 50000,
                'status' => 'open',
                'is_bracket_published' => false,
            ]
        );
    }
}
