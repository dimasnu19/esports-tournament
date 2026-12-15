<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\EventHistoryService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EventHistoryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createTestSchema();
    }

    protected function createTestSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nickname')->nullable()->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('user');
            $table->boolean('is_blacklisted')->default(false);
            $table->text('blacklist_reason')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->integer('team_size')->default(5);
            $table->timestamps();
        });

        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('game_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('registration_deadline');
            $table->integer('min_teams')->default(4);
            $table->integer('max_teams');
            $table->text('prize_info')->nullable();
            $table->string('status')->default('draft');
            $table->boolean('is_bracket_published')->default(false);
            $table->timestamps();
        });

        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('game_id');
            $table->unsignedBigInteger('captain_id');
            $table->string('name')->unique();
            $table->string('logo')->nullable();
            $table->boolean('is_blacklisted')->default(false);
            $table->text('blacklist_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->unsignedBigInteger('user_id');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tournament_id');
            $table->unsignedBigInteger('team_id');
            $table->string('status')->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tournament_id');
            $table->integer('round');
            $table->integer('match_number');
            $table->string('match_type')->default('regular');
            $table->unsignedBigInteger('team1_id')->nullable();
            $table->unsignedBigInteger('team2_id')->nullable();
            $table->integer('score1')->nullable();
            $table->integer('score2')->nullable();
            $table->unsignedBigInteger('winner_id')->nullable();
            $table->unsignedBigInteger('next_match_id')->nullable();
            $table->tinyInteger('next_match_slot')->nullable();
            $table->unsignedBigInteger('loser_next_match_id')->nullable();
            $table->dateTime('scheduled_at')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function test_guest_is_redirected_from_riwayat_to_login(): void
    {
        $response = $this->get('/riwayat');
        $response->assertRedirect(route('login'));
    }

    public function test_user_receives_event_history_and_champion_titles_for_1st_2nd_and_3rd_place(): void
    {
        $user = User::create([
            'name' => 'Dimas Player',
            'nickname' => 'DimasPro',
            'email' => 'dimas@example.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $otherCaptain = User::create([
            'name' => 'Lawan Captain',
            'nickname' => 'LawanCap',
            'email' => 'lawan@example.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $gameId = DB::table('games')->insertGetId([
            'name' => 'Mobile Legends',
            'team_size' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $myTeamId = DB::table('teams')->insertGetId([
            'game_id' => $gameId,
            'captain_id' => $user->id,
            'name' => 'Garuda Esport',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $memberTeamId = DB::table('teams')->insertGetId([
            'game_id' => $gameId,
            'captain_id' => $otherCaptain->id,
            'name' => 'Nusantara Squad',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('team_members')->insert([
            'team_id' => $memberTeamId,
            'user_id' => $user->id,
            'status' => 'accepted',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $rivalTeamId = DB::table('teams')->insertGetId([
            'game_id' => $gameId,
            'captain_id' => $otherCaptain->id,
            'name' => 'Rival United',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Event 1: Juara 1 (sebagai Kapten)
        $tour1 = DB::table('tournaments')->insertGetId([
            'game_id' => $gameId,
            'name' => 'Arena Cup Season 1',
            'start_date' => '2026-05-01',
            'registration_deadline' => '2026-04-28',
            'min_teams' => 4,
            'max_teams' => 16,
            'status' => 'completed',
            'is_bracket_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('registrations')->insert([
            'tournament_id' => $tour1,
            'team_id' => $myTeamId,
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('matches')->insert([
            'tournament_id' => $tour1,
            'round' => 2,
            'match_number' => 1,
            'match_type' => 'final',
            'team1_id' => $myTeamId,
            'team2_id' => $rivalTeamId,
            'score1' => 3,
            'score2' => 1,
            'winner_id' => $myTeamId,
            'status' => 'completed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Event 2: Juara 2 (sebagai Anggota accepted)
        $tour2 = DB::table('tournaments')->insertGetId([
            'game_id' => $gameId,
            'name' => 'Campus Showdown S2',
            'start_date' => '2026-06-01',
            'registration_deadline' => '2026-05-28',
            'min_teams' => 4,
            'max_teams' => 16,
            'status' => 'completed',
            'is_bracket_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('registrations')->insert([
            'tournament_id' => $tour2,
            'team_id' => $memberTeamId,
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('matches')->insert([
            'tournament_id' => $tour2,
            'round' => 2,
            'match_number' => 1,
            'match_type' => 'final',
            'team1_id' => $rivalTeamId,
            'team2_id' => $memberTeamId,
            'score1' => 2,
            'score2' => 1,
            'winner_id' => $rivalTeamId,
            'status' => 'completed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Event 3: Juara 3 (sebagai Kapten)
        $tour3 = DB::table('tournaments')->insertGetId([
            'game_id' => $gameId,
            'name' => 'Regional Open S3',
            'start_date' => '2026-07-01',
            'registration_deadline' => '2026-06-28',
            'min_teams' => 4,
            'max_teams' => 16,
            'status' => 'completed',
            'is_bracket_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('registrations')->insert([
            'tournament_id' => $tour3,
            'team_id' => $myTeamId,
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('matches')->insert([
            'tournament_id' => $tour3,
            'round' => 2,
            'match_number' => 2,
            'match_type' => 'third_place',
            'team1_id' => $myTeamId,
            'team2_id' => $rivalTeamId,
            'score1' => 2,
            'score2' => 0,
            'winner_id' => $myTeamId,
            'status' => 'completed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Event 4: Pernah Mengikuti (completed, approved, tidak top 3)
        $tour4 = DB::table('tournaments')->insertGetId([
            'game_id' => $gameId,
            'name' => 'Qualifier Cup S4',
            'start_date' => '2026-08-01',
            'registration_deadline' => '2026-07-28',
            'min_teams' => 4,
            'max_teams' => 16,
            'status' => 'completed',
            'is_bracket_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('registrations')->insert([
            'tournament_id' => $tour4,
            'team_id' => $myTeamId,
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Event 5: Pending registration
        $tour5 = DB::table('tournaments')->insertGetId([
            'game_id' => $gameId,
            'name' => 'Upcoming Cup S5',
            'start_date' => '2026-09-01',
            'registration_deadline' => '2026-08-28',
            'min_teams' => 4,
            'max_teams' => 16,
            'status' => 'open',
            'is_bracket_published' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('registrations')->insert([
            'tournament_id' => $tour5,
            'team_id' => $myTeamId,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        /** @var EventHistoryService $service */
        $service = app(EventHistoryService::class);
        $data = $service->getUserEventHistory($user->id);

        $this->assertSame(5, $data['stats']['total_events']);
        $this->assertSame(4, $data['stats']['approved_events']);
        $this->assertSame(1, $data['stats']['champion_count']);
        $this->assertSame(1, $data['stats']['runner_up_count']);
        $this->assertSame(1, $data['stats']['third_place_count']);
        $this->assertSame(3, $data['stats']['total_titles']);

        // Verifikasi route /riwayat mengarahkan ke Dashboard Profil Peserta & seluruh riwayat tampil di Profil
        $this->actingAs($user)
            ->get('/riwayat')
            ->assertRedirect(route('user.profile.edit') . '#riwayat');

        $response = $this->actingAs($user)->get(route('user.profile.edit'));
        $response->assertStatus(200);
        $response->assertSee('Juara 1 — Arena Cup Season 1');
        $response->assertSee('Juara 2 — Campus Showdown S2');
        $response->assertSee('Juara 3 — Regional Open S3');
        $response->assertSee('Pernah Mengikuti');
        $response->assertSee('Upcoming Cup S5');

        // Verifikasi filter podium pada Dashboard Profil
        $podiumResponse = $this->actingAs($user)->get(route('user.profile.edit', ['filter' => 'podium']));
        $podiumResponse->assertStatus(200);
        $podiumResponse->assertSee('Arena Cup Season 1');
        $podiumResponse->assertDontSee('Upcoming Cup S5');

        // Verifikasi profil riwayat publik pemain /pemain/DimasPro
        $publicResponse = $this->get('/pemain/DimasPro');
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('DimasPro');
        $publicResponse->assertSee('Juara 1 — Arena Cup Season 1');
    }
}
