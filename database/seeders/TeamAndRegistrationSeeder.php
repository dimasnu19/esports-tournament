<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TeamAndRegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $mlbb = Game::where('name', 'Mobile Legends: Bang Bang')->firstOrFail();
        $tournament = Tournament::where('name', 'Campus Cup Mobile Legends: Bang Bang Season 1')->firstOrFail();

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

            // 5 tim approved (uji bye bracket) + 1 tim pending (uji approval/reject/batal admin)
            Registration::updateOrCreate(
                ['tournament_id' => $tournament->id, 'team_id' => $team->id],
                [
                    'status' => $num <= 5 ? 'approved' : 'pending',
                    'admin_note' => $num <= 5 ? 'Roster terverifikasi lengkap.' : null,
                ]
            );
        }
    }
}
