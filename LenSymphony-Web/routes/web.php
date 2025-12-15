<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $partitions = [
        (object) ['id' => 1, 'title' => 'Ghostbusters', 'composer' => 'Ray Parker, Jr.', 'genre' => 'Pop'],
        (object) ['id' => 2, 'title' => 'Take My Breath', 'composer' => 'The Weeknd', 'genre' => 'R&B'],
        (object) ['id' => 3, 'title' => 'This is Halloween', 'composer' => 'Marilyn Manson', 'genre' => 'Rock'],
    ];

    return view('welcome', ['partitions' => $partitions]);
});

Route::view('/about', 'about');
Route::view('/contact', 'contact');

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
