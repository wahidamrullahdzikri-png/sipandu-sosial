<?php

use App\Http\Controllers\Masyarakat\BantuanController;
use App\Http\Controllers\Masyarakat\DashboardController;
use App\Http\Controllers\Masyarakat\DokumenController;
use App\Http\Controllers\Masyarakat\PengajuanController;
use App\Http\Controllers\Masyarakat\ProfilController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:masyarakat'])->prefix('masyarakat')->name('masyarakat.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pengajuan JAMKESDA
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/buat', [PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::get('/pengajuan/{id}/edit', [PengajuanController::class, 'edit'])->name('pengajuan.edit');
    Route::put('/pengajuan/{id}', [PengajuanController::class, 'update'])->name('pengajuan.update');

    // Profil Pengguna
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Pusat Bantuan & FAQ
    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');
});

// ── Akses Dokumen Aman (Otorisasi Ketat per Role, Kepemilikan & Wilayah di Controller) ──
Route::middleware(['auth', 'role:masyarakat,puskesos,dinsos,superadmin'])
    ->prefix('masyarakat')
    ->name('masyarakat.')
    ->group(function () {
        Route::get('/dokumen/{id}/view', [DokumenController::class, 'show'])->name('dokumen.show');
        Route::get('/dokumen/{id}/download', [DokumenController::class, 'download'])->name('dokumen.download');
    });
