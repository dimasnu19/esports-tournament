<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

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
    }
}
