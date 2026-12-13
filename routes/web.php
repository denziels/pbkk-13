<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController; // <-- Tambahkan baris ini

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return 'Halo, bro';
});

// Tambahkan rute baru ini:
Route::get('/halo-juga', [SiteController::class, 'haloJuga']);