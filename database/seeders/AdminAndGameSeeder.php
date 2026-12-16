<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminAndGameSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@esports.test'],
            [
                'name' => 'Admin Panitia',
                'nickname' => 'admin_panitia',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_blacklisted' => false,
            ]
        );

        Game::updateOrCreate(
            ['name' => 'Mobile Legends: Bang Bang'],
            [
                'description' => 'Turnamen MOBA 5v5 Mobile Legends: Bang Bang.',
                'team_size' => 5,
            ]
        );
    }
}
