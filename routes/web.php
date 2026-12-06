<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth', 'master'])->group(function () {
    Route::get('master', fn () => Inertia::render('master/dashboard'))
        ->name('master.dashboard');
});

require __DIR__.'/settings.php';
