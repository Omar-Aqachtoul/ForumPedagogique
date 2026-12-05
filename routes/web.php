<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::middleware('auth')->prefix('forum')->name('forum.')->group(function () {
    Route::get('/', \App\Livewire\ThreadList::class)->name('index');
    Route::get('/sujets/creer', \App\Livewire\ThreadCreate::class)->name('threads.create');
    Route::get('/sujets/{thread}', \App\Livewire\ThreadShow::class)->name('threads.show');
});

Route::middleware('auth')->get('/forum/signalements', \App\Livewire\ReportList::class)->name('forum.reports');

Route::middleware('auth')->prefix('forum/admin')->name('forum.admin.')->group(function () {
    Route::get('/modules', \App\Livewire\AdminModules::class)->name('modules');
    Route::get('/utilisateurs', \App\Livewire\AdminUsers::class)->name('users');
});
