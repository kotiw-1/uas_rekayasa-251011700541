<?php

use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\JadwalDokterController;
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\Pasien\ReservasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RujukanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pasien.dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
        Route::resource('poli', PoliController::class);
        Route::resource('dokter', DokterController::class);
        Route::post('dokter/{dokter}/jadwal', [JadwalDokterController::class, 'store'])->name('dokter.jadwal.store');
        Route::delete('jadwal/{jadwal}', [JadwalDokterController::class, 'destroy'])->name('jadwal.destroy');
        Route::get('reservasi', [AdminReservasiController::class, 'index'])->name('reservasi.index');
        Route::patch('reservasi/{reservasi}/status', [AdminReservasiController::class, 'updateStatus'])->name('reservasi.status');
    });

    Route::middleware('role:pasien')->prefix('pasien')->name('pasien.')->group(function () {
        Route::get('/dashboard', fn () => view('pasien.dashboard'))->name('dashboard');
        Route::resource('reservasi', ReservasiController::class)->only(['index', 'create', 'store', 'destroy']);
    });

    Route::get('/rujukan/{reservasi}', [RujukanController::class, 'download'])->name('rujukan.download');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';