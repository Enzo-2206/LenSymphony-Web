<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ProfilController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

Route::get('/', function () {
    $partitions = [
        (object) ['id' => 1, 'title' => 'Ghostbusters', 'composer' => 'Ray Parker, Jr.', 'genre' => 'Pop'],
        (object) ['id' => 2, 'title' => 'Take My Breath', 'composer' => 'The Weeknd', 'genre' => 'R&B'],
        (object) ['id' => 3, 'title' => 'This is Halloween', 'composer' => 'Marilyn Manson', 'genre' => 'Rock'],
    ];

    return view('welcome', ['partitions' => $partitions]);
});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.updatePassword');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
});

