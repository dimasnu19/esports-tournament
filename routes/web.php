<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\BracketController as AdminBracketController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\MatchController as AdminMatchController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\TeamController as AdminTeamController;
use App\Http\Controllers\Admin\TournamentController as AdminTournamentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Redirect dashboard umum sesuai role
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');
})->middleware(['auth', 'check.blacklist'])->name('dashboard');

// Panel Admin / Panitia
Route::middleware(['auth', 'check.blacklist', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Manajemen Artikel
        Route::resource('articles', AdminArticleController::class)->except(['show']);

        // Manajemen Game
        Route::resource('games', AdminGameController::class)->except(['show']);

        // Manajemen Turnamen
        Route::resource('tournaments', AdminTournamentController::class);
        Route::patch('tournaments/{tournament}/status', [AdminTournamentController::class, 'updateStatus'])
            ->name('tournaments.status');
        Route::patch('tournaments/{tournament}/toggle-bracket', [AdminTournamentController::class, 'toggleBracketPublish'])
            ->name('tournaments.toggle-bracket');

        // Evaluasi Tim & Blacklist
        Route::get('teams', [AdminTeamController::class, 'index'])->name('teams.index');
        Route::patch('teams/{team}/blacklist', [AdminTeamController::class, 'toggleTeamBlacklist'])
            ->name('teams.blacklist');
        Route::patch('users/{user}/blacklist', [AdminTeamController::class, 'toggleUserBlacklist'])
            ->name('users.blacklist');

        // Verifikasi Pendaftaran & Diskualifikasi
        Route::get('registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
        Route::patch('registrations/{registration}/approve', [AdminRegistrationController::class, 'approve'])
            ->name('registrations.approve');
        Route::patch('registrations/{registration}/reject', [AdminRegistrationController::class, 'reject'])
            ->name('registrations.reject');
        Route::patch('registrations/{registration}/disqualify', [AdminRegistrationController::class, 'disqualify'])
            ->name('registrations.disqualify');

        // Manajemen Bracket
        Route::get('brackets/{tournament?}', [AdminBracketController::class, 'show'])->name('brackets.show');
        Route::post('brackets/{tournament}/generate', [AdminBracketController::class, 'generate'])
            ->name('brackets.generate');
        Route::patch('brackets/{tournament}/publish', [AdminBracketController::class, 'togglePublish'])
            ->name('brackets.publish');

        // Jadwal & Input Skor Pertandingan
        Route::get('matches', [AdminMatchController::class, 'index'])->name('matches.index');
        Route::patch('matches/{match}/schedule', [AdminMatchController::class, 'updateSchedule'])
            ->name('matches.schedule');
        Route::get('matches/results', [AdminMatchController::class, 'results'])->name('matches.results');
        Route::patch('matches/{match}/score', [AdminMatchController::class, 'updateScore'])
            ->name('matches.score');
    });
