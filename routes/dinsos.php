<?php

use App\Http\Controllers\Dinsos\DashboardController;
use App\Http\Controllers\Dinsos\LaporanController;
use App\Http\Controllers\Dinsos\PengajuanController;
use App\Http\Controllers\Dinsos\RiwayatController;
use App\Http\Controllers\Dinsos\SuratRekomendasiController;
use App\Http\Controllers\Dinsos\VerifikasiController;
use Illuminate\Support\Facades\Route;

// ── Rute Otentikasi Admin Dinas Sosial ──────────────────────────────
Route::middleware(['auth', 'role:dinsos'])->prefix('dinsos')->name('dinsos.')->group(function () {

    // Meja Redaksi (Dashboard)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Meja Pemeriksaan Berkas Masuk
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::get('/pengajuan/{id}/surat-desa/{jenis}/preview', [PengajuanController::class, 'previewSuratDesa'])->name('surat-desa.preview');

    // Sidang Putusan Verifikasi (Setuju / Perbaikan / Tolak)
    Route::post('/pengajuan/{id}/putusan', [VerifikasiController::class, 'putusan'])->name('pengajuan.putusan');

    // Penerbitan Surat Rekomendasi Resmi JAMKESDA
    Route::get('/pengajuan/{id}/rekomendasi', [SuratRekomendasiController::class, 'create'])->name('rekomendasi.create');
    Route::post('/pengajuan/{id}/rekomendasi', [SuratRekomendasiController::class, 'store'])->name('rekomendasi.store');
    Route::get('/rekomendasi/{id}/preview', [SuratRekomendasiController::class, 'preview'])->name('rekomendasi.preview');
    Route::get('/rekomendasi/{id}/unduh-docx', [SuratRekomendasiController::class, 'downloadDocx'])->name('rekomendasi.download-docx');

    // Rekapitulasi & Laporan Eksekutif
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export-csv');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetakLaporan'])->name('laporan.cetak');

    // Risalah Sidang & Jejak Audit Trail
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
});

// ── Verifikasi Publik Rekomendasi (QR Code Scanner Rumah Sakit) ─────
Route::get('/verifikasi-rekomendasi/{nomor}', [SuratRekomendasiController::class, 'verifikasiPublik'])
    ->where('nomor', '.*')
    ->name('rekomendasi.verifikasi-publik');
