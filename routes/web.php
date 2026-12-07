<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\SlotParkirController;
use App\Models\SlotParkir;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'slotTersedia' => SlotParkir::where('status', 'tersedia')->count(),
    ]);
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/slot-parkir', [SlotParkirController::class, 'index'])->name('slot-parkir');
    Route::resource('reservasi', ReservasiController::class);

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
