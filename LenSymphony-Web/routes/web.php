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

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::resource('partitions', PartitionController::class);
