<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventPortfolioController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/music-talent', [PageController::class, 'musicTalent'])->name('music-talent');
Route::get('/events-lifestyle', [PageController::class, 'eventsLifestyle'])->name('events-lifestyle');
Route::get('/events/ctid-cyprus', [PageController::class, 'ctidPortfolio'])->name('events.ctid');
Route::get('/events/{slug}', EventPortfolioController::class)
    ->whereIn('slug', [
        'burna-boy-blast-2013',
        'dj-jam-jam-pulse-club-2013',
        'mega-glow-cyprus-2013',
        'davido-live-cyprus-2015',
        'rnb-hip-hop-night-2015-2017',
    ])
    ->name('events.show');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
