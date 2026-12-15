<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Game;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use App\Services\BracketService;
use App\Services\MidtransPaymentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $mlbb = Game::where('name', 'Mobile Legends: Bang Bang')->firstOrFail();
        $bracketService = app(BracketService::class);
        $paymentService = app(MidtransPaymentService::class);

        // 1. Tambahan Artikel Pengumuman MLBB, 6 Role MLBB, & 3 Sponsor Event agar bisa di-edit Admin
        $roleGuides = \App\Support\MlbbRoleGuide::all();
        foreach ($roleGuides as $rg) {
            $dutiesText = collect($rg['duties'])->map(fn ($d) => '- ' . $d)->implode("\n");
            $heroesText = implode(', ', $rg['hero_examples']);
            Article::updateOrCreate(
                ['slug' => $rg['slug']],
                [
                    'author_id' => $admin->id,
                    'title' => $rg['label'],
                    'category' => 'role',
                    'badge_label' => $rg['short_badge'],
                    'cta_text' => $rg['subtitle'],
                    'external_url' => null,
                    'meta_key' => $rg['key'],
                    'content' => "{$rg['title']}\n\n{$rg['summary']}\n\nTugas Utama:\n{$dutiesText}\n\nRekomendasi Hero ({$rg['hero_types']}):\n{$heroesText}",
                    'is_published' => true,
                    'published_at' => now()->subDays(6),
                ]
            );
        }

        $sponsorSeeds = [
            [
                'slug' => 'sponsor-turnamen-dana-x-warkopoli',
                'title' => 'TURNAMEN DANA X WARKOPOLI',
                'badge_label' => 'DANA x Warkopoli',
                'cta_text' => 'Daftar & Bayar Praktis Pakai DANA',
                'external_url' => 'https://www.dana.id',
                'meta_key' => 'dana',
                'content' => 'Official Payment & Event Partner: Daftar turnamen dan selesaikan transaksi dengan mudah serta cepat bersama DANA x Warkopoli.',
            ],
            [
                'slug' => 'sponsor-top-up-diamond-mlbb-kilat',
                'title' => 'TOP UP DIAMOND MLBB KILAT',
                'badge_label' => 'Official Top-Up Partner',
                'cta_text' => 'Diskon & Cashback Spesial Peserta',
                'external_url' => 'https://www.codashop.com/id-id/mobile-legends',
                'meta_key' => 'codashop',
                'content' => 'Official Top-Up Partner: Dapatkan promo diskon top-up Diamond Mobile Legends serta cashback eksklusif bagi seluruh peserta turnamen.',
            ],
            [
                'slug' => 'sponsor-mabar-anti-lag-gear-pro',
                'title' => 'MABAR ANTI LAG & GEAR PRO',
                'badge_label' => 'Official Gaming Partner',
                'cta_text' => 'Cek Promo Paket Gaming & Aksesoris',
                'external_url' => 'https://duniagames.co.id',
                'meta_key' => 'duniagames',
                'content' => 'Official Gaming Partner: Dukungan jaringan mabar anti-lag dan promo perlengkapan gaming untuk mendukung performa tim di arena.',
            ],
        ];

        foreach ($sponsorSeeds as $sp) {
            Article::updateOrCreate(
                ['slug' => $sp['slug']],
                [
                    'author_id' => $admin->id,
                    'title' => $sp['title'],
                    'category' => 'sponsor',
                    'badge_label' => $sp['badge_label'],
                    'cta_text' => $sp['cta_text'],
                    'external_url' => $sp['external_url'],
                    'meta_key' => $sp['meta_key'],
                    'content' => $sp['content'],
                    'is_published' => true,
                    'published_at' => now()->subDays(7),
                ]
            );
        }

        $articlesData = [
            [
                'slug' => 'panduan-format-10-wave-bo1-dan-playoff-bo7-mlbb',
                'title' => 'Panduan Format 10 Wave (BO1), Jeda 1 Hari, dan Playoff BO3–BO7',
                'content' => "Setiap event resmi Mobile Legends: Bang Bang terbagi ke dalam 10 Wave (maksimal 10 tim per Wave) menggunakan format Best of 1 (BO1). Juara masing-masing Wave otomatis meraih 1 Tiket Playoff.\n\nSetelah babak Wave selesai, peserta mendapat jeda istirahat 1 hari penuh sebelum bertanding di babak Playoff (BO3), Semifinal & Perebutan Juara 3 (BO5), hingga Grand Final (BO7).",
                'days_ago' => 5,
            ],
            [
                'slug' => 'cara-pembayaran-event-berbayar-sandbox',
                'title' => 'Panduan Pembayaran Biaya Pendaftaran via Midtrans Sandbox',
                'content' => "Untuk event kategori berbayar, Kapten Tim yang telah mendaftarkan tim ke Wave akan otomatis menerima invoice Midtrans Sandbox.\n\nKlik tombol Buat Sesi Pembayaran Midtrans untuk membuka Midtrans Snap (QRIS, Virtual Account, GoPay, DANA, atau Kartu), selesaikan pembayaran, lalu cek status hingga terkonfirmasi lunas oleh panitia.",
                'days_ago' => 3,
            ],
            [
                'slug' => 'regulasi-roster-5v5-dan-sanksi-blacklist',
                'title' => 'Regulasi Roster Wajib 5 Pemain, Transfer Kapten, & Sanksi Blacklist',
                'content' => "Setiap tim MLBB wajib memiliki tepat 5 anggota aktif (accepted) sebelum mendaftar. Kapten memiliki otoritas mengelola nama tim, logo tim, anggota, serta menyerahkan wewenang kapten kepada anggota aktif.\n\nPelanggaran seperti joki akun atau kecurangan selama event ongoing berakibat diskualifikasi (Walkover otomatis) serta pemblokiran akun/tim (Blacklist).",
                'days_ago' => 2,
            ],
            [
                'slug' => 'rekap-juara-arena-mlbb-championship-s0',
                'title' => 'Rekap Juara & Title Resmi Arena MLBB Championship Season 0',
                'content' => "Arena MLBB Championship Season 0 telah rampung melalui persaingan ketat 10 Wave dan Grand Final BO7. Seluruh peraih Juara 1, Juara 2, dan Juara 3 resmi memperoleh Title Event yang tersimpan pada Dashboard Profil masing-masing pemain.",
                'days_ago' => 1,
            ],
        ];

        foreach ($articlesData as $art) {
            Article::updateOrCreate(
                ['slug' => $art['slug']],
                [
                    'author_id' => $admin->id,
                    'title' => $art['title'],
                    'content' => $art['content'],
                    'is_published' => true,
                    'published_at' => now()->subDays($art['days_ago']),
                ]
            );
        }

        // 2. Akun Tambahan: Tim 7..16 (10 tim lengkap 5 pemain), 1 Tim Pending Invite (4 pemain), Free Agents, & 1 Blacklisted User
        $extraTeams = [
            7 => 'EVOS Holy',
            8 => 'ONIC Esports Campus',
            9 => 'Aura Fire Youth',
            10 => 'Rebellion Zion Jr',
            11 => 'Dewa United Academy',
            12 => 'Team Liquid ID Youth',
            13 => 'Kagendra MLBB',
            14 => 'Pendekar Esports',
            15 => 'BTR Beta',
            16 => 'Nusantara Legends',
        ];

        $allTeams = Team::orderBy('id')->get()->keyBy('id');

        foreach ($extraTeams as $num => $teamName) {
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

            $allTeams->put($team->id, $team);
        }

        // Akun Free Agent (belum punya tim) + undangan masuk dari tim baru (4/5 pemain)
        $freeAgent1 = User::updateOrCreate(
            ['email' => 'freeagent1@esports.test'],
            [
                'name' => 'Raka Pratama (Free Agent)',
                'nickname' => 'raka_roam',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_blacklisted' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'freeagent2@esports.test'],
            [
                'name' => 'Bima Sakti (Free Agent)',
                'nickname' => 'bima_gold',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_blacklisted' => false,
            ]
        );

        $inviteCap = User::updateOrCreate(
            ['email' => 'kapten17@esports.test'],
            [
                'name' => 'Kapten Garuda Rising',
                'nickname' => 'kapten_17',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_blacklisted' => false,
            ]
        );

        $inviteTeam = Team::updateOrCreate(
            ['name' => 'Garuda Rising MLBB'],
            [
                'game_id' => $mlbb->id,
                'captain_id' => $inviteCap->id,
                'is_blacklisted' => false,
            ]
        );
        TeamMember::updateOrCreate(
            ['team_id' => $inviteTeam->id, 'user_id' => $inviteCap->id],
            ['status' => 'accepted']
        );
        for ($m = 2; $m <= 4; $m++) {
            $mem = User::updateOrCreate(
                ['email' => "player17_{$m}@esports.test"],
                [
                    'name' => "Player 17-{$m}",
                    'nickname' => "player_17_{$m}",
                    'password' => Hash::make('password'),
                    'role' => 'user',
                    'is_blacklisted' => false,
                ]
            );
            TeamMember::updateOrCreate(
                ['team_id' => $inviteTeam->id, 'user_id' => $mem->id],
                ['status' => 'accepted']
            );
        }
        TeamMember::updateOrCreate(
            ['team_id' => $inviteTeam->id, 'user_id' => $freeAgent1->id],
            ['status' => 'pending']
        );

        // Akun Blacklist sebagai data uji keamanan Admin
        User::updateOrCreate(
            ['email' => 'blacklist@esports.test'],
            [
                'name' => 'Akun Pelanggar Aturan',
                'nickname' => 'banned_player',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_blacklisted' => true,
                'blacklist_reason' => 'Terbukti menggunakan jasa joki & software ilegal.',
            ]
        );

        // 3. Event Selesai Penuh (10 Wave BO1 + Jeda 1 Hari + Playoff BO3/BO5/BO7 + Title Juara 1-3 + Payment Paid)
        $completedTour = Tournament::updateOrCreate(
            ['name' => 'Arena MLBB Championship Season 0'],
            [
                'game_id' => $mlbb->id,
                'description' => 'Event perdana Mobile Legends: Bang Bang dengan 10 Wave kualifikasi (BO1), jeda 1 hari, dan babak Playoff hingga Grand Final BO7.',
                'registration_deadline' => now()->subDays(16)->toDateString(),
                'start_date' => now()->subDays(14)->toDateString(),
                'playoff_date' => now()->subDays(12)->toDateString(),
                'min_teams' => 4,
                'max_teams' => 100,
                'prize_info' => 'Juara 1: Rp 8.000.000 | Juara 2: Rp 4.500.000 | Juara 3: Rp 2.500.000',
                'event_type' => 'paid',
                'registration_fee' => 75000,
                'status' => 'closed',
                'is_bracket_published' => true,
            ]
        );

        $recordMatchResult = function (TournamentMatch $match, int $winnerId, int $s1, int $s2, $scheduledAt) use ($bracketService): void {
            $match->update([
                'scheduled_at' => $scheduledAt,
                'score1' => $s1,
                'score2' => $s2,
                'winner_id' => $winnerId,
                'status' => 'completed',
            ]);
            $bracketService->advanceWinner($match->fresh(), $winnerId);
        };

        if (!$completedTour->matches()->exists()) {
            // Gunakan 15 tim lengkap 5 pemain (kecualikan Geek Fam ID agar tetap murni pending untuk uji approval Admin)
            $tourTeams = Team::whereNotIn('name', ['Geek Fam ID', 'Garuda Rising MLBB'])->orderBy('id')->take(15)->get()->values();
            $methods = ['qris', 'bca_va', 'bri_va', 'echannel', 'gopay', 'dana'];

            foreach ($tourTeams as $idx => $tm) {
                // Sebar ke Wave 1..10 (Wave 1..5 masing-masing 2 tim, Wave 6..10 masing-masing 1 tim)
                $waveNum = ($idx < 10) ? ((int) floor($idx / 2) + 1) : ($idx - 4);

                $reg = Registration::updateOrCreate(
                    ['tournament_id' => $completedTour->id, 'team_id' => $tm->id],
                    [
                        'wave_number' => $waveNum,
                        'status' => 'approved',
                        'admin_note' => 'Pembayaran lunas & roster 5 pemain terverifikasi.',
                    ]
                );

                $pay = $paymentService->createInvoiceForRegistration($reg, (int) $tm->captain_id);
                $paymentService->applyGatewayNotification($pay, [
                    'transaction_status' => 'settlement',
                    'status_code' => '200',
                    'payment_type' => $methods[$idx % count($methods)],
                    'transaction_id' => 'midtrans-seed-' . Str::lower(Str::random(10)),
                    'settlement_time' => now()->subDays(15)->format('Y-m-d H:i:s'),
                ], 'Seeded Midtrans Historical');
            }

            $bracketService->generateWaveBrackets($completedTour);

            $waveDate = now()->subDays(14)->setTime(19, 0);
            foreach ($completedTour->matches()->where('stage', 'wave')->orderBy('wave_number')->orderBy('round')->orderBy('match_number')->get() as $wm) {
                $wm->refresh();
                if ($wm->status === 'bye') {
                    continue;
                }
                if ($wm->team1_id && $wm->team2_id) {
                    $recordMatchResult($wm, (int) $wm->team1_id, 1, 0, $waveDate);
                }
            }

            $bracketService->generatePlayoffBracket($completedTour);

            // Jadwalkan & selesaikan Playoff (H+2 dari Wave -> mematuhi jeda 1 hari)
            $playoffDate = now()->subDays(12)->setTime(18, 0);
            $maxRound = (int) $completedTour->matches()->where('stage', '!=', 'wave')->max('round');

            for ($r = 1; $r <= $maxRound; $r++) {
                $roundMatches = $completedTour->matches()
                    ->where('stage', 'playoff')
                    ->where('round', $r)
                    ->whereIn('status', ['pending', 'scheduled'])
                    ->orderBy('match_number')
                    ->get();

                foreach ($roundMatches as $mIdx => $pm) {
                    $pm->refresh();
                    if (!$pm->team1_id || !$pm->team2_id) {
                        continue;
                    }

                    $bo = (int) ($pm->best_of ?? 3);
                    $winScore = (int) ceil($bo / 2);
                    $loseScore = max(0, $winScore - 2);
                    if ($pm->match_type === 'final') {
                        $loseScore = 2; // Skor menarik 4 - 2 di Grand Final BO7
                    } elseif ($bo === 5) {
                        $loseScore = 1; // Skor 3 - 1 di Semifinal / Juara 3 BO5
                    }

                    $winnerId = ($mIdx % 2 === 0 || $pm->match_type === 'final') ? (int) $pm->team1_id : (int) $pm->team2_id;
                    $s1 = $winnerId === (int) $pm->team1_id ? $winScore : $loseScore;
                    $s2 = $winnerId === (int) $pm->team2_id ? $winScore : $loseScore;

                    $recordMatchResult($pm, $winnerId, $s1, $s2, $playoffDate->copy()->addHours($r + $mIdx));
                }
            }

            $completedTour->update([
                'status' => 'completed',
                'is_bracket_published' => true,
            ]);
        }

        // 4. Event Sedang Berlangsung (Ongoing, Free) dengan Jadwal Mendatang & Bracket Live
        $ongoingTour = Tournament::updateOrCreate(
            ['name' => 'MLBB University Cup 2026'],
            [
                'game_id' => $mlbb->id,
                'description' => 'Turnamen antar tim kampus Mobile Legends: Bang Bang yang sedang berjalan pada fase Wave dan Playoff.',
                'registration_deadline' => now()->subDays(3)->toDateString(),
                'start_date' => now()->toDateString(),
                'playoff_date' => now()->addDays(2)->toDateString(),
                'min_teams' => 4,
                'max_teams' => 100,
                'prize_info' => 'Total Prize Pool Rp 10.000.000 + E-Sertifikat',
                'event_type' => 'free',
                'registration_fee' => 0,
                'status' => 'closed',
                'is_bracket_published' => true,
            ]
        );

        if (!$ongoingTour->matches()->exists()) {
            // Gunakan Team 11..16 agar Team 1..10 (kapten1..10) tetap tidak terkunci untuk diuji CRUD timnya
            $ongoingTeams = Team::whereIn('name', [
                'Dewa United Academy',
                'Team Liquid ID Youth',
                'Kagendra MLBB',
                'Pendekar Esports',
                'BTR Beta',
                'Nusantara Legends',
            ])->orderBy('id')->get()->values();

            foreach ($ongoingTeams as $idx => $tm) {
                $waveNum = ($idx < 4) ? ((int) floor($idx / 2) + 1) : ($idx - 1);
                Registration::updateOrCreate(
                    ['tournament_id' => $ongoingTour->id, 'team_id' => $tm->id],
                    [
                        'wave_number' => $waveNum,
                        'status' => 'approved',
                        'admin_note' => 'Terverifikasi pada fase ongoing.',
                    ]
                );
            }

            $bracketService->generateWaveBrackets($ongoingTour);

            $upcomingTime = now()->addDays(1)->setTime(19, 30);
            foreach ($ongoingTour->matches()->where('stage', 'wave')->whereIn('status', ['pending', 'scheduled'])->get() as $idx => $wm) {
                $wm->update([
                    'scheduled_at' => $upcomingTime->copy()->addMinutes($idx * 45),
                    'status' => 'scheduled',
                ]);
            }

            $ongoingTour->update([
                'status' => 'ongoing',
                'is_bracket_published' => true,
            ]);
        }

        // 5. Sampel Transaksi Midtrans Beragam Status pada Event Berbayar Terbuka (Nusantara MLBB Pro Series 2026)
        $paidOpenTour = Tournament::where('name', 'Nusantara MLBB Pro Series 2026')->first();
        if ($paidOpenTour) {
            $samplePaidStatuses = [
                ['team_name' => 'EVOS Holy', 'wave' => 1, 'method' => null, 'tx_status' => null],
                ['team_name' => 'ONIC Esports Campus', 'wave' => 1, 'method' => 'bca_va', 'tx_status' => 'pending'],
                ['team_name' => 'Aura Fire Youth', 'wave' => 2, 'method' => 'qris', 'tx_status' => 'settlement'],
                ['team_name' => 'Rebellion Zion Jr', 'wave' => 2, 'method' => 'echannel', 'tx_status' => 'deny'],
            ];

            foreach ($samplePaidStatuses as $row) {
                $tm = Team::where('name', $row['team_name'])->first();
                if (!$tm) {
                    continue;
                }

                $reg = Registration::firstOrCreate(
                    ['tournament_id' => $paidOpenTour->id, 'team_id' => $tm->id],
                    [
                        'wave_number' => $row['wave'],
                        'status' => 'pending',
                    ]
                );

                if (!$reg->payment) {
                    $pay = $paymentService->createInvoiceForRegistration($reg, (int) $tm->captain_id);
                    if ($row['tx_status']) {
                        $paymentService->applyGatewayNotification($pay, [
                            'transaction_status' => $row['tx_status'],
                            'status_code' => $row['tx_status'] === 'settlement' ? '200' : ($row['tx_status'] === 'pending' ? '201' : '202'),
                            'payment_type' => $row['method'],
                            'transaction_id' => 'midtrans-sample-' . Str::lower(Str::random(8)),
                        ], 'Seeded Midtrans Sample');
                    }
                }
            }
        }
    }
}
