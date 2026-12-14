<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\TransaksiPeminjamanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/peralatan', [PeralatanController::class, 'index'])->name('peralatan.index');
    Route::get('/transaksi/cetak', [TransaksiPeminjamanController::class, 'cetak'])->name('transaksi.cetak');
    Route::patch('/transaksi/{transaksi}/kembali', [TransaksiPeminjamanController::class, 'kembalikan'])->name('transaksi.kembali');
    Route::resource('transaksi', TransaksiPeminjamanController::class)->except(['show']);
});

Route::middleware(['auth', 'peran:admin'])->group(function () {
    Route::resource('peralatan', PeralatanController::class)->except(['index', 'show']);
});


