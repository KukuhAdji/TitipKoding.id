<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:120,1')->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('landing');
    Route::get('/sitemap.xml', [LandingController::class, 'sitemap'])->name('sitemap');
});
