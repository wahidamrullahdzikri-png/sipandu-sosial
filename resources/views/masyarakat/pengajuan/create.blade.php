@extends('layouts.masyarakat')

@section('title', 'Form Pengajuan JAMKESDA')

@section('styles')
<style>
    /* ── STEPPER PROGRESS BAR ── */
    .step-container {
        margin-bottom: 24px;
    }

    /* Mobile Step Bar (< 768px) */
    .mobile-step-card {
        display: block;
        background: #ffffff;
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        padding: 14px 16px;
        box-shadow: var(--shadow-hard-sm);
        margin-bottom: 16px;
    }

    @media (min-width: 768px) {
        .mobile-step-card {
            display: none;
        }
    }

    .mobile-step-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .mobile-step-badge {
        background: var(--gov-navy);
        color: #ffffff;
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .mobile-step-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--gov-navy);
    }

    .mobile-progress-bar {
        height: 8px;
        background: #e2e8f0;
        border: 1px solid var(--gov-border);
        border-radius: 4px;
        overflow: hidden;
    }

    .mobile-progress-fill {
        height: 100%;
        background: var(--gov-gold);
        width: 20%;
        transition: width 0.3s ease;
    }

    /* Desktop Stepper Bar (>= 768px) */
    .desktop-stepper {
        display: none;
        position: relative;
        background: #ffffff;
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        padding: 16px 20px;
        box-shadow: var(--shadow-hard-sm);
        margin-bottom: 20px;
    }

    @media (min-width: 768px) {
        .desktop-stepper {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    }

    .step-node {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        opacity: 0.6;
        transition: all 0.2s;
    }

    .step-node.active {
        opacity: 1;
    }

    .step-node.completed {
        opacity: 0.9;
    }

    .step-num-circle {
        width: 34px;
        height: 34px;
        border-radius: 4px;
        border: 2px solid var(--gov-border);
        background: #ffffff;
        color: var(--gov-navy);
        font-family: 'Space Grotesk', sans-serif;
        font-weight: 800;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 1.5px 1.5px 0px var(--gov-border);
    }

    .step-node.active .step-num-circle {
        background: var(--gov-navy);
        color: #ffffff;
        box-shadow: var(--shadow-hard-sm);
    }

    .step-node.completed .step-num-circle {
        background: var(--gov-green);
        color: #ffffff;
        border-color: var(--gov-border);
    }

    .step-node-text strong {
        display: block;
        font-size: 0.8rem;
        color: var(--gov-navy);
        line-height: 1.2;
    }

    .step-node-text small {
        font-size: 0.7rem;
        color: var(--gov-muted);
    }

    .step-divider-arrow {
        color: #cbd5e1;
        font-weight: bold;
    }

    /* ── FORM STEPS CONTAINER ── */
    .step-section {
        display: none;
    }

    .step-section.active {
        display: block;
        animation: stepFade 0.2s ease-in-out;
    }

    @keyframes stepFade {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ── FORM GRID LAYOUT ── */
    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }

    @media (min-width: 640px) {
        .form-grid-2 {
            grid-template-columns: 1fr 1fr;
        }
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .form-grid-2 > *,
    .form-grid-3 > * {
        min-width: 0;
    }

    @media (min-width: 640px) {
        .form-grid-3 {
            grid-template-columns: 1fr 1fr 1fr;
        }
    }

    /* ── FILE UPLOAD CARDS ── */
    .upload-box {
        background: #f8fafc;
        border: 2px dashed var(--gov-border);
        border-radius: 4px;
        padding: 16px;
        margin-bottom: 14px;
        transition: all 0.2s;
    }

    .upload-box:hover {
        background: #ffffff;
        border-color: var(--gov-blue);
    }

    .upload-box-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 6px;
    }

    .upload-label {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--gov-navy);
    }

    .upload-desc {
        font-size: 0.78rem;
        color: var(--gov-muted);
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .upload-file-status {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--gov-muted);
    }

    .upload-file-status.selected {
        color: var(--gov-green-dark);
        background: var(--gov-green-light);
        padding: 2px 8px;
        border-radius: 3px;
        border: 1px solid var(--gov-green);
    }

    /* Step Navigation Bottom Bar */
    .step-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 2px solid #e2e8f0;
    }

    /* Auto-Copy Notice */
    .copy-banner {
        background: var(--gov-blue-subtle);
        border: 1.5px solid var(--gov-border);
        border-radius: 4px;
        padding: 12px 14px;
        margin-bottom: 18px;
        box-shadow: 1px 1px 0px var(--gov-border);
    }

    .copy-banner label {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--gov-navy);
    }

    /* Summary Review Card */
    .review-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
        margin-bottom: 18px;
    }

    .review-table tr td {
        padding: 8px 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    .review-table td.label-col {
        width: 38%;
        color: var(--gov-muted);
        font-weight: 600;
    }

    .review-table td.value-col {
        font-weight: 700;
        color: var(--gov-navy);
    }
</style>
@endsection

@section('content')
<div style="max-width: 900px; margin: 0 auto;">

    <!-- Page Title -->
    <div style="margin-bottom: 20px;">
        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 4px;">
            Formulir Permohonan JAMKESDA
        </h2>
        <p style="color: var(--gov-muted); font-size: 0.85rem; margin: 0;">
            Sistem Pelayanan & Pendataan Sosial Terpadu Kabupaten Cirebon
        </p>
    </div>

    <!-- 1. MOBILE STEPPER BAR (< 768px) -->
    <div class="mobile-step-card">
        <div class="mobile-step-header">
            <span class="mobile-step-badge" id="mobileStepBadge">Langkah 1 dari 5</span>
            <span class="mobile-step-title" id="mobileStepTitle">Identitas Pemohon</span>
        </div>
        <div class="mobile-progress-bar">
            <div class="mobile-progress-fill" id="mobileProgressFill" style="width: 20%;"></div>
        </div>
    </div>

    <!-- 2. DESKTOP STEPPER BAR (>= 768px) -->
    <div class="desktop-stepper">
        <div class="step-node active" id="deskStep1" onclick="jumpToStep(1)">
            <div class="step-num-circle">1</div>
            <div class="step-node-text">
                <strong>Pemohon</strong>
                <small>Identitas Anda</small>
            </div>
        </div>
        <span class="step-divider-arrow">&rsaquo;</span>
        <div class="step-node" id="deskStep2" onclick="jumpToStep(2)">
            <div class="step-num-circle">2</div>
            <div class="step-node-text">
                <strong>Pasien & RS</strong>
                <small>Rawat Inap</small>
            </div>
        </div>
        <span class="step-divider-arrow">&rsaquo;</span>
        <div class="step-node" id="deskStep3" onclick="jumpToStep(3)">
            <div class="step-num-circle">3</div>
            <div class="step-node-text">
                <strong>DTSEN</strong>
                <small>Status Sosial</small>
            </div>
        </div>
        <span class="step-divider-arrow">&rsaquo;</span>
        <div class="step-node" id="deskStep4" onclick="jumpToStep(4)">
            <div class="step-num-circle">4</div>
            <div class="step-node-text">
                <strong>Dokumen</strong>
                <small>Upload Berkas</small>
            </div>
        </div>
        <span class="step-divider-arrow">&rsaquo;</span>
        <div class="step-node" id="deskStep5" onclick="jumpToStep(5)">
            <div class="step-num-circle">5</div>
            <div class="step-node-text">
                <strong>Kirim</strong>
                <small>Review Akhir</small>
            </div>
        </div>
    </div>

    <!-- Main Form Box -->
    <div class="neo-card">
        <form id="pengajuanForm" action="{{ route('masyarakat.pengajuan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- ════════════════ STEP 1: DATA IDENTITAS PEMOHON ════════════════ -->
            <div class="step-section active" id="step1">
                <div class="neo-card-header">
                    <h3 class="neo-card-title">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Langkah 1: Identitas Pemohon</span>
                    </h3>
                    <span style="font-size: 0.78rem; color: var(--gov-muted);">Keluarga yang mengajukan</span>
                </div>

                <div class="form-grid-2">
                    <div class="neo-form-group">
                        <label class="neo-label">NIK Pemohon <span class="req">*</span></label>
                        <input type="text" name="nik_pemohon" id="nik_pemohon" class="neo-input" maxlength="16" inputmode="numeric" pattern="[0-9]{16}" required
                               value="{{ old('nik_pemohon', $profil->nik ?? $user->nik) }}" placeholder="16 digit NIK sesuai KTP">
                        <div class="neo-hint">NIK pemohon sesuai KTP elektronik (16 digit angka)</div>
                        @error('nik_pemohon') <div class="neo-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="neo-form-group">
                        <label class="neo-label">Nama Lengkap Pemohon <span class="req">*</span></label>
                        <input type="text" name="nama_pemohon" id="nama_pemohon" class="neo-input" required
                               value="{{ old('nama_pemohon', $profil->nama_lengkap ?? $user->name) }}" placeholder="Nama lengkap sesuai KTP">
                        <div class="neo-hint">Hanya huruf dan spasi (tanpa angka)</div>
                        @error('nama_pemohon') <div class="neo-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="neo-form-group">
                        <label class="neo-label">Hubungan dengan Pasien <span class="req">*</span></label>
                        <select name="hubungan_pasien" id="hubungan_pasien" class="neo-select" required onchange="handleHubunganChange(this.value)">
                            <option value="diri_sendiri" {{ old('hubungan_pasien') === 'diri_sendiri' ? 'selected' : '' }}>Diri Sendiri (Pasien Langsung)</option>
                            <option value="orang_tua" {{ old('hubungan_pasien') === 'orang_tua' ? 'selected' : '' }}>Orang Tua (Ayah / Ibu)</option>
                            <option value="anak" {{ old('hubungan_pasien') === 'anak' ? 'selected' : '' }}>Anak Kandung</option>
                            <option value="pasangan" {{ old('hubungan_pasien') === 'pasangan' ? 'selected' : '' }}>Suami / Istri</option>
                            <option value="saudara" {{ old('hubungan_pasien') === 'saudara' ? 'selected' : '' }}>Saudara Kandung</option>
                            <option value="keluarga_lainnya" {{ old('hubungan_pasien') === 'keluarga_lainnya' ? 'selected' : '' }}>Keluarga Lainnya</option>
                        </select>
                    </div>

                    <div class="neo-form-group">
                        <label class="neo-label">Nomor WhatsApp / Telepon Aktif <span class="req">*</span></label>
                        <input type="tel" name="nomor_telepon" id="nomor_telepon" class="neo-input" inputmode="numeric" pattern="[0-9]*" maxlength="15" required
                               value="{{ old('nomor_telepon', $profil->nomor_telepon ?? $user->nomor_telepon) }}" placeholder="Contoh: 081234567890">
                        <div class="neo-hint">Hanya angka (10-15 digit) untuk notifikasi status verifikasi</div>
                    </div>
                </div>

                <!-- Pemilihan Domisili: Kecamatan terlebih dahulu, kemudian Desa/Kelurahan -->
                <div class="form-grid-2">
                    <div class="neo-form-group">
                        <label class="neo-label">Kecamatan Domisili (Kabupaten Cirebon) <span class="req">*</span></label>
                        <select id="select_kecamatan" class="neo-select" required onchange="filterDesaByKecamatan(this.value)">
                            <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
                            @foreach (\App\Support\WilayahCirebon::getKecamatanList() as $kec)
                                <option value="{{ $kec }}">{{ $kec }}</option>
                            @endforeach
                        </select>
                        <div class="neo-hint">Pilih kecamatan tempat tinggal pemohon</div>
                    </div>

                    <div class="neo-form-group">
                        <label class="neo-label">Desa / Kelurahan Domisili <span class="req">*</span></label>
                        <select name="desa_kelurahan_id" id="desa_kelurahan_id" class="neo-select" required>
                            <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
                        </select>
                        <div class="neo-hint">Permohonan akan diverifikasi oleh Admin Puskesos desa ini.</div>
                    </div>
                </div>

                <div class="neo-form-group">
                    <label class="neo-label">Alamat Lengkap Pemohon <span class="req">*</span></label>
                    <textarea name="alamat_pemohon" id="alamat_pemohon" class="neo-textarea" rows="2" required
                              placeholder="Nama blok, jalan, dusun...">{{ old('alamat_pemohon', $profil->alamat ?? '') }}</textarea>
                </div>

                <div class="form-grid-2">
                    <div class="neo-form-group">
                        <label class="neo-label">RT</label>
                        <input type="text" name="rt_pemohon" id="rt_pemohon" class="neo-input" inputmode="numeric" pattern="[0-9]*" maxlength="5"
                               value="{{ old('rt_pemohon', $profil->rt ?? '') }}" placeholder="Contoh: 002">
                    </div>
                    <div class="neo-form-group">
                        <label class="neo-label">RW</label>
                        <input type="text" name="rw_pemohon" id="rw_pemohon" class="neo-input" inputmode="numeric" pattern="[0-9]*" maxlength="5"
                               value="{{ old('rw_pemohon', $profil->rw ?? '') }}" placeholder="Contoh: 005">
                    </div>
                </div>

                <div class="step-actions">
                    <div></div>
                    <button type="button" class="btn-neo btn-neo-primary" onclick="goToStep(2)">
                        <span>Lanjut ke Data Pasien</span>
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ════════════════ STEP 2: DATA PASIEN & RAWAT INAP ════════════════ -->
            <div class="step-section" id="step2">
                <div class="neo-card-header">
                    <h3 class="neo-card-title">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Langkah 2: Data Pasien & Rawat Inap</span>
                    </h3>
                    <span style="font-size: 0.78rem; color: var(--gov-muted);">Warga yang dirawat</span>
                </div>

                <!-- Auto-copy checkbox -->
                <div class="copy-banner">
                    <label>
                        <input type="checkbox" id="copyPemohonCheckbox" onchange="copyDataPemohonKePasien(this.checked)" style="width: 18px; height: 18px;">
                        <span>Centang jika Pemohon adalah Pasien itu sendiri (Salin data pemohon otomatis)</span>
                    </label>
                </div>

                <div class="form-grid-2">
                    <div class="neo-form-group">
                        <label class="neo-label">NIK Pasien <span class="req">*</span></label>
                        <input type="text" name="nik_pasien" id="nik_pasien" class="neo-input" maxlength="16" inputmode="numeric" pattern="[0-9]{16}" required
                               value="{{ old('nik_pasien') }}" placeholder="16 digit NIK Pasien">
                    </div>
                    <div class="neo-form-group">
                        <label class="neo-label">Nama Lengkap Pasien <span class="req">*</span></label>
                        <input type="text" name="nama_pasien" id="nama_pasien" class="neo-input" required
                               value="{{ old('nama_pasien') }}" placeholder="Nama pasien sesuai KTP/KK">
                    </div>
                </div>

                <div class="form-grid-3">
                    <div class="neo-form-group">
                        <label class="neo-label">Jenis Kelamin <span class="req">*</span></label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="neo-select" required>
                            <option value="laki_laki" {{ old('jenis_kelamin') === 'laki_laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ old('jenis_kelamin') === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="neo-form-group">
                        <label class="neo-label">Tempat Lahir <span class="req">*</span></label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="neo-input" required
                               value="{{ old('tempat_lahir', 'Cirebon') }}" placeholder="Kota tempat lahir">
                    </div>
                    <div class="neo-form-group">
                        <label class="neo-label">Tanggal Lahir <span class="req">*</span></label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="neo-input" required
                               value="{{ old('tanggal_lahir') }}">
                    </div>
                </div>

                <div class="neo-form-group">
                    <label class="neo-label">Alamat Lengkap Pasien <span class="req">*</span></label>
                    <textarea name="alamat_pasien" id="alamat_pasien" class="neo-textarea" rows="2" required
                              placeholder="Alamat domisili tempat tinggal pasien...">{{ old('alamat_pasien') }}</textarea>
                </div>

                <div class="form-grid-3">
                    <div class="neo-form-group">
                        <label class="neo-label">RT Pasien</label>
                        <input type="text" name="rt_pasien" id="rt_pasien" class="neo-input" inputmode="numeric" pattern="[0-9]*" maxlength="5"
                               value="{{ old('rt_pasien') }}" placeholder="Contoh: 001">
                    </div>
                    <div class="neo-form-group">
                        <label class="neo-label">RW Pasien</label>
                        <input type="text" name="rw_pasien" id="rw_pasien" class="neo-input" inputmode="numeric" pattern="[0-9]*" maxlength="5"
                               value="{{ old('rw_pasien') }}" placeholder="Contoh: 002">
                    </div>
                    <div class="neo-form-group">
                        <label class="neo-label">No. Telepon Pasien (opsional)</label>
                        <input type="tel" name="nomor_telepon_pasien" id="nomor_telepon_pasien" class="neo-input" inputmode="numeric" pattern="[0-9]*" maxlength="15"
                               value="{{ old('nomor_telepon_pasien') }}" placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <!-- Info Perawatan Rumah Sakit -->
                <div style="background: #f8fafc; border: 2px solid var(--gov-border); border-radius: 4px; padding: 16px; margin-top: 12px; box-shadow: var(--shadow-hard-sm);">
                    <h4 style="font-size: 0.92rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                        <span>🏥 Detail Perawatan Rumah Sakit</span>
                    </h4>
                    
                    <div class="form-grid-2">
                        <div class="neo-form-group">
                            <label class="neo-label">Nama Rumah Sakit <span class="req">*</span></label>
                            <input type="text" name="nama_rumah_sakit" id="nama_rumah_sakit" class="neo-input" required
                                   value="{{ old('nama_rumah_sakit') }}" placeholder="Contoh: RSUD Waled / RSUD Arjawinangun">
                        </div>
                        <div class="neo-form-group">
                            <label class="neo-label">Tanggal Mulai Rawat Inap <span class="req">*</span></label>
                            <input type="date" name="tanggal_rawat_inap" id="tanggal_rawat_inap" class="neo-input" required
                                   value="{{ old('tanggal_rawat_inap', date('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="neo-form-group">
                            <label class="neo-label">Ruang / Kelas Perawatan</label>
                            <input type="text" name="ruang_kelas" id="ruang_kelas" class="neo-input"
                                   value="{{ old('ruang_kelas') }}" placeholder="Contoh: Ruang Mawar / Kelas 3">
                            <div class="neo-hint">Sesuai Perbup, JAMKESDA berlaku untuk perawatan ruang kelas 3.</div>
                        </div>
                        <div class="neo-form-group">
                            <label class="neo-label">Alamat / Lokasi Rumah Sakit (opsional)</label>
                            <input type="text" name="alamat_rumah_sakit" id="alamat_rumah_sakit" class="neo-input"
                                   value="{{ old('alamat_rumah_sakit') }}" placeholder="Lokasi / Alamat RS">
                        </div>
                    </div>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn-neo btn-neo-white" onclick="goToStep(1)">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>Kembali</span>
                    </button>
                    <button type="button" class="btn-neo btn-neo-primary" onclick="goToStep(3)">
                        <span>Lanjut ke Status DTSEN</span>
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ════════════════ STEP 3: INFORMASI DTSEN & SOSIAL ════════════════ -->
            <div class="step-section" id="step3">
                <div class="neo-card-header">
                    <h3 class="neo-card-title">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span>Langkah 3: Status Sosial & DTSEN</span>
                    </h3>
                    <span style="font-size: 0.78rem; color: var(--gov-muted);">Kriteria ekonomi</span>
                </div>

                <div class="neo-form-group">
                    <label class="neo-label">Status Desil DTSEN Pemohon / Pasien <span class="req">*</span></label>
                    <select name="status_dtsen" id="status_dtsen" class="neo-select" required onchange="handleDesilChange(this.value)">
                        <option value="desil_1" {{ old('status_dtsen') === 'desil_1' ? 'selected' : '' }}>Desil 1 (Sangat Miskin — Prioritas Utama)</option>
                        <option value="desil_2" {{ old('status_dtsen') === 'desil_2' ? 'selected' : '' }}>Desil 2 (Miskin)</option>
                        <option value="desil_3" {{ old('status_dtsen') === 'desil_3' ? 'selected' : '' }}>Desil 3 (Hampir Miskin)</option>
                        <option value="desil_4" {{ old('status_dtsen') === 'desil_4' ? 'selected' : '' }}>Desil 4 (Rentan Miskin)</option>
                        <option value="desil_5" {{ old('status_dtsen') === 'desil_5' ? 'selected' : '' }}>Desil 5 (Menengah Bawah)</option>
                        <option value="desil_6" {{ old('status_dtsen') === 'desil_6' ? 'selected' : '' }}>Desil 6 (Wajib Lampirkan Surat Pernyataan Tidak Mampu)</option>
                        <option value="desil_7" {{ old('status_dtsen') === 'desil_7' ? 'selected' : '' }}>Desil 7 (Wajib Lampirkan Surat Pernyataan Tidak Mampu)</option>
                        <option value="desil_8" {{ old('status_dtsen') === 'desil_8' ? 'selected' : '' }}>Desil 8 (Wajib Lampirkan Surat Pernyataan Tidak Mampu)</option>
                        <option value="desil_9" {{ old('status_dtsen') === 'desil_9' ? 'selected' : '' }}>Desil 9 (Wajib Lampirkan Surat Pernyataan Tidak Mampu)</option>
                        <option value="desil_10" {{ old('status_dtsen') === 'desil_10' ? 'selected' : '' }}>Desil 10 (Wajib Lampirkan Surat Pernyataan Tidak Mampu)</option>
                        <option value="belum_tahu" {{ old('status_dtsen', 'belum_tahu') === 'belum_tahu' ? 'selected' : '' }}>Belum Tahu Status DTSEN (Perlu Surat Pernyataan Pribadi)</option>
                    </select>
                </div>

                <!-- Alert Khusus Desil 6-10 / Belum Tahu -->
                <div id="ekonomiAlert" class="alert-box warning" style="display: none;">
                    <div class="alert-icon">⚠</div>
                    <div class="alert-content">
                        <strong>Ketentuan Khusus DTSEN Desil 6–10 / Belum Tahu:</strong>
                        Sesuai Booklet JAMKESDA Kab. Cirebon, pemohon wajib melampirkan <strong>Surat Pernyataan Tidak Mampu (SPTM) Pribadi bermaterai</strong> dan mengisi penjelasan kondisi ekonomi di bawah ini.
                    </div>
                </div>

                <div class="neo-form-group" id="keteranganEkonomiGroup">
                    <label class="neo-label">Penjelasan Kondisi Ekonomi Keluarga <span class="req" id="reqEkonomi" style="display: none;">*</span></label>
                    <textarea name="keterangan_ekonomi" id="keterangan_ekonomi" class="neo-textarea" rows="3"
                              placeholder="Jelaskan pekerjaan kepala keluarga, penghasilan rata-rata per bulan, jumlah tanggungan, dan alasan tidak mampu membayar biaya RS...">{{ old('keterangan_ekonomi') }}</textarea>
                </div>

                <div class="neo-form-group">
                    <label class="neo-label">Keterangan Tambahan (opsional)</label>
                    <textarea name="keterangan_tambahan" id="keterangan_tambahan" class="neo-textarea" rows="2"
                              placeholder="Catatan tambahan untuk petugas verifikasi..."></textarea>
                </div>

                <div class="neo-form-group">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.88rem; font-weight: 700; color: var(--gov-red);">
                        <input type="checkbox" name="is_urgent" value="1" {{ old('is_urgent') ? 'checked' : '' }} style="width: 18px; height: 18px;">
                        <span>Tandai sebagai Kasus DARURAT / KRITIS (Pasien di ICU / Operasi mendesak)</span>
                    </label>
                </div>

                <div class="step-actions">
                    <button type="button" class="btn-neo btn-neo-white" onclick="goToStep(2)">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>Kembali</span>
                    </button>
                    <button type="button" class="btn-neo btn-neo-primary" onclick="goToStep(4)">
                        <span>Lanjut ke Upload Dokumen</span>
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ════════════════ STEP 4: UPLOAD DOKUMEN ════════════════ -->
            <div class="step-section" id="step4">
                <div class="neo-card-header">
                    <h3 class="neo-card-title">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        <span>Langkah 4: Unggah Dokumen Persyaratan</span>
                    </h3>
                    <span style="font-size: 0.78rem; color: var(--gov-muted);">Maks. 5 MB per file</span>
                </div>

                <div class="alert-box info" style="margin-bottom: 16px;">
                    <div class="alert-icon">ℹ</div>
                    <div class="alert-content">
                        <strong>Catatan Dokumen Desa:</strong> Surat Permohonan Desa, SKTM, dan SPTJM Kuwu/Lurah akan diproses langsung oleh <strong>Admin Puskesos Desa</strong>. Anda cukup mengunggah berkas-berkas pemohon dan bukti rawat inap berikut. Format yang didukung: <strong>JPG, JPEG, PNG, atau PDF</strong>.
                    </div>
                </div>

                @foreach ($jenisDokumen as $key => $dok)
                    <div class="upload-box" id="card_{{ $key }}">
                        <div class="upload-box-header">
                            <div>
                                <span class="upload-label">{{ $dok['label'] }}</span>
                                @if ($dok['required'])
                                    <span class="status-badge status-danger" style="margin-left: 6px; font-size: 0.65rem; padding: 2px 6px;">Wajib</span>
                                @else
                                    <span class="status-badge status-warning" id="badge_{{ $key }}" style="margin-left: 6px; font-size: 0.65rem; padding: 2px 6px;">Khusus Desil 6–10</span>
                                @endif
                            </div>
                            <span id="preview_{{ $key }}" class="upload-file-status">Belum dipilih</span>
                        </div>
                        <p class="upload-desc">{{ $dok['desc'] }}</p>
                        <input type="file" name="dokumen[{{ $key }}]" id="file_{{ $key }}" 
                               class="neo-input" accept=".jpg,.jpeg,.png,.pdf" 
                               onchange="handleFileSelected('{{ $key }}', this)" 
                               style="padding: 8px 10px; font-size: 0.82rem;">
                    </div>
                @endforeach

                <div class="step-actions">
                    <button type="button" class="btn-neo btn-neo-white" onclick="goToStep(3)">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>Kembali</span>
                    </button>
                    <button type="button" class="btn-neo btn-neo-primary" onclick="goToStep(5)">
                        <span>Lanjut ke Review & Kirim</span>
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- ════════════════ STEP 5: REVIEW RINGKASAN & KONFIRMASI ════════════════ -->
            <div class="step-section" id="step5">
                <div class="neo-card-header">
                    <h3 class="neo-card-title">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Langkah 5: Periksa Ringkasan & Kirim</span>
                    </h3>
                    <span style="font-size: 0.78rem; color: var(--gov-muted);">Verifikasi akhir</span>
                </div>

                <div style="background: #f8fafc; border: 2px solid var(--gov-border); border-radius: 4px; padding: 16px; margin-bottom: 20px; box-shadow: var(--shadow-hard-sm);">
                    <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 12px;">
                        📋 Ringkasan Data Permohonan
                    </h4>
                    <table class="review-table">
                        <tr>
                            <td class="label-col">Nama Pemohon</td>
                            <td class="value-col" id="rev_nama_pemohon">-</td>
                        </tr>
                        <tr>
                            <td class="label-col">NIK Pemohon</td>
                            <td class="value-col" id="rev_nik_pemohon">-</td>
                        </tr>
                        <tr>
                            <td class="label-col">Nama Pasien</td>
                            <td class="value-col" id="rev_nama_pasien">-</td>
                        </tr>
                        <tr>
                            <td class="label-col">NIK Pasien</td>
                            <td class="value-col" id="rev_nik_pasien">-</td>
                        </tr>
                        <tr>
                            <td class="label-col">Rumah Sakit</td>
                            <td class="value-col" id="rev_rumah_sakit">-</td>
                        </tr>
                        <tr>
                            <td class="label-col">Tgl Rawat Inap</td>
                            <td class="value-col" id="rev_tgl_rawat">-</td>
                        </tr>
                        <tr>
                            <td class="label-col">Desa Tujuan Verifikasi</td>
                            <td class="value-col" id="rev_desa">-</td>
                        </tr>
                        <tr>
                            <td class="label-col">Status DTSEN</td>
                            <td class="value-col" id="rev_dtsen">-</td>
                        </tr>
                    </table>
                </div>

                <!-- Checkbox Pernyataan Kebenaran Data -->
                <div class="alert-box success" style="margin-bottom: 24px;">
                    <div class="alert-content">
                        <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-size: 0.85rem; font-weight: 600; line-height: 1.5; color: var(--gov-green-dark);">
                            <input type="checkbox" id="pernyataanCheckbox" required style="width: 18px; height: 18px; margin-top: 2px; flex-shrink: 0;">
                            <span>
                                <strong>Pernyataan Kebenaran Data:</strong> Saya menyatakan bahwa seluruh data, informasi, dan dokumen yang saya unggah adalah benar dan dapat dipertanggungjawabkan sesuai ketentuan hukum Republik Indonesia.
                            </span>
                        </label>
                    </div>
                </div>

                <div class="step-actions" style="flex-wrap: wrap;">
                    <button type="button" class="btn-neo btn-neo-white" onclick="goToStep(4)">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>Kembali</span>
                    </button>

                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="submit" name="action" value="draft" class="btn-neo btn-neo-white">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            <span>Simpan Draft</span>
                        </button>
                        <button type="submit" name="action" value="submit" class="btn-neo btn-neo-gold" id="btnSubmitFinal">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            <span>Kirim Permohonan Sekarang</span>
                        </button>
                    </div>
                </div>
            </div>

        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
    let currentStep = 1;
    const stepTitles = [
        'Identitas Pemohon',
        'Data Pasien & RS',
        'Status DTSEN & Sosial',
        'Unggah Dokumen',
        'Review Ringkasan & Kirim'
    ];

    // Data seluruh Desa/Kelurahan se-Kabupaten Cirebon
    const allDesas = @json($desas->map(fn($d) => ['id' => $d->id, 'nama_desa' => $d->nama_desa, 'kecamatan' => $d->kecamatan]));

    function filterDesaByKecamatan(selectedKecamatan, preselectedDesaId = null) {
        const desaSelect = document.getElementById('desa_kelurahan_id');
        desaSelect.innerHTML = '';

        if (!selectedKecamatan) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = '-- Pilih Kecamatan Terlebih Dahulu --';
            desaSelect.appendChild(opt);
            return;
        }

        const filtered = allDesas.filter(d => d.kecamatan.toLowerCase() === selectedKecamatan.toLowerCase());

        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = `-- Pilih Desa/Kelurahan (${filtered.length} Tersedia) --`;
        desaSelect.appendChild(defaultOpt);

        filtered.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.textContent = 'Desa/Kel. ' + d.nama_desa;
            if (preselectedDesaId && String(preselectedDesaId) === String(d.id)) {
                opt.selected = true;
            }
            desaSelect.appendChild(opt);
        });
    }

    function goToStep(step) {
        if (step > currentStep) {
            if (!validateStep(currentStep)) return;
        }

        // Hide all sections
        for (let i = 1; i <= 5; i++) {
            document.getElementById('step' + i).classList.remove('active');
            const deskNode = document.getElementById('deskStep' + i);
            if (deskNode) {
                deskNode.classList.remove('active');
                if (i < step) {
                    deskNode.classList.add('completed');
                } else {
                    deskNode.classList.remove('completed');
                }
            }
        }

        currentStep = step;
        document.getElementById('step' + step).classList.add('active');
        const activeDeskNode = document.getElementById('deskStep' + step);
        if (activeDeskNode) {
            activeDeskNode.classList.add('active');
        }

        // Update mobile step indicator
        document.getElementById('mobileStepBadge').textContent = 'Langkah ' + step + ' dari 5';
        document.getElementById('mobileStepTitle').textContent = stepTitles[step - 1];
        document.getElementById('mobileProgressFill').style.width = (step * 20) + '%';

        if (step === 5) {
            updateReviewSummary();
        }

        window.scrollTo({ top: 80, behavior: 'smooth' });
    }

    function jumpToStep(step) {
        if (step < currentStep) {
            goToStep(step);
        } else if (step > currentStep) {
            for (let s = currentStep; s < step; s++) {
                if (!validateStep(s)) {
                    if (s !== currentStep) {
                        goToStep(s);
                    }
                    return;
                }
            }
            goToStep(step);
        }
    }

    function validateStep(step) {
        if (step === 1) {
            const nik = document.getElementById('nik_pemohon').value.trim();
            const nama = document.getElementById('nama_pemohon').value.trim();
            const nohp = document.getElementById('nomor_telepon').value.trim();
            const kec = document.getElementById('select_kecamatan').value;
            const desa = document.getElementById('desa_kelurahan_id').value;
            const alamat = document.getElementById('alamat_pemohon').value.trim();

            if (!/^[0-9]{16}$/.test(nik)) {
                alert('NIK Pemohon wajib terdiri dari tepat 16 digit angka.');
                document.getElementById('nik_pemohon').focus();
                return false;
            }
            if (!nama || /[0-9]/.test(nama)) {
                alert('Nama lengkap pemohon wajib diisi dan tidak boleh mengandung angka.');
                document.getElementById('nama_pemohon').focus();
                return false;
            }
            if (!/^[0-9]{10,15}$/.test(nohp)) {
                alert('Nomor telepon / WhatsApp aktif wajib berupa 10 hingga 15 digit angka.');
                document.getElementById('nomor_telepon').focus();
                return false;
            }
            if (!kec) {
                alert('Silakan pilih Kecamatan domisili terlebih dahulu.');
                document.getElementById('select_kecamatan').focus();
                return false;
            }
            if (!desa) {
                alert('Silakan pilih Desa/Kelurahan domisili pemohon.');
                document.getElementById('desa_kelurahan_id').focus();
                return false;
            }
            if (!alamat) {
                alert('Alamat pemohon wajib diisi.');
                document.getElementById('alamat_pemohon').focus();
                return false;
            }
        } else if (step === 2) {
            const nikPasien = document.getElementById('nik_pasien').value.trim();
            const namaPasien = document.getElementById('nama_pasien').value.trim();
            const tempatLahir = document.getElementById('tempat_lahir').value.trim();
            const tglLahir = document.getElementById('tanggal_lahir').value;
            const alamatPasien = document.getElementById('alamat_pasien').value.trim();
            const nohpPasien = document.getElementById('nomor_telepon_pasien').value.trim();
            const rs = document.getElementById('nama_rumah_sakit').value.trim();
            const tglRawat = document.getElementById('tanggal_rawat_inap').value;

            if (!/^[0-9]{16}$/.test(nikPasien)) {
                alert('NIK Pasien wajib terdiri dari tepat 16 digit angka.');
                document.getElementById('nik_pasien').focus();
                return false;
            }
            if (!namaPasien || /[0-9]/.test(namaPasien)) {
                alert('Nama lengkap pasien wajib diisi dan tidak boleh mengandung angka.');
                document.getElementById('nama_pasien').focus();
                return false;
            }
            if (!tempatLahir || /[0-9]/.test(tempatLahir)) {
                alert('Tempat lahir pasien wajib diisi dan tidak boleh mengandung angka.');
                document.getElementById('tempat_lahir').focus();
                return false;
            }
            if (!tglLahir) {
                alert('Tanggal lahir pasien wajib diisi.');
                document.getElementById('tanggal_lahir').focus();
                return false;
            }
            if (!alamatPasien) {
                alert('Alamat lengkap pasien wajib diisi.');
                document.getElementById('alamat_pasien').focus();
                return false;
            }
            if (nohpPasien && !/^[0-9]{10,15}$/.test(nohpPasien)) {
                alert('Nomor telepon pasien harus berupa 10 hingga 15 digit angka.');
                document.getElementById('nomor_telepon_pasien').focus();
                return false;
            }
            if (!rs) {
                alert('Nama Rumah Sakit wajib diisi.');
                document.getElementById('nama_rumah_sakit').focus();
                return false;
            }
            if (!tglRawat) {
                alert('Tanggal mulai rawat inap wajib diisi.');
                document.getElementById('tanggal_rawat_inap').focus();
                return false;
            }
        } else if (step === 4) {
            const dtsen = document.getElementById('status_dtsen').value;
            const needSptm = ['desil_6', 'desil_7', 'desil_8', 'desil_9', 'desil_10', 'belum_tahu'].includes(dtsen);
            const requiredDocs = [
                { key: 'ktp_pasien', label: 'KTP Pasien / Pemohon' },
                { key: 'kartu_keluarga', label: 'Kartu Keluarga (KK)' },
                { key: 'surat_rawat_inap', label: 'Surat Keterangan Rawat Inap' },
                { key: 'foto_kondisi_pasien', label: 'Foto Kondisi Pasien' },
                { key: 'foto_rumah_pasien', label: 'Foto Rumah Pasien' },
                { key: 'bukti_dtsen', label: 'Bukti Cek DTSEN / DTKS' },
                { key: 'bukti_bukan_bpjs', label: 'Bukti Tidak Memiliki BPJS Aktif' },
            ];
            if (needSptm) {
                requiredDocs.push({ key: 'sptm_pribadi', label: 'Surat Pernyataan Tidak Mampu (SPTM) Pribadi' });
            }

            const missing = [];
            let firstMissingEl = null;

            requiredDocs.forEach(doc => {
                const input = document.getElementById('file_' + doc.key);
                const card = document.getElementById('card_' + doc.key);
                if (!input || !input.files || input.files.length === 0) {
                    missing.push(doc.label);
                    if (card) card.style.borderColor = 'var(--gov-red)';
                    if (!firstMissingEl && input) firstMissingEl = input;
                } else if (card) {
                    card.style.borderColor = '';
                }
            });

            if (missing.length > 0) {
                alert('Silakan unggah semua dokumen wajib terlebih dahulu sebelum melanjutkan ke Langkah 5.\n\nDokumen yang belum dipilih:\n- ' + missing.join('\n- '));
                if (firstMissingEl) {
                    firstMissingEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstMissingEl.focus();
                }
                return false;
            }
        }
        return true;
    }

    function handleHubunganChange(val) {
        if (val === 'diri_sendiri') {
            document.getElementById('copyPemohonCheckbox').checked = true;
            copyDataPemohonKePasien(true);
        } else {
            document.getElementById('copyPemohonCheckbox').checked = false;
        }
    }

    function copyDataPemohonKePasien(checked) {
        if (checked) {
            document.getElementById('nik_pasien').value = document.getElementById('nik_pemohon').value;
            document.getElementById('nama_pasien').value = document.getElementById('nama_pemohon').value;
            document.getElementById('alamat_pasien').value = document.getElementById('alamat_pemohon').value;
            document.getElementById('rt_pasien').value = document.getElementById('rt_pemohon').value;
            document.getElementById('rw_pasien').value = document.getElementById('rw_pemohon').value;
            document.getElementById('nomor_telepon_pasien').value = document.getElementById('nomor_telepon').value;
        }
    }

    function handleDesilChange(val) {
        const isHigh = ['desil_6','desil_7','desil_8','desil_9','desil_10','belum_tahu'].includes(val);
        const reqSpan = document.getElementById('reqEkonomi');
        const alertBox = document.getElementById('ekonomiAlert');

        if (isHigh) {
            reqSpan.style.display = 'inline';
            alertBox.style.display = 'flex';
        } else {
            reqSpan.style.display = 'none';
            alertBox.style.display = 'none';
        }
    }

    function handleFileSelected(key, input) {
        const preview = document.getElementById('preview_' + key);
        const card = document.getElementById('card_' + key);
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
            preview.className = 'upload-file-status selected';
            preview.innerHTML = `✓ ${file.name} (${sizeMb} MB)`;
            if (card) card.style.borderColor = 'var(--gov-green)';
        } else {
            preview.className = 'upload-file-status';
            preview.innerHTML = 'Belum dipilih';
            if (card) card.style.borderColor = '';
        }
    }

    function updateReviewSummary() {
        document.getElementById('rev_nama_pemohon').textContent = document.getElementById('nama_pemohon').value || '-';
        document.getElementById('rev_nik_pemohon').textContent = document.getElementById('nik_pemohon').value || '-';
        document.getElementById('rev_nama_pasien').textContent = document.getElementById('nama_pasien').value || '-';
        document.getElementById('rev_nik_pasien').textContent = document.getElementById('nik_pasien').value || '-';
        document.getElementById('rev_rumah_sakit').textContent = document.getElementById('nama_rumah_sakit').value || '-';
        document.getElementById('rev_tgl_rawat').textContent = document.getElementById('tanggal_rawat_inap').value || '-';

        const kecSelect = document.getElementById('select_kecamatan');
        const desaSelect = document.getElementById('desa_kelurahan_id');
        const kecText = kecSelect.value ? 'Kec. ' + kecSelect.value : '';
        const desaText = desaSelect.options[desaSelect.selectedIndex]?.text || '-';
        document.getElementById('rev_desa').textContent = desaText + (kecText ? ' (' + kecText + ')' : '');

        const desilSelect = document.getElementById('status_dtsen');
        document.getElementById('rev_dtsen').textContent = desilSelect.options[desilSelect.selectedIndex]?.text || '-';
    }

    function attachNumericOnly(el) {
        if (!el) return;
        el.addEventListener('keydown', function(e) {
            const allowed = ['Backspace', 'Tab', 'Enter', 'ArrowLeft', 'ArrowRight', 'Delete', 'Home', 'End'];
            if (allowed.includes(e.key) || e.ctrlKey || e.metaKey) return;
            if (e.key < '0' || e.key > '9') e.preventDefault();
        });
        el.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    function attachNoDigits(el) {
        if (!el) return;
        el.addEventListener('keydown', function(e) {
            if (!e.ctrlKey && !e.metaKey && !e.altKey && e.key >= '0' && e.key <= '9') {
                e.preventDefault();
            }
        });
        el.addEventListener('input', function() {
            this.value = this.value.replace(/[0-9]/g, '');
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        handleDesilChange(document.getElementById('status_dtsen').value);

        attachNumericOnly(document.getElementById('nik_pemohon'));
        attachNumericOnly(document.getElementById('nik_pasien'));
        attachNumericOnly(document.getElementById('nomor_telepon'));
        attachNumericOnly(document.getElementById('nomor_telepon_pasien'));
        attachNumericOnly(document.getElementById('rt_pemohon'));
        attachNumericOnly(document.getElementById('rw_pemohon'));
        attachNumericOnly(document.getElementById('rt_pasien'));
        attachNumericOnly(document.getElementById('rw_pasien'));

        attachNoDigits(document.getElementById('nama_pemohon'));
        attachNoDigits(document.getElementById('nama_pasien'));
        attachNoDigits(document.getElementById('tempat_lahir'));

        // Auto restore Kecamatan & Desa dari data tersimpan / old input
        const preselectedDesaId = "{{ old('desa_kelurahan_id', $profil->desa_kelurahan_id ?? '') }}";
        if (preselectedDesaId) {
            const found = allDesas.find(d => String(d.id) === String(preselectedDesaId));
            if (found) {
                const kecSelect = document.getElementById('select_kecamatan');
                kecSelect.value = found.kecamatan;
                filterDesaByKecamatan(found.kecamatan, found.id);
            }
        }
    });
</script>
@endsection