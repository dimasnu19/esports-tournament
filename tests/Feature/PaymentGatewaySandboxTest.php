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
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentGatewaySandboxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        config()->set('services.midtrans.merchant_id', 'G123456789');
        config()->set('services.midtrans.client_key', 'SB-Mid-client-test-key');
        config()->set('services.midtrans.server_key', 'SB-Mid-server-test-key');
        config()->set('services.midtrans.is_production', false);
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

    public function test_paid_event_midtrans_snap_and_webhook_blocks_unpaid_approval_and_allows_after_settlement(): void
    {
        $mlbb = Game::where('name', 'Mobile Legends: Bang Bang')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $paidTournament = Tournament::where('event_type', 'paid')->where('status', 'open')->firstOrFail();

        $captain = User::create([
            'name' => 'Kapten Midtrans',
            'nickname' => 'cap_midtrans',
            'email' => 'cap_midtrans@esports.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $team = Team::create([
            'game_id' => $mlbb->id,
            'captain_id' => $captain->id,
            'name' => 'Midtrans Squad',
        ]);

        TeamMember::create(['team_id' => $team->id, 'user_id' => $captain->id, 'status' => 'accepted']);
        for ($i = 1; $i <= 4; $i++) {
            $member = User::create([
                'name' => "Member MT {$i}",
                'nickname' => "mt_m_{$i}",
                'email' => "mt_m_{$i}@esports.test",
                'password' => 'password123',
                'role' => 'user',
            ]);
            TeamMember::create(['team_id' => $team->id, 'user_id' => $member->id, 'status' => 'accepted']);
        }

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-sandbox-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-sandbox-123',
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'status_code' => '200',
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
                'payment_type' => 'bank_transfer',
                'va_numbers' => [
                    ['bank' => 'bca', 'va_number' => '8077712345678'],
                ],
                'transaction_id' => 'trx-midtrans-999',
                'settlement_time' => '2026-12-15 18:35:00',
            ], 200),
        ]);

        // Captain registers team to paid tournament -> invoice created & redirected to payment page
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
        $this->assertSame('midtrans_sandbox', $payment->payment_gateway);
        $this->assertSame(50000, $payment->amount);

        // Admin cannot approve while payment is unpaid
        $this->actingAs($admin)
            ->patch(route('admin.registrations.approve', $registration))
            ->assertSessionHas('error');
        $this->assertSame('pending', $registration->fresh()->status);

        // Captain initiates Midtrans Snap checkout -> token & redirect_url saved
        $this->actingAs($captain)
            ->post(route('user.payments.checkout', $payment))
            ->assertRedirect(route('user.payments.show', $payment));

        $payment->refresh();
        $this->assertSame('pending', $payment->status);
        $this->assertSame('snap-token-sandbox-123', $payment->snap_token);
        $this->assertSame('https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-sandbox-123', $payment->snap_redirect_url);

        // Invalid webhook signature must be rejected with 403
        $this->postJson(route('payments.midtrans.notification'), [
            'order_id' => $payment->invoice_code,
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'settlement',
        ])->assertStatus(403);

        // Valid Midtrans SHA-512 webhook notification marks payment paid
        $validSignature = hash('sha512', $payment->invoice_code . '200' . '50000.00' . 'SB-Mid-server-test-key');
        $this->postJson(route('payments.midtrans.notification'), [
            'order_id' => $payment->invoice_code,
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'signature_key' => $validSignature,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'payment_type' => 'bank_transfer',
            'va_numbers' => [
                ['bank' => 'bca', 'va_number' => '8077712345678'],
            ],
            'transaction_id' => 'trx-midtrans-999',
        ])->assertOk();

        $payment->refresh();
        $this->assertSame('paid', $payment->status);
        $this->assertSame('bca_va', $payment->payment_method);
        $this->assertSame('8077712345678', $payment->va_number);
        $this->assertSame('trx-midtrans-999', $payment->sandbox_reference);
        $this->assertNotNull($payment->paid_at);

        // Now admin can approve registration and sync status from admin payments page
        $this->actingAs($admin)
            ->patch(route('admin.registrations.approve', $registration))
            ->assertSessionHas('success');
        $this->assertSame('approved', $registration->fresh()->status);

        $this->get(route('admin.payments.index'))->assertOk()->assertSee($payment->invoice_code);
        $this->post(route('admin.payments.sync', $payment))->assertSessionHas('success');
    }

    public function test_captain_can_sync_payment_status_directly_from_midtrans_api(): void
    {
        $mlbb = Game::where('name', 'Mobile Legends: Bang Bang')->firstOrFail();
        $paidTournament = Tournament::where('event_type', 'paid')->where('status', 'open')->firstOrFail();

        $captain = User::create([
            'name' => 'Kapten Sync',
            'nickname' => 'cap_sync',
            'email' => 'cap_sync@esports.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $team = Team::create([
            'game_id' => $mlbb->id,
            'captain_id' => $captain->id,
            'name' => 'Sync Squad',
        ]);

        TeamMember::create(['team_id' => $team->id, 'user_id' => $captain->id, 'status' => 'accepted']);
        for ($i = 1; $i <= 4; $i++) {
            $member = User::create([
                'name' => "Member Sync {$i}",
                'nickname' => "sync_m_{$i}",
                'email' => "sync_m_{$i}@esports.test",
                'password' => 'password123',
                'role' => 'user',
            ]);
            TeamMember::create(['team_id' => $team->id, 'user_id' => $member->id, 'status' => 'accepted']);
        }

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'status_code' => '200',
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
                'payment_type' => 'qris',
                'transaction_id' => 'trx-qris-sync-555',
            ], 200),
        ]);

        $this->actingAs($captain);
        $this->post(route('user.registrations.store', $paidTournament), ['wave_number' => 3]);

        $payment = Payment::where('team_id', $team->id)->firstOrFail();

        $this->post(route('user.payments.sync', $payment))
            ->assertRedirect(route('user.payments.show', $payment))
            ->assertSessionHas('success');

        $payment->refresh();
        $this->assertSame('paid', $payment->status);
        $this->assertSame('qris', $payment->payment_method);
        $this->assertSame('trx-qris-sync-555', $payment->sandbox_reference);
    }

    public function test_sync_falls_back_to_snap_status_api_when_core_api_returns_403_access_denied(): void
    {
        $mlbb = Game::where('name', 'Mobile Legends: Bang Bang')->firstOrFail();
        $paidTournament = Tournament::where('event_type', 'paid')->where('status', 'open')->firstOrFail();

        $captain = User::create([
            'name' => 'Kapten Fallback',
            'nickname' => 'cap_fallback',
            'email' => 'cap_fallback@esports.test',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $team = Team::create([
            'game_id' => $mlbb->id,
            'captain_id' => $captain->id,
            'name' => 'Fallback Squad',
        ]);

        TeamMember::create(['team_id' => $team->id, 'user_id' => $captain->id, 'status' => 'accepted']);
        for ($i = 1; $i <= 4; $i++) {
            $member = User::create([
                'name' => "Member FB {$i}",
                'nickname' => "fb_m_{$i}",
                'email' => "fb_m_{$i}@esports.test",
                'password' => 'password123',
                'role' => 'user',
            ]);
            TeamMember::create(['team_id' => $team->id, 'user_id' => $member->id, 'status' => 'accepted']);
        }

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-fb-403',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-fb-403',
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'error' => 'Access denied',
            ], 403),
            'https://app.sandbox.midtrans.com/snap/v1/transactions/snap-token-fb-403/status' => Http::sequence()
                ->push(['error_messages' => ['Payment has not been made']], 201)
                ->push([
                    'status_code' => '200',
                    'transaction_status' => 'settlement',
                    'fraud_status' => 'accept',
                    'payment_type' => 'qris',
                    'transaction_id' => 'trx-snap-fb-200',
                ], 200),
        ]);

        $this->actingAs($captain);
        $this->post(route('user.registrations.store', $paidTournament), ['wave_number' => 4]);

        $payment = Payment::where('team_id', $team->id)->firstOrFail();

        $this->post(route('user.payments.checkout', $payment))
            ->assertRedirect(route('user.payments.show', $payment));

        // 1st sync: Core API 403 -> Snap Status says payment has not been made yet
        $this->post(route('user.payments.sync', $payment))
            ->assertRedirect(route('user.payments.show', $payment))
            ->assertSessionHas('error');
        $this->assertSame('pending', $payment->fresh()->status);

        // 2nd sync: Core API 403 -> Snap Status returns settlement -> payment becomes paid
        $this->post(route('user.payments.sync', $payment))
            ->assertRedirect(route('user.payments.show', $payment))
            ->assertSessionHas('success');

        $payment->refresh();
        $this->assertSame('paid', $payment->status);
        $this->assertSame('qris', $payment->payment_method);
        $this->assertSame('trx-snap-fb-200', $payment->sandbox_reference);
    }
}
