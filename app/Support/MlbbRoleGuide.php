<?php

namespace App\Support;

class MlbbRoleGuide
{
    /**
     * Daftar 6 role / posisi Mobile Legends: Bang Bang untuk menu beranda dan artikel panduan.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            [
                'key' => 'roamer',
                'slug' => 'role-roamer',
                'label' => 'Roamer',
                'short_badge' => 'Roam • Support / Tank',
                'title' => 'Panduan Role Roamer MLBB: Visi Map, Inisiasi, & Kriteria Recruitment Tim',
                'subtitle' => 'Pengatur tempo rotasi, pembuka map (open map), dan pelindung core di setiap teamfight.',
                'author' => 'Divisi Analisis MLBB',
                'published_date' => '14 Desember 2026',
                'delay' => '0.5s',
                'summary' => 'Roamer berperan mengawal lane sejak menit awal, membuka informasi posisi lawan, menginisiasi teamfight, serta menjaga Gold Laner dan Jungler saat kontes Turtle maupun Lord.',
                'duties' => [
                    'Membuka vision (open map) di area semak sungai, buff lawan, dan jalur rotasi sebelum objektif muncul.',
                    'Melakukan zoning dan check-bush agar Mid Laner, Jungler, dan Gold Laner aman saat farming atau push.',
                    'Menginisiasi teamfight (pick-off / set up) atau melakukan peel/cover ketika core tim diserang assassin lawan.',
                    'Mengatur tempo rotasi early game bersama Mid Laner dan Jungler serta menentukan timing recall sebelum Turtle.',
                ],
                'hero_types' => 'Tank Setter, Tank Cover, Support Healer/Utility',
                'hero_examples' => ['Tigreal', 'Khufra', 'Mathilda', 'Minotaur', 'Angela', 'Chou (Roam)'],
                'stats_focus' => [
                    ['label' => 'Kill Participation', 'target' => '>= 65%', 'desc' => 'Konsistensi hadir pada gank dan teamfight penting.'],
                    ['label' => 'Assist per Match', 'target' => '>= 10', 'desc' => 'Kontribusi setup eliminasi untuk Jungler dan Gold Laner.'],
                    ['label' => 'Damage Taken / Min', 'target' => 'Tinggi & Efektif', 'desc' => 'Mampu menahan damage lawan tanpa mati sia-sia (feeding).'],
                    ['label' => 'Vision & Zoning', 'target' => 'Aktif Sebelum Turtle', 'desc' => 'Selalu mengamankan posisi sungai 15 detik sebelum objektif spawn.'],
                ],
                'recruitment_criteria' => [
                    'Aktif melakukan shotcall posisi musuh, cooldown spell lawan (Flicker/Purify), dan timing lord/turtle.',
                    'Menguasai minimal 3 hero Tank inisiator dan 2 hero Support/Utility untuk fleksibilitas draft.',
                    'Disiplin memakai item Roam (Conceal, Encourage, Dire Hit, atau Favor) sesuai komposisi tim.',
                ],
            ],
            [
                'key' => 'mid-laner',
                'slug' => 'role-mid-laner',
                'label' => 'Mid Laner',
                'short_badge' => 'Mid Lane • Mage / Magic Burst',
                'title' => 'Panduan Role Mid Laner MLBB: Wave Clear Cepat, Rotasi Gank, & Statistik Tim',
                'subtitle' => 'Jangkar jalur tengah yang menghubungkan rotasi sisi atas dan bawah sekaligus sumber magic damage utama.',
                'author' => 'Divisi Analisis MLBB',
                'published_date' => '14 Desember 2026',
                'delay' => '0.6s',
                'summary' => 'Mid Laner mengendalikan jalur tengah agar tim memiliki prioritas rotasi lebih dulu ke EXP Lane, Gold Lane, atau area sungai demi mengamankan objektif.',
                'duties' => [
                    'Membersihkan gelombang minion mid secepat mungkin (fast wave clear) untuk membuka jendela rotasi.',
                    'Membantu Roamer dan Jungler melakukan invasi atau menjaga jungle dari gangguan hero lawan.',
                    'Memberikan burst damage, poke jarak jauh, maupun crowd control area pada saat kontes Turtle dan Lord.',
                    'Menjaga posisi aman di backline saat teamfight berlangsung agar tetap menghasilkan magic damage konsisten.',
                ],
                'hero_types' => 'Burst Mage, High-Ground Defender, Utility/Poke Mage',
                'hero_examples' => ['Valentina', 'Pharsa', 'Luo Yi', 'Novaria', 'Yve', 'Vexana'],
                'stats_focus' => [
                    ['label' => 'Hero Damage Share', 'target' => '25% - 35%', 'desc' => 'Kontribusi magic damage tim terutama di fase mid-game.'],
                    ['label' => 'Kill Participation', 'target' => '>= 60%', 'desc' => 'Kecepatan ikut membantu gank ke side lane bersama Roamer.'],
                    ['label' => 'Turret Mid Defense', 'target' => 'Terjaga hingga Menit 8+', 'desc' => 'Menahan outer turret mid agar akses map tim tidak terbuka.'],
                    ['label' => 'Death Rate', 'target' => '<= 3 per Match', 'desc' => 'Positioning rapi dan tidak mudah terkena pick-off.'],
                ],
                'recruitment_criteria' => [
                    'Paham timing wave minion dan tidak terlambat merespons gank ke Gold/EXP Lane.',
                    'Memiliki hero pool seimbang antara Mage burst (pick-off) dan Mage high-ground (defense/zoning).',
                    'Mampu menjaga jarak aman (kiting) dan mengelola mana serta cooldown skill saat teamfight panjang.',
                ],
            ],
            [
                'key' => 'gold-laner',
                'slug' => 'role-gold-laner',
                'label' => 'Gold Laner',
                'short_badge' => 'Gold Lane • Marksman / Carry',
                'title' => 'Panduan Role Gold Laner MLBB: Farming Efisien, Positioning, & Late-Game Carry',
                'subtitle' => 'Penghasil DPS utama tim di mid hingga late game yang bertugas menghancurkan turret dan objektif besar.',
                'author' => 'Divisi Analisis MLBB',
                'published_date' => '14 Desember 2026',
                'delay' => '0.7s',
                'summary' => 'Gold Laner menempati jalur dengan gerobak emas ekstra untuk mempercepat item core, lalu menjadi penentu kemenangan pada teamfight late game dan penghancuran base turret.',
                'duties' => [
                    'Memaksimalkan last-hit minion dan gold plate turret pada 5 menit awal untuk mempercepat power spike item.',
                    'Menjaga keselamatan diri saat bermain solo di lane ketika Roamer sedang membantu kontes Turtle.',
                    'Menjadi sumber damage berkelanjutan (DPS) utama untuk menumbangkan hero frontliner lawan dan Lord.',
                    'Melakukan positioning di belakang Tank/Support serta memanfaatkan Battle Spell defensif secara tepat.',
                ],
                'hero_types' => 'Marksman Late-Game, Marksman Early-Aggressive, Mage/Fighter Gold (Situasional)',
                'hero_examples' => ['Beatrix', 'Claude', 'Brody', 'Moskov', 'Karrie', 'Harith'],
                'stats_focus' => [
                    ['label' => 'Gold per Minute (GPM)', 'target' => '>= 750 GPM', 'desc' => 'Efisiensi farming minion, plating turret, dan ikut teamfight.'],
                    ['label' => 'Hero Damage Share', 'target' => '30% - 40%', 'desc' => 'Output damage tertinggi saat memasuki fase late game.'],
                    ['label' => 'Turret Damage', 'target' => 'Tertinggi di Tim', 'desc' => 'Disiplin menekan objektif turret setelah memenangkan teamfight.'],
                    ['label' => 'Survival Rate', 'target' => 'Minim Solo Death', 'desc' => 'Membaca minimap dan mundur sebelum terkena gank 3-4 orang.'],
                ],
                'recruitment_criteria' => [
                    'Memiliki mekanik kiting, spacing, dan last-hit yang stabil di bawah tekanan lane 1v1 maupun 1v2.',
                    'Sabar menunggu power spike item (tidak memaksakan duel sebelum syarat item terpenuhi).',
                    'Mengerti manajemen wave (freeze lane vs fast push) untuk menghindari gank lawan.',
                ],
            ],
            [
                'key' => 'exp-laner',
                'slug' => 'role-exp-laner',
                'label' => 'EXP Laner',
                'short_badge' => 'EXP Lane • Fighter / Bruiser',
                'title' => 'Panduan Role EXP Laner MLBB: Dominasi 1v1, Zoning Backline, & Kontes Turtle',
                'subtitle' => 'Pengendali jalur EXP yang cepat mencapai level 4 untuk membuka ruang di setiap perebutan Turtle.',
                'author' => 'Divisi Analisis MLBB',
                'published_date' => '14 Desember 2026',
                'delay' => '0.8s',
                'summary' => 'EXP Laner memprioritaskan perolehan level cepat agar siap bergabung pada kontes Turtle pertama, lalu bertugas memecah formasi atau mengunci carry lawan di teamfight.',
                'duties' => [
                    'Mengamankan level 4 tepat waktu sebelum Turtle pertama muncul di menit ke-2.',
                    'Melakukan cut-lane atau clear wave cepat agar dapat melakukan rotasi ke sungai dan mid lebih awal.',
                    'Menekan atau mengganggu pergerakan Jungler/Gold Laner lawan (zoning backline) saat teamfight besar.',
                    'Menjalankan tugas split-push untuk memaksa lawan memecah formasi di fase mid hingga late game.',
                ],
                'hero_types' => 'Sustain Fighter, Assassin-Fighter Dive, Tanky Frontliner',
                'hero_examples' => ['Yu Zhong', 'Arlott', 'Terizla', 'Benedetta', 'Paquito', 'Lapu-Lapu'],
                'stats_focus' => [
                    ['label' => 'Level 4 Timing', 'target' => '< 02:00 Menit', 'desc' => 'Kesiapan ultimate saat kontes Turtle pertama dimulai.'],
                    ['label' => 'Damage Taken + Dealt', 'target' => 'Seimbang (Bruiser)', 'desc' => 'Kuat menahan barisan depan sambil mengancam carry musuh.'],
                    ['label' => 'Lane Priority', 'target' => 'Rotasi Lebih Cepat', 'desc' => 'Unggul tempo rotasi menuju Turtle atau teamfight mid.'],
                    ['label' => 'Map Pressure', 'target' => 'Split Push & Zoning', 'desc' => 'Membuat lawan kesulitan fokus ke Lord atau Gold Laner tim.'],
                ],
                'recruitment_criteria' => [
                    'Menguasai matchup lane 1v1 (kapan harus trade damage, freeze wave, atau bermain aman).',
                    'Mampu membaca momen flank (masuk dari sisi samping/belakang) untuk mengincar Marksman/Mage lawan.',
                    'Fleksibel memainkan Fighter tebal maupun hero high-mobility sesuai kebutuhan draft tim.',
                ],
            ],
            [
                'key' => 'jungler',
                'slug' => 'role-jungler',
                'label' => 'Jungler',
                'short_badge' => 'Jungle • Assassin / Utility Core',
                'title' => 'Panduan Role Jungler MLBB: Retribution Akurat, Tempo Farming, & Eksekusi Objektif',
                'subtitle' => 'Motor penggerak tempo tim yang bertanggung jawab atas Turtle, Lord, serta eksekusi target prioritas.',
                'author' => 'Divisi Analisis MLBB',
                'published_date' => '14 Desember 2026',
                'delay' => '0.9s',
                'summary' => 'Jungler mengatur ritme permainan dari area hutan (jungle), melakukan ganking ke side lane untuk menciptakan keunggulan gold, serta memastikan Turtle dan Lord diamankan dengan Retribution.',
                'duties' => [
                    'Menyelesaikan rotasi jungle awal secara efisien untuk mencapai level 4 dan langsung mencari peluang gank.',
                    'Memimpin eksekusi objektif besar (Turtle & Lord) dengan perhitungan damage Retribution yang presisi.',
                    'Menangkap target prioritas lawan (Marksman/Mage) dengan timing masuk teamfight yang tepat.',
                    'Mengelola kontrol Purple Buff, Orange Buff, dan invasi jungle lawan saat tim sedang unggul tempo.',
                ],
                'hero_types' => 'High-Mobility Assassin, Tank/Utility Jungler, Fighter Jungler',
                'hero_examples' => ['Ling', 'Hayabusa', 'Fanny', 'Nolan', 'Fredrinn', 'Baxia'],
                'stats_focus' => [
                    ['label' => 'Objective Secure Rate', 'target' => '>= 65% Turtle/Lord', 'desc' => 'Akurasi Retribution dan koordinasi combo skill bersama tim.'],
                    ['label' => 'KDA Ratio', 'target' => '>= 4.0', 'desc' => 'Efisiensi eksekusi pick-off tanpa membuang nyawa saat unggul.'],
                    ['label' => 'Gold & Level Lead', 'target' => 'Top 2 di Tim', 'desc' => 'Tempo rotasi jungle dan gank yang bersih serta minim waktu terbuang.'],
                    ['label' => 'First Gank Timing', 'target' => 'Menit 01:30 - 02:00', 'desc' => 'Menciptakan tekanan awal sebelum atau sesaat setelah Turtle spawn.'],
                ],
                'recruitment_criteria' => [
                    'Refleks Retribution teruji dalam situasi kontes 50:50 di Turtle dan Lord.',
                    'Menguasai setidaknya dua gaya bermain: Assassin lincah (pick-off) dan Tank/Fighter Jungler (teamfight objektif).',
                    'Komunikasi jelas saat meminta bantuan zoning dari Roamer/EXP sebelum memulai Lord atau invasi.',
                ],
            ],
            [
                'key' => 'all-flex',
                'slug' => 'role-all-flex',
                'label' => 'All Role / Flex',
                'short_badge' => 'Flex Player • Multi-Lane',
                'title' => 'Panduan Role All Role / Flex MLBB: Fleksibilitas Draft, Multi-Posisi, & Nilai Rekrutmen',
                'subtitle' => 'Pemain serbabisa yang siap mengisi posisi kosong dan membuka strategi flex-pick pada fase draft turnamen.',
                'author' => 'Divisi Analisis MLBB',
                'published_date' => '14 Desember 2026',
                'delay' => '1s',
                'summary' => 'All Role / Flex Player adalah aset strategis dalam open recruitment maupun turnamen 10 Wave dan Playoff karena mampu menyesuaikan role saat strategi draft membutuhkan rotasi hero antar lane.',
                'duties' => [
                    'Mengisi posisi yang dibutuhkan tim saat terjadi perubahan komposisi atau strategi lawan di Draft Pick.',
                    'Memainkan hero fleksibel (flex-pick) yang dapat digeser ke beberapa lane untuk mengecoh lawan saat draft.',
                    'Memahami makro dari berbagai sudut pandang lane sehingga mampu membantu komunikasi lintas role.',
                    'Menjadi pemain cadangan utama atau pengisi kekosongan roster mendadak agar tim tetap siap bertanding.',
                ],
                'hero_types' => 'Hero Multi-Lane (Mid/Roam, EXP/Jungle, Gold/Mid)',
                'hero_examples' => ['Valentina', 'Harith', 'Chou', 'Fredrinn', 'Ruby', 'Benedetta'],
                'stats_focus' => [
                    ['label' => 'Role Coverage', 'target' => '>= 3 Role Aktif', 'desc' => 'Performa stabil di minimal tiga posisi berbeda pada scrim/turnamen.'],
                    ['label' => 'Win Rate Rata-rata', 'target' => '>= 58% Lintas Role', 'desc' => 'Konsistensi kontribusi meski tidak bermain di satu role tetap.'],
                    ['label' => 'Hero Pool Depth', 'target' => '>= 12 Hero Siap Pakai', 'desc' => 'Mengurangi risiko terkena target ban di fase Playoff BO3/BO5/BO7.'],
                    ['label' => 'Adaptasi Draft', 'target' => 'Tinggi', 'desc' => 'Mudah bertukar lane (lane swap) sesuai instruksi kapten dan coach.'],
                ],
                'recruitment_criteria' => [
                    'Memahami dasar makro seluruh posisi: wave management side lane, rotasi Roam/Mid, dan tempo Jungler.',
                    'Siap beradaptasi cepat tanpa menurunkan kualitas komunikasi atau disiplin objektif tim.',
                    'Memiliki kesiapan mental bertanding di format cepat 10 Wave (BO1) maupun seri panjang Playoff (BO3/BO5/BO7).',
                ],
            ],
        ];
    }

    /**
     * Mengambil satu data panduan role berdasarkan slug artikel.
     *
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        foreach (self::all() as $role) {
            if ($role['slug'] === $slug) {
                return $role;
            }
        }

        return null;
    }

    /**
     * Mencari daftar panduan role berdasarkan kata kunci pencarian.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function search(?string $keyword): array
    {
        $roles = self::all();
        $term = trim((string) $keyword);

        if ($term === '') {
            return $roles;
        }

        $needle = mb_strtolower($term);

        return array_values(array_filter($roles, function (array $role) use ($needle): bool {
            $haystack = mb_strtolower(implode(' ', [
                $role['label'],
                $role['short_badge'],
                $role['title'],
                $role['subtitle'],
                $role['summary'],
                $role['hero_types'],
                implode(' ', $role['hero_examples']),
            ]));

            return str_contains($haystack, $needle);
        }));
    }
}
