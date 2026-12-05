<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\PenyewaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('penyewa.index')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin,kasir'])->group(function () {
    Route::resource('penyewa', PenyewaController::class)->except(['show']);
    Route::get('/penyewaan/{id}/cetak', [PenyewaanController::class, 'cetak'])->name('penyewaan.cetak');
    Route::resource('penyewaan', PenyewaanController::class)->only(['index', 'store', 'destroy']);
    Route::get('/pengembalian/{id}/cetak', [PengembalianController::class, 'cetak'])->name('pengembalian.cetak');
    Route::resource('pengembalian', PengembalianController::class)->only(['index', 'store', 'destroy']);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('akun', AkunController::class)->except(['show']);
});