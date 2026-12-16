<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Game;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_and_user_cannot_access_admin_panel(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');

        $user = User::where('role', 'user')->firstOrFail();
        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_blacklisted_user_cannot_login(): void
    {
        $user = User::where('role', 'user')->firstOrFail();
        $user->update([
            'is_blacklisted' => true,
            'blacklist_reason' => 'Curang saat bertanding',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_can_access_all_admin_pages(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $tournament = Tournament::firstOrFail();
        $article = Article::firstOrFail();
        $game = Game::firstOrFail();

        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.articles.index'))->assertOk();
        $this->get(route('admin.articles.create'))->assertOk();
        $this->get(route('admin.articles.edit', $article))->assertOk();
        $this->get(route('admin.games.index'))->assertOk();
        $this->get(route('admin.games.create'))->assertRedirect(route('admin.games.index'));
        $this->get(route('admin.games.edit', $game))->assertOk();
        $this->get(route('admin.tournaments.index'))->assertOk();
        $this->get(route('admin.tournaments.create'))->assertOk();
        $this->get(route('admin.tournaments.edit', $tournament))->assertOk();
        $this->get(route('admin.tournaments.show', $tournament))->assertOk();
        $this->get(route('admin.teams.index'))->assertOk();
        $this->get(route('admin.registrations.index'))->assertOk();
        $this->get(route('admin.brackets.show', $tournament))->assertOk();
        $this->get(route('admin.matches.index'))->assertOk();
        $this->get(route('admin.matches.results'))->assertOk();
    }

    public function test_admin_crud_article_and_game_delete_protection(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        // Article CRUD
        $this->post(route('admin.articles.store'), [
            'title' => 'Update Jadwal Grand Final',
            'content' => 'Pertandingan grand final dimulai pukul 19.00 WIB.',
            'is_published' => 1,
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Update Jadwal Grand Final')->firstOrFail();
        $this->assertSame('update-jadwal-grand-final', $article->slug);

        $this->put(route('admin.articles.update', $article), [
            'title' => 'Update Jadwal Grand Final Revisi',
            'content' => 'Revisi jam tanding menjadi 20.00 WIB.',
            'is_published' => 1,
        ])->assertRedirect(route('admin.articles.index'));

        $this->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);

        // Game delete blocked when linked to tournament & second game creation blocked
        $mlbb = Game::where('name', 'Mobile Legends: Bang Bang')->firstOrFail();
        $this->delete(route('admin.games.destroy', $mlbb))
            ->assertRedirect(route('admin.games.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('games', ['id' => $mlbb->id]);

        $this->post(route('admin.games.store'), [
            'name' => 'PUBG Mobile',
            'team_size' => 4,
            'description' => 'Battle Royale',
        ])->assertRedirect(route('admin.games.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseMissing('games', ['name' => 'PUBG Mobile']);

        // Creating tournament automatically assigns Mobile Legends: Bang Bang
        $this->post(route('admin.tournaments.store'), [
            'name' => 'MLBB Open Cup',
            'registration_deadline' => now()->addDays(2)->toDateString(),
            'start_date' => now()->addDays(4)->toDateString(),
            'min_teams' => 4,
            'max_teams' => 8,
            'status' => 'open',
        ])->assertRedirect(route('admin.tournaments.index'));
        $this->assertDatabaseHas('tournaments', [
            'name' => 'MLBB Open Cup',
            'game_id' => $mlbb->id,
        ]);
    }

    public function test_admin_can_update_tournament_thumbnail_and_public_landing_displays_it(): void
    {
        Storage::fake('public');

        $admin = User::where('role', 'admin')->firstOrFail();
        $tournament = Tournament::where('status', 'open')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.tournaments.update', $tournament), [
            'name' => $tournament->name,
            'description' => $tournament->description,
            'registration_deadline' => $tournament->registration_deadline->toDateString(),
            'start_date' => $tournament->start_date->toDateString(),
            'playoff_date' => $tournament->playoff_date?->toDateString(),
            'min_teams' => $tournament->min_teams,
            'max_teams' => $tournament->max_teams,
            'prize_info' => $tournament->prize_info,
            'event_type' => $tournament->event_type ?? 'free',
            'registration_fee' => $tournament->registration_fee ?? 0,
            'status' => $tournament->status,
            'thumbnail' => UploadedFile::fake()->createWithContent(
                'tournament-banner.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M/wHwAF/gJ+tWwQZQAAAABJRU5ErkJggg==')
            )->mimeType('image/png'),
        ])->assertRedirect(route('admin.tournaments.index'));

        $tournament->refresh();

        $this->assertNotNull($tournament->thumbnail);
        Storage::disk('public')->assertExists($tournament->thumbnail);

        $this->get(route('public.media', ['path' => $tournament->thumbnail]))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
        $this->get(route('tournaments'))->assertOk()
            ->assertSee($tournament->thumbnailUrl(), false);
        $this->get(route('tournaments.show', $tournament->id))->assertOk()
            ->assertSee($tournament->thumbnailUrl(), false);
    }

    public function test_admin_can_blacklist_and_evaluate_registrations(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $pendingReg = Registration::where('status', 'pending')->firstOrFail();

        // Reject requires admin_note
        $this->patch(route('admin.registrations.reject', $pendingReg), [
            'admin_note' => 'Logo tim tidak sesuai ketentuan.',
        ])->assertRedirect();

        $this->assertSame('rejected', $pendingReg->fresh()->status);

        // Approve rejected registration -> now appears on Event Tim & Blacklist
        $this->patch(route('admin.registrations.approve', $pendingReg))
            ->assertRedirect();
        $this->assertSame('approved', $pendingReg->fresh()->status);

        $this->get(route('admin.teams.tournament', $pendingReg->tournament_id))
            ->assertOk()
            ->assertSee($pendingReg->team->name);

        // Combined Tolak / DQ endpoint
        $this->patch(route('admin.registrations.reject-or-dq', $pendingReg), [
            'action' => 'rejected',
            'admin_note' => 'Dokumen belum lengkap.',
        ])->assertRedirect();
        $this->assertSame('rejected', $pendingReg->fresh()->status);

        // Blacklist & Unblacklist team
        $team = $pendingReg->team;
        $this->patch(route('admin.teams.blacklist', $team), [
            'blacklist_reason' => 'Joki akun terdeteksi.',
        ])->assertRedirect();
        $this->assertTrue($team->fresh()->is_blacklisted);

        $this->patch(route('admin.teams.blacklist', $team))->assertRedirect();
        $this->assertFalse($team->fresh()->is_blacklisted);

        // Batal (hapus pendaftaran)
        $this->delete(route('admin.registrations.destroy', $pendingReg))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('registrations', ['id' => $pendingReg->id]);
    }

    public function test_bracket_generation_with_byes_scoring_and_podium(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        // Seeded closed tournament has 5 approved teams -> power of 2 = 8 (3 rounds, 3 byes in round 1)
        $tournament = Tournament::where('status', 'closed')->firstOrFail();
        $this->assertSame(5, $tournament->approvedRegistrations()->count());

        $this->post(route('admin.brackets.generate', $tournament))
            ->assertRedirect(route('admin.brackets.show', $tournament))
            ->assertSessionHas('success');

        // 4 R1 + 2 R2 (SF) + 1 Final + 1 Third Place = 8 matches
        $this->assertSame(8, $tournament->matches()->count());
        $this->assertSame(3, $tournament->matches()->where('round', 1)->where('status', 'bye')->count());

        // Set tournament ongoing & publish bracket
        $this->patch(route('admin.tournaments.status', $tournament), ['status' => 'ongoing'])->assertRedirect();
        $this->patch(route('admin.brackets.publish', $tournament))->assertRedirect();
        $this->assertTrue($tournament->fresh()->is_bracket_published);

        // Play the 1 non-bye Round 1 match
        $r1Regular = $tournament->matches()->where('round', 1)->where('status', 'pending')->firstOrFail();

        // Tied score must be rejected
        $this->patch(route('admin.matches.score', $r1Regular), [
            'score1' => 1,
            'score2' => 1,
        ])->assertSessionHas('error');

        // Valid score advances winner to Semifinal
        $this->patch(route('admin.matches.score', $r1Regular), [
            'score1' => 2,
            'score2' => 0,
        ])->assertSessionHas('success');
        $this->assertSame('completed', $r1Regular->fresh()->status);

        // Play both Semifinals
        $semifinals = $tournament->matches()->where('round', 2)->orderBy('match_number')->get();
        $this->assertCount(2, $semifinals);

        foreach ($semifinals as $sf) {
            $sf->refresh();
            $this->assertNotNull($sf->team1_id);
            $this->assertNotNull($sf->team2_id);

            $this->patch(route('admin.matches.score', $sf), [
                'score1' => 2,
                'score2' => 1,
            ])->assertSessionHas('success');
        }

        $final = $tournament->matches()->where('match_type', 'final')->firstOrFail();
        $thirdPlace = $tournament->matches()->where('match_type', 'third_place')->firstOrFail();

        $this->assertNotNull($final->team1_id);
        $this->assertNotNull($final->team2_id);
        $this->assertNotNull($thirdPlace->team1_id);
        $this->assertNotNull($thirdPlace->team2_id);

        // Play Third Place & Final
        $this->patch(route('admin.matches.score', $thirdPlace), ['score1' => 2, 'score2' => 0])->assertSessionHas('success');
        $this->patch(route('admin.matches.score', $final), ['score1' => 3, 'score2' => 1])->assertSessionHas('success');

        $this->assertSame('completed', $tournament->fresh()->status);

        $this->get(route('admin.matches.results', ['tournament_id' => $tournament->id]))
            ->assertOk()
            ->assertSee('JUARA 1')
            ->assertSee('JUARA 2')
            ->assertSee('JUARA 3');
    }

    public function test_disqualification_during_ongoing_tournament_awards_walkover(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $tournament = Tournament::where('status', 'closed')->firstOrFail();
        $this->post(route('admin.brackets.generate', $tournament))->assertRedirect();
        $this->patch(route('admin.tournaments.status', $tournament), ['status' => 'ongoing'])->assertRedirect();

        $r1Regular = $tournament->matches()->where('round', 1)->where('status', 'pending')->firstOrFail();
        $dqTeamId = $r1Regular->team1_id;
        $opponentId = $r1Regular->team2_id;

        $reg = Registration::where('tournament_id', $tournament->id)
            ->where('team_id', $dqTeamId)
            ->firstOrFail();

        $this->patch(route('admin.registrations.disqualify', $reg), [
            'admin_note' => 'Pemain menggunakan cheat.',
        ])->assertSessionHas('success');

        $r1Regular->refresh();
        $this->assertSame('walkover', $r1Regular->status);
        $this->assertSame($opponentId, $r1Regular->winner_id);
    }

    public function test_admin_event_drilldown_payments_and_event_complaint_blacklist(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $reg = Registration::with(['tournament', 'team.captain', 'team.acceptedMembers.user'])
            ->firstOrFail();
        $tournament = $reg->tournament;
        $tournament->update(['status' => 'open']);

        $this->actingAs($admin);

        // 1. Pendaftaran: Level 1 (Nama Event) -> Level 2 (Tim Pendaftar) -> Level 3 (Partisipan)
        $this->get(route('admin.registrations.index'))
            ->assertOk()
            ->assertSee($tournament->name)
            ->assertDontSee('Pendaftaran & DQ');

        $this->get(route('admin.registrations.tournament', $tournament))
            ->assertOk()
            ->assertSee($reg->team->name);

        $this->get(route('admin.registrations.show', $reg))
            ->assertOk()
            ->assertSee($reg->team->captain->name);

        // 2. Pembayaran: tanpa tombol/kolom Sinkronisasi Midtrans
        $this->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('Pembayaran Event Turnamen')
            ->assertDontSee('Sinkronisasi Midtrans')
            ->assertDontSee('Cek Status Midtrans');

        // 3. Tim & Blacklist: Level 1 (Nama Event + Jumlah Pendaftar) -> Level 2 (Tim + Blacklist Aduan)
        $this->get(route('admin.teams.index'))
            ->assertOk()
            ->assertSee($tournament->name)
            ->assertSee('Tim Pendaftar');

        $this->get(route('admin.teams.tournament', $tournament))
            ->assertOk()
            ->assertSee($reg->team->name)
            ->assertSee('Aktifkan Blacklist');

        // Blacklist gagal tanpa laporan aduan & tingkatan peringatan
        $this->post(route('admin.teams.event.blacklist', [$tournament, $reg->team]), [
            'severity_level' => '',
            'complaint_report' => '',
        ])->assertSessionHasErrors(['severity_level', 'complaint_report']);

        // Blacklist aktif setelah laporan aduan & tingkatan diisi
        $this->post(route('admin.teams.event.blacklist', [$tournament, $reg->team]), [
            'severity_level' => 'sedang',
            'complaint_report' => 'Terbukti menggunakan akun joki pada babak kualifikasi.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('event_blacklists', [
            'tournament_id' => $tournament->id,
            'team_id' => $reg->team_id,
            'user_id' => $reg->team->captain_id,
            'severity_level' => 'sedang',
            'is_active' => 1,
        ]);

        // Kapten akun menerima peringatan bertingkat dan langsung diblokir mendaftar pada event tersebut
        $captain = $reg->team->captain;
        $this->actingAs($captain);

        $this->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Sedang (Tingkat 2)')
            ->assertSee('Terbukti menggunakan akun joki pada babak kualifikasi.');

        $this->get(route('tournaments.show', $tournament->id))
            ->assertOk()
            ->assertSee('Akun Diblokir dari Event Ini');

        $this->post(route('user.registrations.store', $tournament))
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_admin_can_update_schedule_thumbnails_and_article_editor_is_tracked(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $editorAdmin = User::create([
            'name' => 'Editor Panitia',
            'nickname' => 'editor_panitia',
            'email' => 'editor@esports.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->actingAs($editorAdmin);

        // 1. Schedule Thumbnail management (Wave & Playoff)
        $this->get(route('admin.schedule-thumbnails.index'))->assertOk();

        $file = \Illuminate\Http\UploadedFile::fake()->image('wave-thumb.jpg', 640, 360);
        $this->put(route('admin.schedule-thumbnails.phase.update', 'wave'), [
            'thumbnail' => $file,
        ])->assertRedirect()->assertSessionHas('success');

        $record = \App\Models\ScheduleThumbnail::where('phase_key', 'wave')->firstOrFail();
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($record->thumbnail);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('storage/' . $record->thumbnail, false)
            ->assertSee('assets/landing/img/logo/logo-white.png', false);

        // 2. Article update assigns modifying admin as author and renders their name on landing
        $article = Article::where('is_published', true)->firstOrFail();
        $this->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'content' => $article->content,
            'is_published' => 1,
        ])->assertRedirect(route('admin.articles.index'));

        $this->assertSame($editorAdmin->id, $article->fresh()->author_id);

        $this->get(route('articles.show', $article->slug))
            ->assertOk()
            ->assertSee('Editor Panitia');
    }
}
