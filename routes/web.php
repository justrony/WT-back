<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    Route::get('WindConfig', function () {
        return Inertia::render('WindConfig');
    })->name('wind-config');

    Route::get('EquipamentoConfig', function () {
        return Inertia::render('EquipamentoConfig');
    })->name('equipamento-config');

    // Route::get('ChatBot', function () {
    //     return Inertia::render('ChatBot');
    // })->name('chat-bot');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
