<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminAndGameSeeder::class,
            ArticleSeeder::class,
            TournamentSeeder::class,
            TeamAndRegistrationSeeder::class,
            DummyDataSeeder::class,
        ]);
    }
}
