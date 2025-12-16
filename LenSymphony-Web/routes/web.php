<?php

use App\Http\Controllers\ArrangementController;
use App\Http\Controllers\Auth\ProfilController;
use App\Http\Controllers\PartitionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

Route::get('/', [PartitionController::class, 'index'])->name('home');

Route::get('/', [PartitionController::class, 'home'])->name('home');

Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions.index');
Route::get('/arrangements/{arrangement}', [ArrangementController::class, 'show'])
    ->name('arrangements.show');

Route::view('/contact', 'contact')->name('contact');

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'username' => 'required|string|max:255|unique:users',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|confirmed|min:8',
    ]);

    $user = User::create([
        'username' => $validated['username'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'utilisateur',
    ]);

    Auth::login($user);
    return redirect('/');

})->name('register.submit');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'email' => 'Les identifiants ne correspondent pas.',
    ])->onlyInput('email');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/partitions/{partition}/arrangements/create', [ArrangementController::class, 'create'])
        ->name('arrangements.create');

    Route::post('/arrangements', [ArrangementController::class, 'store'])
        ->name('arrangements.store');

    Route::get('/arrangements/{arrangement}/edit', [ArrangementController::class, 'edit'])
        ->name('arrangements.edit');

    Route::put('/arrangements/{arrangement}', [ArrangementController::class, 'update'])
        ->name('arrangements.update');

    Route::delete('/arrangements/{arrangement}', [ArrangementController::class, 'destroy'])
        ->name('arrangements.destroy');

    Route::get('/partitions/create', [PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');
    Route::get('/partitions/{partition}', [PartitionController::class, 'show'])->name('partitions.show');
    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])->name('partitions.edit');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update');
    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy');

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil/update-info', [ProfilController::class, 'updateProfil'])->name('profil.update-info');
    Route::put('/profil/update-password', [ProfilController::class, 'updatePassword'])->name('profil.update-password');
    Route::delete('/profil/destroy', [ProfilController::class, 'destroy'])->name('profil.destroy');
});
