@extends('layouts.puskesos')

@section('title', 'Profil Petugas & Data Desa')
@section('page-title', 'Profil Petugas & Wilayah Tugas')
@section('page-subtitle', 'Informasi Akun Verifikator Puskesos Desa')

@section('content')
    <div style="max-width: 900px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
        <!-- Kartu Identitas Desa Binaan -->
        <div class="glass-card" style="padding: 24px; border-left: 5px solid var(--accent-cyan);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px;">
                <div>
                    <span style="font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: var(--accent-cyan);">
                        WILAYAH BINAAN TUGAS RESMI
                    </span>
                    <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.5rem; font-weight: 700; color: var(--navy-deep); margin-top: 4px;">
                        Desa {{ $desa->nama_desa ?? '-' }}
                    </h2>
                    <div style="font-size: 0.85rem; color: var(--slate-muted); margin-top: 4px;">
                        Kecamatan {{ $desa->kecamatan ?? '-' }}, Kabupaten Cirebon, Jawa Barat
                    </div>
                </div>

                <div style="padding: 10px 16px; background: rgba(255, 255, 255, 0.8); border: 1px solid var(--glass-border-subtle); border-radius: 8px; text-align: right;">
                    <div style="font-size: 0.72rem; color: var(--slate-muted);">Kode Wilayah:</div>
                    <div style="font-family: 'Space Mono', monospace; font-weight: 700; color: var(--navy-deep); font-size: 0.95rem;">
                        {{ $desa->kode_desa ?? '-' }}
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--glass-border-subtle);">
                <div>
                    <div style="font-size: 0.72rem; color: var(--slate-muted); text-transform: uppercase; font-weight: 700;">Nama Kuwu / Lurah:</div>
                    <div style="font-size: 0.9rem; font-weight: 700; color: var(--navy-deep); margin-top: 2px;">
                        {{ $desa->nama_kuwu_lurah ?? '-' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.72rem; color: var(--slate-muted); text-transform: uppercase; font-weight: 700;">Alamat Kantor Balai Desa:</div>
                    <div style="font-size: 0.85rem; color: var(--slate-charcoal); margin-top: 2px;">
                        {{ $desa->alamat_kantor ?? '-' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 0.72rem; color: var(--slate-muted); text-transform: uppercase; font-weight: 700;">Telepon Kantor:</div>
                    <div style="font-size: 0.85rem; color: var(--slate-charcoal); margin-top: 2px;">
                        {{ $desa->telepon_kantor ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulir Update Profil Petugas -->
        <div class="glass-card" style="padding: 26px;">
            <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.15rem; font-weight: 700; color: var(--navy-deep); margin-bottom: 6px;">
                Pengaturan Profil Petugas Puskesos
            </h3>
            <p style="font-size: 0.8rem; color: var(--slate-muted); margin-bottom: 20px;">
                Perbarui nama, kontak telepon / WhatsApp, serta kata sandi akun verifikator
            </p>

            <form method="POST" action="{{ route('puskesos.profil.update') }}">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 16px;">
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Nama Lengkap Petugas <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->name) }}" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Username Akun
                        </label>
                        <input type="text" value="{{ $user->username }}" class="glass-input" disabled style="background: rgba(241, 245, 249, 0.7); cursor: not-allowed;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 22px;">
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Alamat Email <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Nomor Telepon / WhatsApp <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="text" name="nomor_hp" value="{{ old('nomor_hp', $adminPuskesos->nomor_hp ?? $user->nomor_telepon) }}" class="glass-input" required>
                    </div>
                </div>

                <div style="padding-top: 18px; border-top: 1.5px solid var(--glass-border-subtle); margin-bottom: 20px;">
                    <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 0.95rem; font-weight: 700; color: var(--navy-deep); margin-bottom: 4px;">
                        Ubah Kata Sandi (Opsional)
                    </h4>
                    <p style="font-size: 0.76rem; color: var(--slate-muted); margin-bottom: 14px;">
                        Kosongkan bagian ini jika Anda tidak ingin mengubah kata sandi.
                    </p>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px;">
                        <div>
                            <label style="font-size: 0.78rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 4px;">
                                Kata Sandi Lama
                            </label>
                            <input type="password" name="password_lama" class="glass-input" placeholder="••••••••">
                        </div>
                        <div>
                            <label style="font-size: 0.78rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 4px;">
                                Kata Sandi Baru
                            </label>
                            <input type="password" name="password_baru" class="glass-input" placeholder="Min. 6 karakter">
                        </div>
                        <div>
                            <label style="font-size: 0.78rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 4px;">
                                Konfirmasi Kata Sandi Baru
                            </label>
                            <input type="password" name="password_baru_confirmation" class="glass-input" placeholder="Ulangi kata sandi baru">
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn-glass btn-glass-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Simpan Perubahan Profil</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

