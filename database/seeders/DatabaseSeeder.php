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
use Illuminate\Support\Str;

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

        // 2. Data Master Game (sesuai Panduan Prompting)
        $mlbb = Game::updateOrCreate(
            ['name' => 'Mobile Legends'],
            [
                'description' => 'Turnamen MOBA 5v5 Mobile Legends: Bang Bang.',
                'team_size' => 5,
            ]
        );

        $valorant = Game::updateOrCreate(
            ['name' => 'Valorant'],
            [
                'description' => 'Turnamen FPS taktis 5v5 Valorant.',
                'team_size' => 5,
            ]
        );

        // 3. Artikel Awal
        Article::updateOrCreate(
            ['slug' => 'pembukaan-turnamen-esports-kampus-2026'],
            [
                'author_id' => $admin->id,
                'title' => 'Pembukaan Turnamen E-Sports Kampus 2026',
                'content' => 'Pendaftaran Turnamen E-Sports Kampus 2026 resmi dibuka! Pastikan seluruh kapten tim telah melengkapi daftar anggota sesuai ketentuan masing-masing game sebelum batas waktu pendaftaran berakhir.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );

        // 4. Data Sampel Peserta, Tim, Turnamen & Pendaftaran untuk Pengujian Admin
        $tournament = Tournament::updateOrCreate(
            ['name' => 'Campus Cup Mobile Legends Season 1'],
            [
                'game_id' => $mlbb->id,
                'description' => 'Turnamen antar tim Mobile Legends sistem Single Elimination.',
                'start_date' => now()->addDays(7)->toDateString(),
                'registration_deadline' => now()->addDays(5)->toDateString(),
                'min_teams' => 4,
                'max_teams' => 8,
                'prize_info' => 'Juara 1: Rp 3.000.000 | Juara 2: Rp 2.000.000 | Juara 3: Rp 1.000.000',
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

            // 5 tim approved (untuk langsung uji bye bracket) + 1 tim pending (untuk uji approval/reject admin)
            Registration::updateOrCreate(
                ['tournament_id' => $tournament->id, 'team_id' => $team->id],
                [
                    'status' => $num <= 5 ? 'approved' : 'pending',
                    'admin_note' => $num <= 5 ? 'Roster terverifikasi lengkap.' : null,
                ]
            );
        }

        // 1 Turnamen Valorant berstatus Open
        Tournament::updateOrCreate(
            ['name' => 'Valorant Campus Masters 2026'],
            [
                'game_id' => $valorant->id,
                'description' => 'Kompetisi Valorant 5v5 terbuka untuk seluruh tim terdaftar.',
                'start_date' => now()->addDays(14)->toDateString(),
                'registration_deadline' => now()->addDays(10)->toDateString(),
                'min_teams' => 4,
                'max_teams' => 16,
                'prize_info' => 'Total Prize Pool Rp 5.000.000',
                'status' => 'open',
                'is_bracket_published' => false,
            ]
        );
    }
}
