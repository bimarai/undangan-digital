<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvitationController; // Sesuaikan dengan nama controller kamu

Route::get('/', function () {
    return view('welcome');
});

// Rute menggunakan controller
Route::get('/romeo-juliet', [InvitationController::class, 'index']);

// Atau jika rute memerlukan nama tamu/slug (contoh: /romeo-juliet/budi)
Route::get('/romeo-juliet/{slug?}', [InvitationController::class, 'show']);