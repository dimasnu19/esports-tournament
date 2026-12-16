<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\BracketController as AdminBracketController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\MatchController as AdminMatchController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\ScheduleThumbnailController as AdminScheduleThumbnailController;
use App\Http\Controllers\Admin\TeamController as AdminTeamController;
use App\Http\Controllers\Admin\TournamentController as AdminTournamentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Landing\ArticleController;
use App\Http\Controllers\Landing\HistoryController;
use App\Http\Controllers\Landing\HomeController;
use App\Http\Controllers\Landing\LeaderboardController;
use App\Http\Controllers\Landing\ResultController;
use App\Http\Controllers\Landing\ScheduleController;
use App\Http\Controllers\Landing\TournamentController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\PaymentController as UserPaymentController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\RegistrationController as UserRegistrationController;
use App\Http\Controllers\User\TeamController as UserTeamController;
use App\Http\Controllers\User\TournamentController as UserTournamentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Media Publik & Webhook Payment Gateway
|--------------------------------------------------------------------------
*/
Route::get('/media/{path}', function (string $path) {
    $path = ltrim(str_replace('\\', '/', $path), '/');

    if ($path === '' || str_contains($path, '..')) {
        abort(404);
    }

    $disk = Storage::disk('public');
    if (!$disk->exists($path)) {
        abort(404);
    }

    return response($disk->get($path), 200, [
        'Content-Type' => $disk->mimeType($path) ?: 'application/octet-stream',
        'Cache-Control' => 'public, max-age=3600',
    ]);
})->where('path', '.+')->name('public.media');

Route::post('/payments/midtrans/notification', [MidtransWebhookController::class, 'handle'])
    ->name('payments.midtrans.notification');

/*
|--------------------------------------------------------------------------
| Halaman Publik (Landing Page)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
Route::get('/results', [ResultController::class, 'index'])->name('results');
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
Route::get('/pemain/{identifier}', [HistoryController::class, 'player'])->name('player.history');

Route::controller(ArticleController::class)->prefix('articles')->group(function () {
    Route::get('/', 'index')->name('articles');
    Route::get('/{slug}', 'show')->name('articles.show');
});

Route::controller(TournamentController::class)->prefix('tournaments')->group(function () {
    Route::get('/', 'index')->name('tournaments');
    Route::get('/{id}', 'show')->name('tournaments.show');
});

/*
|--------------------------------------------------------------------------
| Autentikasi & Pengalihan Dashboard
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.attempt');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'check.blacklist'])->group(function () {
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('history');

    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    })->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Panel Peserta (Role: user)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.blacklist', 'role:user'])
    ->prefix('peserta')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        // Profil & Akun Peserta
        Route::controller(UserProfileController::class)->prefix('profil')->name('profile.')->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
            Route::delete('/', 'destroy')->name('destroy');
        });

        // Manajemen Tim & Undangan Anggota
        Route::controller(UserTeamController::class)->name('teams.')->group(function () {
            Route::get('/tim', 'index')->name('index');
            Route::get('/tim/buat', 'create')->name('create');
            Route::post('/tim', 'store')->name('store');
            Route::get('/tim/{team}', 'show')->name('show');
            Route::put('/tim/{team}', 'update')->name('update');
            Route::patch('/tim/{team}/transfer-captain', 'transferCaptain')->name('transfer-captain');
            Route::post('/tim/{team}/invite', 'inviteMember')->name('invite');
            Route::patch('/undangan/{member}/respond', 'respondInvitation')->name('respond');
            Route::delete('/tim/{team}/anggota/{member}', 'removeMember')->name('remove-member');
            Route::delete('/tim/{team}', 'destroy')->name('destroy');
        });

        // Turnamen & Pendaftaran Tim
        Route::get('/turnamen', [UserTournamentController::class, 'index'])->name('tournaments.index');
        Route::get('/pendaftaran', [UserRegistrationController::class, 'index'])->name('registrations.index');
        Route::post('/turnamen/{tournament}/daftar', [UserRegistrationController::class, 'store'])->name('registrations.store');

        // Pembayaran Midtrans (Peserta)
        Route::controller(UserPaymentController::class)->prefix('pembayaran')->name('payments.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{payment}', 'show')->name('show');
            Route::post('/{payment}/checkout', 'checkout')->name('checkout');
            Route::post('/{payment}/sync', 'syncStatus')->name('sync');
        });
    });

/*
|--------------------------------------------------------------------------
| Panel Admin / Panitia (Role: admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.blacklist', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Profil Admin
        Route::controller(AdminProfileController::class)->prefix('profil')->name('profile.')->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
        });

        // Master Data & Konten
        Route::resource('articles', AdminArticleController::class)->names('articles');
        Route::resource('games', AdminGameController::class)->except(['show'])->names('games');

        Route::resource('tournaments', AdminTournamentController::class)->names('tournaments');
        Route::controller(AdminTournamentController::class)->prefix('tournaments/{tournament}')->name('tournaments.')->group(function () {
            Route::patch('/status', 'updateStatus')->name('status');
            Route::patch('/toggle-bracket', 'toggleBracketPublish')->name('toggle-bracket');
        });

        // Tim & Blacklist Berbasis Event
        Route::controller(AdminTeamController::class)->group(function () {
            Route::get('/teams', 'index')->name('teams.index');
            Route::get('/teams/event/{tournament}', 'byTournament')->name('teams.tournament');
            Route::post('/teams/event/{tournament}/team/{team}/blacklist', 'blacklistForEvent')->name('teams.event.blacklist');
            Route::delete('/teams/event/{tournament}/team/{team}/blacklist', 'unblacklistForEvent')->name('teams.event.unblacklist');
            Route::patch('/teams/{team}/blacklist', 'toggleTeamBlacklist')->name('teams.blacklist');
            Route::patch('/users/{user}/blacklist', 'toggleUserBlacklist')->name('users.blacklist');
        });

        // Pendaftaran Event (Event -> Tim -> Partisipan)
        Route::controller(AdminRegistrationController::class)->prefix('registrations')->name('registrations.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/event/{tournament}', 'byTournament')->name('tournament');
            Route::get('/{registration}', 'show')->name('show');
            Route::patch('/{registration}/approve', 'approve')->name('approve');
            Route::patch('/{registration}/reject', 'reject')->name('reject');
            Route::patch('/{registration}/disqualify', 'disqualify')->name('disqualify');
            Route::patch('/{registration}/reject-or-dq', 'rejectOrDisqualify')->name('reject-or-dq');
            Route::delete('/{registration}', 'destroy')->name('destroy');
        });

        // Manajemen Pembayaran
        Route::controller(AdminPaymentController::class)->prefix('payments')->name('payments.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/{payment}/sync', 'syncStatus')->name('sync');
        });

        // Manajemen Bracket
        Route::controller(AdminBracketController::class)->prefix('brackets')->name('brackets.')->group(function () {
            Route::get('/{tournament?}', 'show')->name('show');
            Route::post('/{tournament}/generate', 'generate')->name('generate');
            Route::post('/{tournament}/generate-waves', 'generateWaves')->name('generate-waves');
            Route::post('/{tournament}/generate-playoff', 'generatePlayoff')->name('generate-playoff');
            Route::patch('/{tournament}/publish', 'togglePublish')->name('publish');
        });

        // Jadwal & Input Skor Pertandingan
        Route::controller(AdminMatchController::class)->prefix('matches')->name('matches.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::patch('/{match}/schedule', 'updateSchedule')->name('schedule');
            Route::get('/results', 'results')->name('results');
            Route::patch('/{match}/score', 'updateScore')->name('score');
        });

        // Thumbnail Jadwal Wave & Playoff
        Route::controller(AdminScheduleThumbnailController::class)->prefix('schedule-thumbnails')->name('schedule-thumbnails.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/phase/{phaseKey}', 'updatePhase')->name('phase.update');
            Route::put('/match/{match}', 'updateMatch')->name('match.update');
        });
    });
