<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;
Route::get('/', [PartitionController::class, 'index'])->name('home');

Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions.index');
Route::get('/partitions/{partition}', [PartitionController::class, 'show'])
    ->name('partitions.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/partitions/create', [PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');

    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])->name('partitions.edit');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update');

    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.updatePassword');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
});

