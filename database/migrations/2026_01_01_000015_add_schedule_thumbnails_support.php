<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('matches', 'thumbnail')) {
            Schema::table('matches', function (Blueprint $table) {
                $table->string('thumbnail')->nullable()->after('scheduled_at');
            });
        }

        if (!Schema::hasTable('schedule_thumbnails')) {
            Schema::create('schedule_thumbnails', function (Blueprint $table) {
                $table->id();
                $table->string('phase_key')->unique();
                $table->string('label');
                $table->string('thumbnail')->nullable();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_thumbnails');

        if (Schema::hasColumn('matches', 'thumbnail')) {
            Schema::table('matches', function (Blueprint $table) {
                $table->dropColumn('thumbnail');
            });
        }
    }
};
