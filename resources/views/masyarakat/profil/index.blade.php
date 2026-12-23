@extends('layouts.masyarakat')

@section('title', 'Profil Akun Saya')

@section('styles')
<style>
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

    .form-grid-4 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    @media (min-width: 640px) {
        .form-grid-4 {
            grid-template-columns: 1fr 1fr 2fr 2fr;
        }
    }

    .user-profile-header {
        display: flex;
        align-items: center;
        gap: 16px;
        padding-bottom: 20px;
        margin-bottom: 20px;
        border-bottom: 2px solid #e2e8f0;
    }

    .profile-avatar-large {
        width: 64px;
        height: 64px;
        border-radius: 4px;
        background: var(--gov-navy);
        color: #ffffff;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.8rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--gov-border);
        box-shadow: var(--shadow-hard-sm);
        flex-shrink: 0;
    }
</style>
@endsection

@section('content')
<div style="max-width: 800px; margin: 0 auto;">

    <!-- Title -->
    <div style="margin-bottom: 20px;">
        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 4px;">
            Profil & Pengaturan Akun
        </h2>
        <p style="color: var(--gov-muted); font-size: 0.85rem; margin: 0;">
            Data identitas profil Anda digunakan sebagai acuan pengisian otomatis pada formulir permohonan JAMKESDA.
        </p>
    </div>

    <!-- Main Card -->
    <div class="neo-card">
        <form action="{{ route('masyarakat.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <!-- User Info Header -->
            <div class="user-profile-header">
                <div class="profile-avatar-large">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.2rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 4px;">
                        {{ $user->name }}
                    </h3>
                    <div style="font-size: 0.82rem; color: var(--gov-muted);">
                        <span>NIK: <strong style="color: var(--gov-navy);">{{ $user->nik }}</strong></span>
                        <span style="margin: 0 6px;">•</span>
                        <span>Username: <strong>{{ $user->username }}</strong></span>
                    </div>
                </div>
            </div>

            <!-- Identitas Diri -->
            <div class="form-grid-2">
                <div class="neo-form-group">
                    <label class="neo-label">Nama Lengkap <span class="req">*</span></label>
                    <input type="text" id="profil_name" name="name" value="{{ old('name', $user->name) }}" required class="neo-input" placeholder="Nama lengkap sesuai KTP">
                    <div class="neo-hint">Hanya huruf dan spasi (tidak boleh mengandung angka).</div>
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">Nomor Telepon / WhatsApp <span class="req">*</span></label>
                    <input type="tel" id="profil_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $user->nomor_telepon) }}" inputmode="numeric" pattern="[0-9]*" maxlength="15" required class="neo-input" placeholder="Contoh: 081234567890">
                    <div class="neo-hint">Hanya angka (10-15 digit).</div>
                </div>
            </div>

            <div class="neo-form-group">
                <label class="neo-label">Alamat Email (opsional)</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="nama@email.com" class="neo-input">
            </div>

            <div class="neo-form-group">
                <label class="neo-label">Alamat Domisili KTP</label>
                <textarea name="alamat" rows="2" class="neo-textarea" placeholder="Nama blok, jalan, dusun...">{{ old('alamat', $profil->alamat ?? '') }}</textarea>
            </div>

            <div class="form-grid-4">
                <div class="neo-form-group">
                    <label class="neo-label">RT</label>
                    <input type="text" id="profil_rt" name="rt" value="{{ old('rt', $profil->rt ?? '') }}" inputmode="numeric" pattern="[0-9]*" maxlength="5" placeholder="001" class="neo-input">
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">RW</label>
                    <input type="text" id="profil_rw" name="rw" value="{{ old('rw', $profil->rw ?? '') }}" inputmode="numeric" pattern="[0-9]*" maxlength="5" placeholder="002" class="neo-input">
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">Desa / Kelurahan</label>
                    <input type="text" id="profil_kelurahan" name="kelurahan" value="{{ old('kelurahan', $profil->kelurahan ?? '') }}" placeholder="Nama Desa" class="neo-input">
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">Kecamatan</label>
                    <input type="text" id="profil_kecamatan" name="kecamatan" value="{{ old('kecamatan', $profil->kecamatan ?? '') }}" placeholder="Nama Kecamatan" class="neo-input">
                </div>
            </div>

            <!-- Ganti Password -->
            <div style="border-top: 2px solid #e2e8f0; padding-top: 20px; margin-top: 10px; margin-bottom: 24px;">
                <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 1rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>Ganti Kata Sandi (Opsional)</span>
                </h4>
                <p style="font-size: 0.8rem; color: var(--gov-muted); margin-bottom: 14px;">
                    Biarkan kolom di bawah ini kosong jika Anda tidak ingin mengubah kata sandi akun.
                </p>

                <div class="form-grid-2">
                    <div class="neo-form-group">
                        <label class="neo-label">Kata Sandi Baru</label>
                        <input type="password" name="password_baru" placeholder="Minimal 6 karakter" class="neo-input">
                    </div>
                    <div class="neo-form-group">
                        <label class="neo-label">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_baru_confirmation" placeholder="Ulangi kata sandi baru" class="neo-input">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-neo btn-neo-gold">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                <span>Simpan Perubahan Profil</span>
            </button>
        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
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
        attachNoDigits(document.getElementById('profil_name'));
        attachNoDigits(document.getElementById('profil_kelurahan'));
        attachNoDigits(document.getElementById('profil_kecamatan'));

        attachNumericOnly(document.getElementById('profil_telepon'));
        attachNumericOnly(document.getElementById('profil_rt'));
        attachNumericOnly(document.getElementById('profil_rw'));

        const form = document.querySelector('form[action*="profil"]');
        if (form) {
            form.addEventListener('submit', function(e) {
                const nameVal = document.getElementById('profil_name').value.trim();
                const telVal = document.getElementById('profil_telepon').value.trim();

                if (!nameVal || /[0-9]/.test(nameVal)) {
                    e.preventDefault();
                    alert('Nama lengkap wajib diisi dan tidak boleh mengandung angka.');
                    document.getElementById('profil_name').focus();
                    return;
                }
                if (!/^[0-9]{10,15}$/.test(telVal)) {
                    e.preventDefault();
                    alert('Nomor telepon / WhatsApp wajib berupa 10 hingga 15 digit angka.');
                    document.getElementById('profil_telepon').focus();
                }
            });
        }
    });
</script>
@endsection