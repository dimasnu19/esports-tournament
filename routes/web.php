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

// Halaman Publik (Landing Page)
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

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/tournaments', [TournamentController::class, 'index'])->name('tournaments');
Route::get('/tournaments/{id}', [TournamentController::class, 'show'])->name('tournaments.show');
Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
Route::get('/results', [ResultController::class, 'index'])->name('results');
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
Route::get('/pemain/{identifier}', [HistoryController::class, 'player'])->name('player.history');

Route::post('/payments/midtrans/notification', [MidtransWebhookController::class, 'handle'])
    ->name('payments.midtrans.notification');

// Autentikasi (Login, Register, Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'check.blacklist'])->group(function () {
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('history');

    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    })->name('dashboard');
});

// Panel Peserta (Role: user)
Route::middleware(['auth', 'check.blacklist', 'role:user'])
    ->prefix('peserta')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [UserProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [UserProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profil', [UserProfileController::class, 'destroy'])->name('profile.destroy');

        Route::get('/tim', [UserTeamController::class, 'index'])->name('teams.index');
        Route::get('/tim/buat', [UserTeamController::class, 'create'])->name('teams.create');
        Route::post('/tim', [UserTeamController::class, 'store'])->name('teams.store');
        Route::get('/tim/{team}', [UserTeamController::class, 'show'])->name('teams.show');
        Route::put('/tim/{team}', [UserTeamController::class, 'update'])->name('teams.update');
        Route::patch('/tim/{team}/transfer-captain', [UserTeamController::class, 'transferCaptain'])->name('teams.transfer-captain');
        Route::post('/tim/{team}/invite', [UserTeamController::class, 'inviteMember'])->name('teams.invite');
        Route::patch('/undangan/{member}/respond', [UserTeamController::class, 'respondInvitation'])->name('teams.respond');
        Route::delete('/tim/{team}/anggota/{member}', [UserTeamController::class, 'removeMember'])->name('teams.remove-member');
        Route::delete('/tim/{team}', [UserTeamController::class, 'destroy'])->name('teams.destroy');

        Route::get('/turnamen', [UserTournamentController::class, 'index'])->name('tournaments.index');
        Route::get('/pendaftaran', [UserRegistrationController::class, 'index'])->name('registrations.index');
        Route::post('/turnamen/{tournament}/daftar', [UserRegistrationController::class, 'store'])->name('registrations.store');

        // Midtrans Sandbox Payment Gateway (Peserta)
        Route::get('/pembayaran', [UserPaymentController::class, 'index'])->name('payments.index');
        Route::get('/pembayaran/{payment}', [UserPaymentController::class, 'show'])->name('payments.show');
        Route::post('/pembayaran/{payment}/checkout', [UserPaymentController::class, 'checkout'])->name('payments.checkout');
        Route::post('/pembayaran/{payment}/sync', [UserPaymentController::class, 'syncStatus'])->name('payments.sync');
    });

// Panel Admin / Panitia
Route::middleware(['auth', 'check.blacklist', 'role:admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/admin/profil', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/admin/profil', [AdminProfileController::class, 'update'])->name('profile.update');

        // Manajemen Artikel
        Route::resource('admin/articles', AdminArticleController::class)
            ->names('articles');

        // Manajemen Game
        Route::resource('admin/games', AdminGameController::class)
            ->except(['show'])
            ->names('games');

        // Manajemen Turnamen
        Route::resource('admin/tournaments', AdminTournamentController::class)
            ->names('tournaments');
        Route::patch('/admin/tournaments/{tournament}/status', [AdminTournamentController::class, 'updateStatus'])
            ->name('tournaments.status');
        Route::patch('/admin/tournaments/{tournament}/toggle-bracket', [AdminTournamentController::class, 'toggleBracketPublish'])
            ->name('tournaments.toggle-bracket');

        // Evaluasi Tim & Blacklist
        Route::get('/admin/teams', [AdminTeamController::class, 'index'])->name('teams.index');
        Route::get('/admin/teams/event/{tournament}', [AdminTeamController::class, 'byTournament'])
            ->name('teams.tournament');
        Route::post('/admin/teams/event/{tournament}/team/{team}/blacklist', [AdminTeamController::class, 'blacklistForEvent'])
            ->name('teams.event.blacklist');
        Route::delete('/admin/teams/event/{tournament}/team/{team}/blacklist', [AdminTeamController::class, 'unblacklistForEvent'])
            ->name('teams.event.unblacklist');
        Route::patch('/admin/teams/{team}/blacklist', [AdminTeamController::class, 'toggleTeamBlacklist'])
            ->name('teams.blacklist');
        Route::patch('/admin/users/{user}/blacklist', [AdminTeamController::class, 'toggleUserBlacklist'])
            ->name('users.blacklist');

        // Pendaftaran Event (Per Event -> Tim -> Roster Partisipan)
        Route::get('/admin/registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
        Route::get('/admin/registrations/event/{tournament}', [AdminRegistrationController::class, 'byTournament'])
            ->name('registrations.tournament');
        Route::get('/admin/registrations/{registration}', [AdminRegistrationController::class, 'show'])
            ->name('registrations.show');
        Route::patch('/admin/registrations/{registration}/approve', [AdminRegistrationController::class, 'approve'])
            ->name('registrations.approve');
        Route::patch('/admin/registrations/{registration}/reject', [AdminRegistrationController::class, 'reject'])
            ->name('registrations.reject');
        Route::patch('/admin/registrations/{registration}/disqualify', [AdminRegistrationController::class, 'disqualify'])
            ->name('registrations.disqualify');
        Route::patch('/admin/registrations/{registration}/reject-or-dq', [AdminRegistrationController::class, 'rejectOrDisqualify'])
            ->name('registrations.reject-or-dq');
        Route::delete('/admin/registrations/{registration}', [AdminRegistrationController::class, 'destroy'])
            ->name('registrations.destroy');

        // Manajemen Pembayaran Midtrans
        Route::get('/admin/payments', [AdminPaymentController::class, 'index'])
            ->name('payments.index');
        Route::post('/admin/payments/{payment}/sync', [AdminPaymentController::class, 'syncStatus'])
            ->name('payments.sync');

        // Manajemen Bracket
        Route::get('/admin/brackets/{tournament?}', [AdminBracketController::class, 'show'])->name('brackets.show');
        Route::post('/admin/brackets/{tournament}/generate', [AdminBracketController::class, 'generate'])
            ->name('brackets.generate');
        Route::post('/admin/brackets/{tournament}/generate-waves', [AdminBracketController::class, 'generateWaves'])
            ->name('brackets.generate-waves');
        Route::post('/admin/brackets/{tournament}/generate-playoff', [AdminBracketController::class, 'generatePlayoff'])
            ->name('brackets.generate-playoff');
        Route::patch('/admin/brackets/{tournament}/publish', [AdminBracketController::class, 'togglePublish'])
            ->name('brackets.publish');

        // Jadwal & Input Skor Pertandingan
        Route::get('/admin/matches', [AdminMatchController::class, 'index'])->name('matches.index');
        Route::patch('/admin/matches/{match}/schedule', [AdminMatchController::class, 'updateSchedule'])
            ->name('matches.schedule');
        Route::get('/admin/matches/results', [AdminMatchController::class, 'results'])->name('matches.results');
        Route::patch('/admin/matches/{match}/score', [AdminMatchController::class, 'updateScore'])
            ->name('matches.score');

        // Thumbnail Jadwal Pertandingan Wave & Playoff
        Route::get('/admin/schedule-thumbnails', [AdminScheduleThumbnailController::class, 'index'])
            ->name('schedule-thumbnails.index');
        Route::put('/admin/schedule-thumbnails/phase/{phaseKey}', [AdminScheduleThumbnailController::class, 'updatePhase'])
            ->name('schedule-thumbnails.phase.update');
        Route::put('/admin/schedule-thumbnails/match/{match}', [AdminScheduleThumbnailController::class, 'updateMatch'])
            ->name('schedule-thumbnails.match.update');
    });
