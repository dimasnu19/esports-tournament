<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WavePlayoffAndParticipantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_participant_can_create_team_invite_members_and_register_to_wave(): void
    {
        $captain = User::create([
            'name' => 'Kapten Baru',
            'nickname' => 'kapten_baru',
            'email' => 'kapten.baru@esports.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $members = collect();
        for ($i = 1; $i <= 4; $i++) {
            $members->push(User::create([
                'name' => "Member {$i}",
                'nickname' => "member_baru_{$i}",
                'email' => "member.baru{$i}@esports.test",
                'password' => 'password123',
                'role' => 'user',
            ]));
        }

        $this->actingAs($captain);

        $this->get(route('user.dashboard'))->assertOk();
        $this->get(route('user.profile.edit'))->assertOk();
        $this->get(route('user.teams.index'))->assertOk();
        $this->get(route('user.tournaments.index'))->assertOk();
        $this->get(route('user.registrations.index'))->assertRedirect(route('user.tournaments.index'));

        // Buat tim baru
        $this->post(route('user.teams.store'), [
            'name' => 'Garuda Muda MLBB',
        ])->assertRedirect();

        $team = Team::where('name', 'Garuda Muda MLBB')->firstOrFail();

        // Undang 4 anggota
        foreach ($members as $m) {
            $this->post(route('user.teams.invite', $team), [
                'identifier' => $m->nickname,
            ])->assertSessionHas('success');
        }

        // Keempat anggota menerima undangan
        foreach ($members as $m) {
            $invite = TeamMember::where('team_id', $team->id)->where('user_id', $m->id)->firstOrFail();
            $this->actingAs($m)
                ->patch(route('user.teams.respond', $invite), ['action' => 'accept'])
                ->assertRedirect();
        }

        $this->assertSame(5, $team->acceptedMembers()->count());

        // Kapten mendaftar ke turnamen Open pada Wave 1
        $openTour = Tournament::where('status', 'open')->firstOrFail();
        $this->actingAs($captain)
            ->post(route('user.registrations.store', $openTour), ['wave_number' => 1])
            ->assertRedirect(route('user.tournaments.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('registrations', [
            'tournament_id' => $openTour->id,
            'team_id' => $team->id,
            'wave_number' => 1,
            'status' => 'pending',
        ]);
    }

    public function test_10_wave_bo1_one_day_rest_and_playoff_bo3_bo5_bo7_workflow(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $mlbb = Game::where('name', 'Mobile Legends: Bang Bang')->firstOrFail();

        $tournament = Tournament::create([
            'game_id' => $mlbb->id,
            'name' => 'MLBB 10 Wave Grand Championship',
            'description' => 'Event resmi 10 Wave + Playoff',
            'registration_deadline' => '2026-06-08',
            'start_date' => '2026-06-10',
            'playoff_date' => '2026-06-12',
            'min_teams' => 4,
            'max_teams' => 100,
            'prize_info' => 'Rp 25.000.000',
            'status' => 'closed',
            'is_bracket_published' => false,
        ]);

        // Buat 20 tim (2 tim per Wave untuk Wave 1..10) agar setiap Wave 1..10 punya match BO1
        for ($w = 1; $w <= 10; $w++) {
            for ($slot = 1; $slot <= 2; $slot++) {
                $cap = User::create([
                    'name' => "Cap W{$w}S{$slot}",
                    'nickname' => "cap_w{$w}_s{$slot}",
                    'email' => "cap_w{$w}_s{$slot}@esports.test",
                    'password' => 'password123',
                    'role' => 'user',
                ]);
                $team = Team::create([
                    'game_id' => $mlbb->id,
                    'captain_id' => $cap->id,
                    'name' => "Tim W{$w}-{$slot}",
                ]);
                TeamMember::create([
                    'team_id' => $team->id,
                    'user_id' => $cap->id,
                    'status' => 'accepted',
                ]);
                $tournament->registrations()->create([
                    'team_id' => $team->id,
                    'wave_number' => $w,
                    'status' => 'approved',
                ]);
            }
        }

        $this->actingAs($admin);

        // Generate 10 Wave (BO1)
        $this->post(route('admin.brackets.generate-waves', $tournament))
            ->assertRedirect(route('admin.brackets.show', $tournament))
            ->assertSessionHas('success');

        $waveMatches = $tournament->matches()->where('stage', 'wave')->get();
        $this->assertCount(10, $waveMatches);
        $this->assertTrue($waveMatches->every(fn ($m) => (int) $m->best_of === 1));

        // Jadwalkan semua Wave di tanggal 2026-06-10 & input skor BO1 (tolak 2-0, terima 1-0)
        $firstWaveMatch = $waveMatches->first();
        $this->patch(route('admin.matches.schedule', $firstWaveMatch), [
            'scheduled_at' => '2026-06-10 19:00:00',
        ])->assertSessionHas('success');

        $this->patch(route('admin.matches.score', $firstWaveMatch), [
            'score1' => 2,
            'score2' => 0,
        ])->assertSessionHas('error');

        foreach ($waveMatches as $wm) {
            $this->patch(route('admin.matches.score', $wm), [
                'score1' => 1,
                'score2' => 0,
            ])->assertSessionHas('success');
        }

        // Generate Bracket Playoff dari 10 pemenang Wave
        $this->post(route('admin.brackets.generate-playoff', $tournament))
            ->assertRedirect(route('admin.brackets.show', $tournament))
            ->assertSessionHas('success');

        $playoffFinal = $tournament->matches()->where('stage', 'playoff')->where('match_type', 'final')->firstOrFail();
        $playoffThird = $tournament->matches()->where('stage', 'playoff')->where('match_type', 'third_place')->firstOrFail();
        $playoffEarly = $tournament->matches()->where('stage', 'playoff')->where('round', 1)->where('status', 'pending')->firstOrFail();
        $playoffSf = $tournament->matches()->where('stage', 'playoff')->where('round', $playoffFinal->round - 1)->firstOrFail();

        $this->assertSame(7, (int) $playoffFinal->best_of);
        $this->assertSame(5, (int) $playoffThird->best_of);
        $this->assertSame(5, (int) $playoffSf->best_of);
        $this->assertSame(3, (int) $playoffEarly->best_of);

        // Uji aturan Jeda 1 Hari (2026-06-11 harus ditolak, 2026-06-12 diterima)
        $this->patch(route('admin.matches.schedule', $playoffEarly), [
            'scheduled_at' => '2026-06-11 19:00:00',
        ])->assertSessionHas('error');

        $this->patch(route('admin.matches.schedule', $playoffEarly), [
            'scheduled_at' => '2026-06-12 19:00:00',
        ])->assertSessionHas('success');
    }
}
