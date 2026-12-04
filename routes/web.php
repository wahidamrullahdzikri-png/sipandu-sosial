<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\VerifikasiSuratController;
use Illuminate\Support\Facades\Route;

// ── Landing Page (publik) ────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('landing');

// ── Verifikasi Publik TTD Digital Surat Desa ─────────────────
Route::get('/verifikasi/surat/{token}', [VerifikasiSuratController::class, 'show'])->name('surat.verifikasi');

// ── Auth Routes ──────────────────────────────────────────────
require __DIR__.'/auth.php';

// ── Portal Masyarakat ────────────────────────────────────────
require __DIR__.'/masyarakat.php';

// ── Portal Puskesos ──────────────────────────────────────────
require __DIR__.'/puskesos.php';

// ── Portal Dinas Sosial ──────────────────────────────────────
require __DIR__.'/dinsos.php';

// ── Portal Super Admin ───────────────────────────────────────
require __DIR__.'/superadmin.php';
