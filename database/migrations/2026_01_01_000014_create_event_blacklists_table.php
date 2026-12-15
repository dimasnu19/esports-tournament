<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_blacklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained('tournaments')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('severity_level', ['ringan', 'sedang', 'berat'])->default('ringan');
            $table->text('complaint_report');
            $table->text('warning_message');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['tournament_id', 'user_id', 'is_active']);
            $table->index(['tournament_id', 'team_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_blacklists');
    }
};
