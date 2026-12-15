<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentGatewaySandboxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_create_free_and_paid_events_with_fee_validation(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin);

        // Paid event without valid fee must fail validation
        $this->post(route('admin.tournaments.store'), [
            'name' => 'Paid Cup Invalid Fee',
            'registration_deadline' => now()->addDays(2)->toDateString(),
            'start_date' => now()->addDays(4)->toDateString(),
            'min_teams' => 4,
            'max_teams' => 100,
            'event_type' => 'paid',
            'registration_fee' => 500,
            'status' => 'open',
        ])->assertSessionHasErrors('registration_fee');

        // Paid event with valid fee succeeds
        $this->post(route('admin.tournaments.store'), [
            'name' => 'Paid Cup Valid',
            'registration_deadline' => now()->addDays(2)->toDateString(),
            'start_date' => now()->addDays(4)->toDateString(),
            'min_teams' => 4,
            'max_teams' => 100,
            'event_type' => 'paid',
            'registration_fee' => 75000,
            'status' => 'open',
        ])->assertRedirect(route('admin.tournaments.index'));

        $this->assertDatabaseHas('tournaments', [
            'name' => 'Paid Cup Valid',
            'event_type' => 'paid',
            'registration_fee' => 75000,
        ]);

        // Free event forces registration_fee = 0
        $this->post(route('admin.tournaments.store'), [
            'name' => 'Free Cup Valid',
            'registration_deadline' => now()->addDays(2)->toDateString(),
            'start_date' => now()->addDays(4)->toDateString(),
            'min_teams' => 4,
            'max_teams' => 100,
            'event_type' => 'free',
            'registration_fee' => 25000,
            'status' => 'open',
        ])->assertRedirect(route('admin.tournaments.index'));

        $this->assertDatabaseHas('tournaments', [
            'name' => 'Free Cup Valid',
            'event_type' => 'free',
            'registration_fee' => 0,
        ]);
    }

    public function test_paid_event_sandbox_checkout_blocks_unpaid_approval_and_allows_after_settlement(): void
    {
        $mlbb = Game::where('name', 'Mobile Legends: Bang Bang')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $paidTournament = Tournament::where('event_type', 'paid')->where('status', 'open')->firstOrFail();

        $captain = User::create([
            'name' => 'Kapten Sandbox',
            'nickname' => 'cap_sandbox',
            'email' => 'cap_sandbox@esports.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $team = Team::create([
            'game_id' => $mlbb->id,
            'captain_id' => $captain->id,
            'name' => 'Sandbox Squad',
        ]);

        TeamMember::create(['team_id' => $team->id, 'user_id' => $captain->id, 'status' => 'accepted']);
        for ($i = 1; $i <= 4; $i++) {
            $member = User::create([
                'name' => "Member SBX {$i}",
                'nickname' => "sbx_m_{$i}",
                'email' => "sbx_m_{$i}@esports.test",
                'password' => 'password123',
                'role' => 'user',
            ]);
            TeamMember::create(['team_id' => $team->id, 'user_id' => $member->id, 'status' => 'accepted']);
        }

        // Captain registers team to paid tournament -> invoice created & redirected to sandbox
        $this->actingAs($captain);
        $regResponse = $this->post(route('user.registrations.store', $paidTournament), [
            'wave_number' => 2,
        ]);

        $registration = Registration::where('tournament_id', $paidTournament->id)
            ->where('team_id', $team->id)
            ->firstOrFail();
        $payment = Payment::where('registration_id', $registration->id)->firstOrFail();

        $regResponse->assertRedirect(route('user.payments.show', $payment));
        $this->assertSame('unpaid', $payment->status);
        $this->assertSame(50000, $payment->amount);

        // Admin cannot approve while payment is unpaid
        $this->actingAs($admin)
            ->patch(route('admin.registrations.approve', $registration))
            ->assertSessionHas('error');
        $this->assertSame('pending', $registration->fresh()->status);

        // Captain chooses VA BCA -> status pending
        $this->actingAs($captain)
            ->post(route('user.payments.checkout', $payment), ['payment_method' => 'va_bca'])
            ->assertRedirect(route('user.payments.show', $payment));

        $payment->refresh();
        $this->assertSame('pending', $payment->status);
        $this->assertSame('va_bca', $payment->payment_method);
        $this->assertStringStartsWith('80777', (string) $payment->va_number);

        // Captain simulates failed, then paid
        $this->post(route('user.payments.simulate', $payment), ['outcome' => 'failed'])
            ->assertRedirect(route('user.payments.show', $payment));
        $this->assertSame('failed', $payment->fresh()->status);

        $this->post(route('user.payments.simulate', $payment), ['outcome' => 'paid'])
            ->assertRedirect(route('user.payments.show', $payment));
        $payment->refresh();
        $this->assertSame('paid', $payment->status);
        $this->assertNotNull($payment->paid_at);

        // Now admin can approve registration
        $this->actingAs($admin)
            ->patch(route('admin.registrations.approve', $registration))
            ->assertSessionHas('success');
        $this->assertSame('approved', $registration->fresh()->status);

        // Admin payments index renders ok
        $this->get(route('admin.payments.index'))->assertOk()->assertSee($payment->invoice_code);
    }
}
