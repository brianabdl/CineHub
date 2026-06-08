<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WatchlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

Route::get('/people/{person}', [PersonController::class, 'show'])->name('people.show');

Route::middleware('auth')->group(function () {
    Route::post('/movies/{movie}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/movies/{movie}/watchlist', [WatchlistController::class, 'toggle'])->name('watchlist.toggle');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // The user's CineHub account hub (watchlist + reviews). Keeps the
    // "dashboard" route name for backwards compatibility with the starter kit.
    Route::get('dashboard', [AccountController::class, 'index'])->name('dashboard');
});

require __DIR__.'/settings.php';
