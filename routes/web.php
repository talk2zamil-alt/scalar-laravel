<?php

use App\Http\Controllers\Admin\OverviewController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PriceController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home']);
Route::get('/services', [PageController::class, 'services']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/work', [PageController::class, 'work']);
Route::get('/work/{slug}', [PageController::class, 'post']);
Route::get('/sitemap.xml', [PageController::class, 'sitemap']);

// Logging in. Only 5 tries a minute, so nobody can guess the password.
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');

// The dashboard. "auth" sends everyone who is not logged in to /login.
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', OverviewController::class);
    Route::resource('services', ServiceController::class)->except('show');
    Route::resource('services.prices', PriceController::class)->shallow()->except(['index', 'show']);
    Route::resource('posts', PostController::class)->except('show');
});