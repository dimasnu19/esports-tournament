<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained('games')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('registration_deadline');
            $table->integer('min_teams')->default(4);
            $table->integer('max_teams');
            $table->text('prize_info')->nullable();
            $table->enum('status', ['draft', 'open', 'closed', 'ongoing', 'completed'])->default('draft');
            $table->boolean('is_bracket_published')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
