@extends('layouts.puskesos')

@section('title', 'Profil Petugas & Data Desa')
@section('page-title', 'Profil Petugas & Wilayah Tugas')
@section('page-subtitle', 'Informasi Akun Verifikator Puskesos Desa')

@section('content')
    <div style="max-width: 920px; margin: 0 auto; display: flex; flex-direction: column; gap: 28px;">
        <!-- Kartu Identitas Desa Binaan -->
        <div class="glass-card" style="padding: 28px; border-left: 6px solid #0284c7;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
                <div>
                    <span style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px; color: #0284c7; font-family: 'JetBrains Mono', monospace;">
                        WILAYAH BINAAN TUGAS RESMI
                    </span>
                    <h2 style="font-size: 1.6rem; font-weight: 800; color: #0f172a; margin-top: 4px; letter-spacing: -0.3px;">
                        Desa {{ $desa->nama_desa ?? '-' }}
                    </h2>
                    <div style="font-size: 0.88rem; color: #475569; margin-top: 4px; font-weight: 600;">
                        Kecamatan {{ $desa->kecamatan ?? '-' }}, Kabupaten Cirebon, Jawa Barat
                    </div>
                </div>

                <div style="padding: 12px 18px; background: rgba(255, 255, 255, 0.95); border: 2px solid #0f172a; border-radius: 12px; box-shadow: 2.5px 2.5px 0 #0f172a; text-align: right;">
                    <div style="font-size: 0.72rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Kode Wilayah:</div>
                    <div style="font-family: 'JetBrains Mono', monospace; font-weight: 800; color: #0f172a; font-size: 1.05rem;">
                        {{ $desa->kode_desa ?? '-' }}
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-top: 22px; padding-top: 18px; border-top: 2px dashed rgba(15, 23, 42, 0.15);">
                <div>
                    <div style="font-size: 0.72rem; color: #64748b; text-transform: uppercase; font-weight: 800;">Nama Kuwu / Lurah:</div>
                    <div style="font-size: 0.95rem; font-weight: 800; color: #0f172a; margin-top: 3px;">
                        {{ $desa->nama_kuwu_lurah ?? '-' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.72rem; color: #64748b; text-transform: uppercase; font-weight: 800;">Alamat Kantor Balai Desa:</div>
                    <div style="font-size: 0.88rem; color: #334155; margin-top: 3px; font-weight: 600;">
                        {{ $desa->alamat_kantor ?? '-' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.72rem; color: #64748b; text-transform: uppercase; font-weight: 800;">Telepon Kantor:</div>
                    <div style="font-size: 0.88rem; color: #334155; margin-top: 3px; font-weight: 600;">
                        {{ $desa->telepon_kantor ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulir Update Profil Petugas -->
        <div class="glass-card" style="padding: 28px;">
            <h3 style="font-size: 1.2rem; font-weight: 800; color: #0f172a; margin-bottom: 4px; letter-spacing: -0.2px;">
                Pengaturan Profil Petugas Puskesos
            </h3>
            <p style="font-size: 0.84rem; color: #64748b; margin-bottom: 24px;">
                Perbarui nama, kontak telepon / WhatsApp, serta kata sandi akun verifikator Anda.
            </p>

            <form method="POST" action="{{ route('puskesos.profil.update') }}">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 18px;">
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 800; color: #0f172a; display: block; margin-bottom: 6px;">
                            Nama Lengkap Petugas <span style="color: #e11d48;">*</span>
                        </label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->name) }}" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 800; color: #0f172a; display: block; margin-bottom: 6px;">
                            Username Akun
                        </label>
                        <input type="text" value="{{ $user->username }}" class="glass-input" disabled style="background: rgba(241, 245, 249, 0.9); cursor: not-allowed; font-family: 'JetBrains Mono', monospace; font-weight: 700;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 800; color: #0f172a; display: block; margin-bottom: 6px;">
                            Alamat Email <span style="color: #e11d48;">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 800; color: #0f172a; display: block; margin-bottom: 6px;">
                            Nomor Telepon / WhatsApp <span style="color: #e11d48;">*</span>
                        </label>
                        <input type="text" name="nomor_hp" value="{{ old('nomor_hp', $adminPuskesos->nomor_hp ?? $user->nomor_telepon) }}" class="glass-input" required>
                    </div>
                </div>

                <!-- Ganti Password -->
                <div style="padding-top: 22px; border-top: 2px dashed rgba(15, 23, 42, 0.15); margin-bottom: 24px;">
                    <h4 style="font-size: 1rem; font-weight: 800; color: #0f172a; margin-bottom: 6px;">
                        Ganti Kata Sandi (Opsional)
                    </h4>
                    <p style="font-size: 0.8rem; color: #64748b; margin-bottom: 18px;">
                        Biarkan kosong bila Anda tidak bermaksud mengubah kata sandi login.
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                        <div>
                            <label style="font-size: 0.78rem; font-weight: 800; color: #0f172a; display: block; margin-bottom: 6px;">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" class="glass-input" placeholder="••••••••">
                        </div>
                        <div>
                            <label style="font-size: 0.78rem; font-weight: 800; color: #0f172a; display: block; margin-bottom: 6px;">Kata Sandi Baru</label>
                            <input type="password" name="new_password" class="glass-input" placeholder="••••••••">
                        </div>
                        <div>
                            <label style="font-size: 0.78rem; font-weight: 800; color: #0f172a; display: block; margin-bottom: 6px;">Ulangi Sandi Baru</label>
                            <input type="password" name="new_password_confirmation" class="glass-input" placeholder="••••••••">
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn-glass btn-glass-primary" style="padding: 12px 28px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
