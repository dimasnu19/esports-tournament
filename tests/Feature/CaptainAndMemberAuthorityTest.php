<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CaptainAndMemberAuthorityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_navbar_does_not_contain_riwayat_menu_and_participant_uses_landing_template(): void
    {
        $user = User::where('role', 'user')->firstOrFail();

        // Guest navbar should not have Riwayat Event link
        $guestHome = $this->get('/');
        $guestHome->assertOk();
        $guestHome->assertDontSee('Riwayat Event');

        // Authenticated user navbar should not have Riwayat Event or Riwayat pill
        $authHome = $this->actingAs($user)->get('/');
        $authHome->assertOk();
        $authHome->assertDontSee('Riwayat Event & Title');
        $authHome->assertDontSee('title="Riwayat Event & Title Juara"', false);

        // Participant dashboard & profile use landing template (NOT admin template)
        $dash = $this->actingAs($user)->get(route('user.dashboard'));
        $dash->assertOk();
        $dash->assertSee('assets/landing/css/main.css', false);
        $dash->assertDontSee('assets/admin/css/theme.min.css', false);

        $prof = $this->actingAs($user)->get(route('user.profile.edit'));
        $prof->assertOk();
        $prof->assertSee('assets/landing/css/main.css', false);
        $prof->assertSee('Riwayat Mengikuti Event');
        $prof->assertDontSee('assets/admin/css/theme.min.css', false);

        // /riwayat redirects participant directly into profile #riwayat
        $this->actingAs($user)
            ->get(route('history'))
            ->assertRedirect(route('user.profile.edit') . '#riwayat');
    }

    public function test_captain_has_team_crud_and_transfer_authority_while_member_is_read_only(): void
    {
        Storage::fake('public');

        $mlbb = Game::where('name', 'Mobile Legends: Bang Bang')->firstOrFail();

        $captain = User::create([
            'name' => 'Kapten Awal',
            'nickname' => 'kapten_awal',
            'email' => 'kapten.awal@esports.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $member = User::create([
            'name' => 'Anggota Biasa',
            'nickname' => 'anggota_biasa',
            'email' => 'anggota.biasa@esports.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $team = Team::create([
            'game_id' => $mlbb->id,
            'captain_id' => $captain->id,
            'name' => 'Alpha Squad',
        ]);

        TeamMember::create(['team_id' => $team->id, 'user_id' => $captain->id, 'status' => 'accepted']);
        TeamMember::create(['team_id' => $team->id, 'user_id' => $member->id, 'status' => 'accepted']);

        // 1. Captain profile & team page show Captain Authority controls + Gear Icon settings
        $this->actingAs($captain)
            ->get(route('user.profile.edit'))
            ->assertOk()
            ->assertSee('profileGearToggle')
            ->assertSee('Riwayat Mengikuti Event');

        $this->actingAs($captain)
            ->get(route('user.teams.index'))
            ->assertOk()
            ->assertSee('teamGearToggle')
            ->assertSee('teamSettingsPanel')
            ->assertSee('Ubah Nama &amp; Logo Tim', false)
            ->assertSee('Serahkan Wewenang Kapten');

        // 2. Member team page shows team members, captain, and won event titles without captain CRUD buttons
        $this->actingAs($member)
            ->get(route('user.teams.index'))
            ->assertOk()
            ->assertSee('Kapten Awal')
            ->assertSee('Anggota Biasa')
            ->assertSee('Riwayat Title Event yang Dimenangkan')
            ->assertDontSee('Serahkan Wewenang Kapten')
            ->assertDontSee('Bubarkan Tim');

        // Member can update their own profile
        $this->actingAs($member)
            ->put(route('user.profile.update'), [
                'name' => 'Anggota Biasa Updated',
                'nickname' => 'anggota_biasa',
                'email' => 'anggota.biasa@esports.test',
            ])
            ->assertRedirect();
        $this->assertSame('Anggota Biasa Updated', $member->fresh()->name);

        // Member is blocked (403) from team CRUD & captain transfer
        $this->actingAs($member)
            ->put(route('user.teams.update', $team), ['name' => 'Hacked Name'])
            ->assertStatus(403);

        $this->actingAs($member)
            ->post(route('user.teams.invite', $team), ['identifier' => 'someone'])
            ->assertStatus(403);

        $this->actingAs($member)
            ->patch(route('user.teams.transfer-captain', $team), ['new_captain_id' => $member->id])
            ->assertStatus(403);

        $this->actingAs($member)
            ->delete(route('user.teams.destroy', $team))
            ->assertStatus(403);

        // Member sees joined tournaments tab (without Turnamen Tersedia) and can browse public tournaments
        $this->actingAs($member)
            ->get(route('user.tournaments.index'))
            ->assertOk()
            ->assertSee('Turnamen yang Diikuti')
            ->assertDontSee('Daftar Turnamen Tersedia');

        $this->actingAs($member)
            ->get(route('tournaments'))
            ->assertOk()
            ->assertSee(Tournament::where('status', 'open')->firstOrFail()->name);

        // 3. Captain can update team name & upload logo
        $this->actingAs($captain)
            ->put(route('user.teams.update', $team), [
                'name' => 'Alpha Omega MLBB',
                'logo' => UploadedFile::fake()->image('logo.png'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $team->refresh();
        $this->assertSame('Alpha Omega MLBB', $team->name);
        $this->assertNotNull($team->logo);
        Storage::disk('public')->assertExists($team->logo);

        // 4. Captain transfers captaincy to $member
        $this->actingAs($captain)
            ->patch(route('user.teams.transfer-captain', $team), [
                'new_captain_id' => $member->id,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame($member->id, $team->fresh()->captain_id);

        // Former captain now gets 403 on team update, while new captain succeeds
        $this->actingAs($captain)
            ->put(route('user.teams.update', $team), ['name' => 'No Longer Captain'])
            ->assertStatus(403);

        $this->actingAs($member)
            ->put(route('user.teams.update', $team), ['name' => 'New Captain Squad'])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertSame('New Captain Squad', $team->fresh()->name);

        // 5. Account deletion requires exact 'delete' confirmation and cleans up solo user
        $soloUser = User::create([
            'name' => 'Hapus Akun Uji',
            'nickname' => 'hapus_uji',
            'email' => 'hapus.uji@esports.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $this->actingAs($soloUser)
            ->delete(route('user.profile.destroy'), ['confirm_delete' => 'salah'])
            ->assertSessionHasErrors('confirm_delete');
        $this->assertDatabaseHas('users', ['id' => $soloUser->id]);

        $this->actingAs($soloUser)
            ->delete(route('user.profile.destroy'), ['confirm_delete' => 'delete'])
            ->assertRedirect(route('home'));
        $this->assertDatabaseMissing('users', ['id' => $soloUser->id]);
    }
}
