<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified', 'role:admin,editor'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
    Route::inertia('manage_article', 'manage_article')->name('manage_article');
});

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::inertia('admin', 'admin')->name('admin');
});

require __DIR__.'/settings.php';
