<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect()->route('login');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'home'])->name('home');
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
    
    Route::resource('habits', App\Http\Controllers\HabitController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::post('habits/{habit}/log', [App\Http\Controllers\HabitController::class, 'log'])->name('habits.log');
    
    Route::prefix('journals')->name('journals.')->group(function () {
        Route::get('/', [App\Http\Controllers\JournalController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\JournalController::class, 'store'])->name('store');
    });
});
