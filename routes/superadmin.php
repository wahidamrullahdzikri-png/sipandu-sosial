<?php

use App\Http\Controllers\SuperAdmin\AktivitasController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\DesaController;
use App\Http\Controllers\SuperAdmin\PengajuanController;
use App\Http\Controllers\SuperAdmin\PengaturanController;
use App\Http\Controllers\SuperAdmin\PenggunaController;
use App\Http\Controllers\SuperAdmin\TemplateSuratController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Pengguna
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/pengguna/tambah', [PenggunaController::class, 'create'])->name('pengguna.create');
    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::get('/pengguna/{id}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
    Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::patch('/pengguna/{id}/toggle', [PenggunaController::class, 'toggleStatus'])->name('pengguna.toggle');
    Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');

    // Manajemen Desa & Pejabat Desa
    Route::get('/desa', [DesaController::class, 'index'])->name('desa.index');
    Route::get('/desa/tambah', [DesaController::class, 'create'])->name('desa.create');
    Route::post('/desa', [DesaController::class, 'store'])->name('desa.store');
    Route::get('/desa/{id}/edit', [DesaController::class, 'edit'])->name('desa.edit');
    Route::put('/desa/{id}', [DesaController::class, 'update'])->name('desa.update');
    Route::patch('/desa/{id}/toggle', [DesaController::class, 'toggleStatus'])->name('desa.toggle');
    Route::delete('/desa/{id}', [DesaController::class, 'destroy'])->name('desa.destroy');

    // Manajemen Template Surat
    Route::get('/template-surat', [TemplateSuratController::class, 'index'])->name('template-surat.index');
    Route::get('/template-surat/tambah', [TemplateSuratController::class, 'create'])->name('template-surat.create');
    Route::post('/template-surat', [TemplateSuratController::class, 'store'])->name('template-surat.store');
    Route::get('/template-surat/{id}/edit', [TemplateSuratController::class, 'edit'])->name('template-surat.edit');
    Route::put('/template-surat/{id}', [TemplateSuratController::class, 'update'])->name('template-surat.update');
    Route::get('/template-surat/{id}/preview', [TemplateSuratController::class, 'preview'])->name('template-surat.preview');
    Route::delete('/template-surat/{id}', [TemplateSuratController::class, 'destroy'])->name('template-surat.destroy');

    // Monitoring Seluruh Pengajuan
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'show'])->name('pengajuan.show');

    // Log Aktivitas Sistem (Audit Trail)
    Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');

    // Pengaturan Sistem
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
});
