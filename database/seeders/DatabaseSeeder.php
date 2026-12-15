<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Game;
use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Utama
        $admin = User::updateOrCreate(
            ['email' => 'admin@esports.test'],
            [
                'name' => 'Admin Panitia',
                'nickname' => 'admin_panitia',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_blacklisted' => false,
            ]
        );

        // 2. Satu Game Resmi: Mobile Legends: Bang Bang
        $mlbb = Game::updateOrCreate(
            ['name' => 'Mobile Legends: Bang Bang'],
            [
                'description' => 'Turnamen MOBA 5v5 Mobile Legends: Bang Bang.',
                'team_size' => 5,
            ]
        );

        // 3. Artikel Awal
        Article::updateOrCreate(
            ['slug' => 'pembukaan-turnamen-mlbb-kampus-2026'],
            [
                'author_id' => $admin->id,
                'title' => 'Pembukaan Turnamen Mobile Legends: Bang Bang 2026',
                'content' => 'Pendaftaran Turnamen Mobile Legends: Bang Bang resmi dibuka! Pastikan seluruh kapten tim telah melengkapi daftar 5 anggota tim sebelum batas waktu pendaftaran berakhir.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );

        // 4. Data Sampel Peserta, Tim, Turnamen & Pendaftaran untuk Pengujian Admin
        $tournament = Tournament::updateOrCreate(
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

        $teamNames = [
            'RRQ Academy',
            'ONIC Prodigy',
            'EVOS Legends ID',
            'Alter Ego X',
            'Bigetron Alpha',
            'Geek Fam ID',
        ];

        foreach ($teamNames as $idx => $teamName) {
            $num = $idx + 1;
            $captain = User::updateOrCreate(
                ['email' => "kapten{$num}@esports.test"],
                [
                    'name' => "Kapten Tim {$num}",
                    'nickname' => "kapten_{$num}",
                    'password' => Hash::make('password'),
                    'role' => 'user',
                    'is_blacklisted' => false,
                ]
            );

            $team = Team::updateOrCreate(
                ['name' => $teamName],
                [
                    'game_id' => $mlbb->id,
                    'captain_id' => $captain->id,
                    'is_blacklisted' => false,
                ]
            );

            TeamMember::updateOrCreate(
                ['team_id' => $team->id, 'user_id' => $captain->id],
                ['status' => 'accepted']
            );

            for ($m = 2; $m <= 5; $m++) {
                $member = User::updateOrCreate(
                    ['email' => "player{$num}_{$m}@esports.test"],
                    [
                        'name' => "Player {$num}-{$m}",
                        'nickname' => "player_{$num}_{$m}",
                        'password' => Hash::make('password'),
                        'role' => 'user',
                        'is_blacklisted' => false,
                    ]
                );

                TeamMember::updateOrCreate(
                    ['team_id' => $team->id, 'user_id' => $member->id],
                    ['status' => 'accepted']
                );
            }

            // 5 tim approved (untuk langsung uji bye bracket) + 1 tim pending (untuk uji approval/reject/batal admin)
            Registration::updateOrCreate(
                ['tournament_id' => $tournament->id, 'team_id' => $team->id],
                [
                    'status' => $num <= 5 ? 'approved' : 'pending',
                    'admin_note' => $num <= 5 ? 'Roster terverifikasi lengkap.' : null,
                ]
            );
        }

        // 1 Turnamen Mobile Legends: Bang Bang berstatus Open (Gratis)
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

        // 1 Turnamen Mobile Legends: Bang Bang berstatus Open (Berbayar via Payment Gateway Sandbox)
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

        // 5. Data Dummy Lengkap (10 Wave, Playoff Completed, Ongoing, Pembayaran Sandbox, Artikel & Free Agent)
        $this->call(DummyDataSeeder::class);
    }
}
