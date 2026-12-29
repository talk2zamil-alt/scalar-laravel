<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home']);
Route::get('/services', [PageController::class, 'services']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/work', [PageController::class, 'work']);
Route::get('/work/{slug}', [PageController::class, 'post']);
Route::get('/sitemap.xml', [PageController::class, 'sitemap']);