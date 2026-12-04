@extends('layouts.superadmin')

@section('title', 'Pengaturan Sistem')
@section('page-title', 'Konfigurasi Parameter Sistem')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">

    <!-- Top Header -->
    <div style="margin-bottom: 22px;">
        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">
            Konfigurasi & Parameter Sistem
        </h2>
        <p style="color: var(--text-subtle); font-size: 0.85rem; margin: 0;">
            Pengaturan umum instansi Dinas Sosial Kabupaten Cirebon dan parameter operasional aplikasi SIPANDU SOSIAL.
        </p>
    </div>

    <!-- Main Glass Form Panel -->
    <div class="glass-panel" style="padding: 28px;">
        <form action="{{ route('superadmin.pengaturan.update') }}" method="POST">
            @csrf
            @method('PUT')

            <!-- 1. Identitas Instansi & Pejabat -->
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--glass-border-subtle);">
                <span style="color: var(--glass-cyan); font-size: 1.1rem;">🏛️</span>
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1rem; font-weight: 700; color: var(--text-pure); margin: 0;">
                    1. Identitas Instansi & Pejabat Penandatangan Rekomendasi
                </h3>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Nama Instansi <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="dinas_nama" value="{{ $settings['dinas_nama'] ?? 'Dinas Sosial Kabupaten Cirebon' }}" required class="glass-input">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Wilayah Kabupaten <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="kabupaten" value="{{ $settings['kabupaten'] ?? 'Kabupaten Cirebon' }}" required class="glass-input">
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                    Alamat Kantor Dinas Sosial <span style="color: var(--glass-rose)">*</span>
                </label>
                <input type="text" name="dinas_alamat" value="{{ $settings['dinas_alamat'] ?? '' }}" required class="glass-input">
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Nomor Telepon Layanan <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="dinas_telepon" value="{{ $settings['dinas_telepon'] ?? '' }}" required class="glass-input">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Email Layanan <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="email" name="dinas_email" value="{{ $settings['dinas_email'] ?? '' }}" required class="glass-input">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 14px; margin-bottom: 28px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Nama Kepala Dinas Sosial <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="kepala_dinas_nama" value="{{ $settings['kepala_dinas_nama'] ?? '' }}" required class="glass-input">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        NIP Kepala Dinas <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="kepala_dinas_nip" value="{{ $settings['kepala_dinas_nip'] ?? '' }}" required class="glass-input">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Pangkat / Golongan <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="kepala_dinas_pangkat" value="{{ $settings['kepala_dinas_pangkat'] ?? '' }}" required class="glass-input">
                </div>
            </div>

            <!-- 2. Parameter Berkas & Teknis -->
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--glass-border-subtle);">
                <span style="color: var(--glass-emerald); font-size: 1.1rem;">⚙️</span>
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1rem; font-weight: 700; color: var(--text-pure); margin: 0;">
                    2. Parameter Berkas & Lingkungan Server
                </h3>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 26px;">
                <div class="glass-panel glass-panel-sm" style="padding: 16px; background: var(--glass-emerald-bg); border-color: var(--glass-emerald-border);">
                    <span style="color: var(--text-muted); display: block; font-size: 0.72rem; text-transform: uppercase; font-weight: 700;">Maksimal Ukuran File</span>
                    <strong style="color: var(--glass-emerald); font-size: 1.15rem; font-family: 'Space Grotesk', sans-serif;">{{ $settings['max_file_size'] ?? '2 MB' }}</strong>
                </div>
                <div class="glass-panel glass-panel-sm" style="padding: 16px; background: var(--glass-cyan-bg); border-color: var(--glass-cyan-border);">
                    <span style="color: var(--text-muted); display: block; font-size: 0.72rem; text-transform: uppercase; font-weight: 700;">Format File Diizinkan</span>
                    <strong style="color: var(--glass-cyan); font-size: 1rem; font-family: 'Space Grotesk', sans-serif;">{{ $settings['allowed_formats'] ?? 'PDF, JPG, PNG' }}</strong>
                </div>
                <div class="glass-panel glass-panel-sm" style="padding: 16px; background: var(--glass-amber-bg); border-color: var(--glass-amber-border);">
                    <span style="color: var(--text-muted); display: block; font-size: 0.72rem; text-transform: uppercase; font-weight: 700;">Environment Status</span>
                    <strong style="color: var(--glass-amber); font-size: 1rem; font-family: 'Space Grotesk', sans-serif;">{{ strtoupper($settings['app_env'] ?? 'PRODUCTION') }}</strong>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end;">
                <button type="submit" class="glass-btn glass-btn-primary" style="padding: 10px 26px;">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>Simpan Konfigurasi Sistem</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection