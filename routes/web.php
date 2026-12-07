<?php

use App\Support\Plans;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('voxdoc.home', ['plans' => Plans::all()]))->name('home');

// Breeze redirige vers « dashboard » après connexion : on envoie vers les commandes.
Route::get('/dashboard', fn () => redirect()->route('orders.index'))->middleware(['auth'])->name('dashboard');

if (file_exists(__DIR__ . '/auth.php')) {
    require __DIR__ . '/auth.php';
}
require __DIR__ . '/voxdoc.php';
