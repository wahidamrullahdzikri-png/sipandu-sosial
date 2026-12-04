<?php

use App\Http\Controllers\Puskesos\DashboardController;
use App\Http\Controllers\Puskesos\PemeriksaanController;
use App\Http\Controllers\Puskesos\PenerusanController;
use App\Http\Controllers\Puskesos\PengajuanController;
use App\Http\Controllers\Puskesos\ProfilController;
use App\Http\Controllers\Puskesos\RiwayatController;
use App\Http\Controllers\Puskesos\SuratController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:puskesos'])->prefix('puskesos')->name('puskesos.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pengajuan Wilayah
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'show'])->name('pengajuan.show');

    // Pemeriksaan Dokumen (Telaah per-item & putusan desa)
    Route::post('/pengajuan/{id}/putusan-verifikasi', [PemeriksaanController::class, 'putusan'])->name('pengajuan.putusan');

    // Surat Administrasi Desa (3 Surat: Permohonan, SKTM, SPTJM)
    Route::get('/pengajuan/{id}/surat', [SuratController::class, 'index'])->name('surat.index');
    Route::post('/pengajuan/{id}/surat/simpan-nomor', [SuratController::class, 'simpanNomor'])->name('surat.simpan-nomor');
    Route::get('/pengajuan/{id}/surat/preview/{jenis}', [SuratController::class, 'preview'])
        ->withoutMiddleware(['role:puskesos'])
        ->middleware(['role:puskesos,dinsos,superadmin'])
        ->name('surat.preview');
    Route::post('/pengajuan/{id}/surat/simpan-konten/{jenis}', [SuratController::class, 'simpanKonten'])->name('surat.simpan-konten');
    Route::post('/pengajuan/{id}/surat/reset-konten/{jenis}', [SuratController::class, 'resetKonten'])->name('surat.reset-konten');
    Route::post('/pengajuan/{id}/surat/upload/{jenis}', [SuratController::class, 'upload'])->name('surat.upload');

    // Teruskan Berkas ke Dinas Sosial
    Route::post('/pengajuan/{id}/teruskan', [PenerusanController::class, 'teruskan'])->name('pengajuan.teruskan');

    // Pendaftaran Bantuan Langsung di Balai Desa (On-the-spot Register)
    Route::get('/pendaftaran-bantuan/buat', [PengajuanController::class, 'createBantuan'])->name('bantuan.create');
    Route::post('/pendaftaran-bantuan', [PengajuanController::class, 'storeBantuan'])->name('bantuan.store');

    // Riwayat & Audit Trail
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');

    // Profil Petugas & Desa
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});
