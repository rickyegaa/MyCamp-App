<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeralatanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('peralatan.index');
});

Route::resource('kategori', KategoriController::class)->except('show');
Route::resource('peralatan', PeralatanController::class)->except('show');