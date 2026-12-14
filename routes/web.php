<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Landing\ArticleController;
use App\Http\Controllers\Landing\HistoryController;
use App\Http\Controllers\Landing\HomeController;
use App\Http\Controllers\Landing\LeaderboardController;
use App\Http\Controllers\Landing\ResultController;
use App\Http\Controllers\Landing\ScheduleController;
use App\Http\Controllers\Landing\TournamentController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Landing Page)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/tournaments', [TournamentController::class, 'index'])->name('tournaments');
Route::get('/tournaments/{id}', [TournamentController::class, 'show'])->name('tournaments.show');
Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
Route::get('/results', [ResultController::class, 'index'])->name('results');
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
Route::get('/pemain/{identifier}', [HistoryController::class, 'player'])->name('player.history');

// Autentikasi (Login, Register, Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('history');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
