<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('landing.layouts.header', function ($view) {
            $activeTournamentsCount = 0;
            try {
                if (Schema::hasTable('tournaments')) {
                    $activeTournamentsCount = DB::table('tournaments')
                        ->whereIn('status', ['open', 'ongoing'])
                        ->count();
                }
            } catch (\Throwable $e) {
                $activeTournamentsCount = 0;
            }

            $view->with('activeTournamentsCount', str_pad((string) $activeTournamentsCount, 2, '0', STR_PAD_LEFT));
        });
    }
}
