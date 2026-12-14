<?php

use App\Http\Controllers\AsetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/asets', [AsetController::class, 'index'])->name('asets.index');
    Route::post('/asets', [AsetController::class, 'store'])->name('asets.store');
    Route::put('/asets/{aset}', [AsetController::class, 'update'])->name('asets.update');
    Route::delete('/asets/{aset}', [AsetController::class, 'destroy'])->name('asets.destroy');

    Route::get('/kategoris', [KategoriController::class, 'index'])->name('kategoris.index');
    Route::post('/kategoris', [KategoriController::class, 'store'])->name('kategoris.store');
    Route::delete('/kategoris/{kategori}', [KategoriController::class, 'destroy'])->name('kategoris.destroy');

    Route::get('/laporan', [AsetController::class, 'laporan'])->name('asets.laporan');
});