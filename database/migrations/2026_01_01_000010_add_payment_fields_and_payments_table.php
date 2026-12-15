<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tournaments')) {
            Schema::table('tournaments', function (Blueprint $table) {
                if (!Schema::hasColumn('tournaments', 'event_type')) {
                    $table->string('event_type', 20)->default('free')->after('prize_info');
                }
                if (!Schema::hasColumn('tournaments', 'registration_fee')) {
                    $table->unsignedInteger('registration_fee')->default(0)->after('event_type');
                }
            });
        }

        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('registration_id')->unique()->constrained('registrations')->cascadeOnDelete();
                $table->foreignId('tournament_id')->constrained('tournaments')->cascadeOnDelete();
                $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('invoice_code')->unique();
                $table->string('payment_gateway', 50)->default('midtrans_sandbox');
                $table->string('payment_method', 50)->nullable();
                $table->unsignedInteger('amount')->default(0);
                $table->string('status', 30)->default('unpaid'); // unpaid, pending, paid, failed, expired
                $table->string('va_number')->nullable();
                $table->string('sandbox_reference')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamp('expired_at')->nullable();
                $table->json('payload')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');

        if (Schema::hasTable('tournaments')) {
            Schema::table('tournaments', function (Blueprint $table) {
                if (Schema::hasColumn('tournaments', 'registration_fee')) {
                    $table->dropColumn('registration_fee');
                }
                if (Schema::hasColumn('tournaments', 'event_type')) {
                    $table->dropColumn('event_type');
                }
            });
        }
    }
};
