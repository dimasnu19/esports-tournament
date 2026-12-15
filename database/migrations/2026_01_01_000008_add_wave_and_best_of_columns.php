<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            if (!Schema::hasColumn('tournaments', 'playoff_date')) {
                $table->date('playoff_date')->nullable()->after('start_date');
            }
        });

        Schema::table('registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('registrations', 'wave_number')) {
                $table->unsignedTinyInteger('wave_number')->nullable()->after('team_id');
            }
        });

        Schema::table('matches', function (Blueprint $table) {
            if (!Schema::hasColumn('matches', 'stage')) {
                $table->enum('stage', ['wave', 'playoff'])->default('playoff')->after('tournament_id');
            }
            if (!Schema::hasColumn('matches', 'wave_number')) {
                $table->unsignedTinyInteger('wave_number')->nullable()->after('stage');
            }
            if (!Schema::hasColumn('matches', 'best_of')) {
                $table->unsignedTinyInteger('best_of')->nullable()->after('wave_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $cols = array_filter(['stage', 'wave_number', 'best_of'], fn ($c) => Schema::hasColumn('matches', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('registrations', function (Blueprint $table) {
            if (Schema::hasColumn('registrations', 'wave_number')) {
                $table->dropColumn('wave_number');
            }
        });

        Schema::table('tournaments', function (Blueprint $table) {
            if (Schema::hasColumn('tournaments', 'playoff_date')) {
                $table->dropColumn('playoff_date');
            }
        });
    }
};
