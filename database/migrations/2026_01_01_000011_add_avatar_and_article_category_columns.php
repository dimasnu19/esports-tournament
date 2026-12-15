<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('avatar')->nullable()->after('nickname');
            });
        }

        if (Schema::hasTable('articles')) {
            Schema::table('articles', function (Blueprint $table) {
                if (!Schema::hasColumn('articles', 'category')) {
                    $table->string('category', 30)->default('news')->after('slug'); // news, role, sponsor
                }
                if (!Schema::hasColumn('articles', 'badge_label')) {
                    $table->string('badge_label', 120)->nullable()->after('category');
                }
                if (!Schema::hasColumn('articles', 'cta_text')) {
                    $table->string('cta_text', 180)->nullable()->after('badge_label');
                }
                if (!Schema::hasColumn('articles', 'external_url')) {
                    $table->string('external_url', 255)->nullable()->after('cta_text');
                }
                if (!Schema::hasColumn('articles', 'meta_key')) {
                    $table->string('meta_key', 60)->nullable()->after('external_url');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('avatar');
            });
        }

        if (Schema::hasTable('articles')) {
            Schema::table('articles', function (Blueprint $table) {
                foreach (['meta_key', 'external_url', 'cta_text', 'badge_label', 'category'] as $col) {
                    if (Schema::hasColumn('articles', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
