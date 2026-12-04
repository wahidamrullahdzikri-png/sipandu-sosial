@extends('layouts.guest')

@section('title', 'Pendaftaran Akun Masyarakat — SIPANDU SOSIAL Kabupaten Cirebon')

@section('content')
<div class="auth-container wide">
    <div class="neo-card">
        <div class="neo-card-header-stripe"></div>
        <div class="neo-card-header">
            <div style="margin-bottom: 12px;">
                <img src="{{ asset('assets/img/logo-dinsos.jpg') }}" alt="Logo Kabupaten Cirebon" style="width: 52px; height: 52px; object-fit: contain; filter: drop-shadow(1px 1px 0px #0f172a);">
            </div>
            <div class="auth-brand-badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <polyline points="17 11 19 13 23 9"></polyline>
                </svg>
                REGISTRASI AKUN PEMOHON JAMKESDA
            </div>

            <h1 class="auth-title">PENDAFTARAN MASYARAKAT</h1>
            <p class="auth-subtitle">Buat akun pemohon untuk mengakses layanan pengajuan bantuan JAMKESDA Kab. Cirebon</p>
        </div>

        <div class="neo-card-body">
            <!-- Information Banner -->
            <div class="gov-notice amber">
                <div style="font-weight: 700; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    Informasi Penting Pemohon:
                </div>
                Akun ini merupakan <strong>akun pemohon (pengurus pengajuan)</strong>. Data pasien yang membutuhkan bantuan JAMKESDA diisi saat membuat pengajuan di dalam sistem (pasien bisa diri sendiri atau anggota keluarga dalam Kartu Keluarga).
            </div>

            @if (session('error'))
                <div class="gov-notice red">
                    <strong>Pendaftaran Gagal:</strong> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST" autocomplete="on">
                @csrf

                <!-- Section 1: Identitas Pemohon -->
                <div style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid var(--surface-subtle);">
                    <div style="font-size: 0.85rem; font-weight: 800; color: var(--gov-navy); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px; display: flex; align-items: center; gap: 6px;">
                        <span style="background: var(--gov-navy); color: #fff; width: 22px; height: 22px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; font-size: 11px;">1</span>
                        Data Identitas Pemohon
                    </div>

                    <!-- NIK Pemohon -->
                    <div class="form-group">
                        <label for="nik" class="form-label">
                            <span>Nomor Induk Kependudukan (NIK) <span class="required-star">*</span></span>
                            <span id="nik-counter" style="font-size: 0.75rem; color: var(--ink-light); font-weight: normal;">0/16 digit</span>
                        </label>
                        <div class="form-input-wrap">
                            <input 
                                type="text" 
                                id="nik" 
                                name="nik" 
                                class="form-control @error('nik') is-invalid @enderror" 
                                value="{{ old('nik') }}" 
                                placeholder="Masukkan 16 digit NIK KTP Anda" 
                                maxlength="16"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                required 
                                autofocus
                            >
                        </div>
                        <div class="input-hint">Wajib 16 digit angka sesuai KTP resmi pemohon.</div>
                        @error('nik')
                            <div class="invalid-feedback">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Nama Lengkap Pemohon -->
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <span>Nama Lengkap (Sesuai KTP) <span class="required-star">*</span></span>
                        </label>
                        <div class="form-input-wrap">
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="form-control @error('name') is-invalid @enderror" 
                                value="{{ old('name') }}" 
                                placeholder="Nama lengkap tanpa gelar singkatan" 
                                required
                            >
                        </div>
                        <div class="input-hint">Hanya huruf dan spasi sesuai KTP resmi (tidak boleh mengandung angka).</div>
                        @error('name')
                            <div class="invalid-feedback">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Section 2: Kontak & Alamat -->
                <div style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid var(--surface-subtle);">
                    <div style="font-size: 0.85rem; font-weight: 800; color: var(--gov-navy); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px; display: flex; align-items: center; gap: 6px;">
                        <span style="background: var(--gov-navy); color: #fff; width: 22px; height: 22px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; font-size: 11px;">2</span>
                        Kontak & Alamat Tempat Tinggal
                    </div>

                    <div class="form-row two-col">
                        <!-- Nomor WhatsApp / Telepon -->
                        <div class="form-group">
                            <label for="nomor_telepon" class="form-label">
                                <span>Nomor WhatsApp / HP Aktif <span class="required-star">*</span></span>
                            </label>
                            <div class="form-input-wrap">
                                <input 
                                    type="tel" 
                                    id="nomor_telepon" 
                                    name="nomor_telepon" 
                                    class="form-control @error('nomor_telepon') is-invalid @enderror" 
                                    value="{{ old('nomor_telepon') }}" 
                                    placeholder="Contoh: 081234567890" 
                                    inputmode="numeric"
                                    pattern="[0-9]*"
                                    maxlength="15"
                                    required
                                >
                            </div>
                            <div class="input-hint">Hanya angka (10-15 digit) untuk pemberitahuan status verifikasi pengajuan berkas.</div>
                            @error('nomor_telepon')
                                <div class="invalid-feedback">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                    </svg>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <!-- Email (Opsional) -->
                        <div class="form-group">
                            <label for="email" class="form-label">
                                <span>Alamat Email <span style="font-weight: normal; color: var(--ink-light);">(Opsional)</span></span>
                            </label>
                            <div class="form-input-wrap">
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    value="{{ old('email') }}" 
                                    placeholder="nama@email.com (jika ada)"
                                >
                            </div>
                            <div class="input-hint">Dapat dikosongkan apabila tidak memiliki email.</div>
                            @error('email')
                                <div class="invalid-feedback">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                    </svg>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Alamat Lengkap Domisili -->
                    <div class="form-group">
                        <label for="alamat" class="form-label">
                            <span>Alamat Lengkap Pemohon (Sesuai KTP/KK) <span style="font-weight: normal; color: var(--ink-light);">(Opsional)</span></span>
                        </label>
                        <div class="form-input-wrap">
                            <textarea 
                                id="alamat" 
                                name="alamat" 
                                class="form-control @error('alamat') is-invalid @enderror" 
                                style="height: 72px; resize: vertical;"
                                placeholder="Jalan/Blok, RT/RW, Desa/Kelurahan, Kecamatan"
                            >{{ old('alamat') }}</textarea>
                        </div>
                        @error('alamat')
                            <div class="invalid-feedback">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Section 3: Keamanan & Akun -->
                <div style="margin-bottom: 24px;">
                    <div style="font-size: 0.85rem; font-weight: 800; color: var(--gov-navy); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px; display: flex; align-items: center; gap: 6px;">
                        <span style="background: var(--gov-navy); color: #fff; width: 22px; height: 22px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; font-size: 11px;">3</span>
                        Pengaturan Akun & Kata Sandi
                    </div>

                    <!-- Username -->
                    <div class="form-group">
                        <label for="username" class="form-label">
                            <span>Username Masuk <span class="required-star">*</span></span>
                        </label>
                        <div class="form-input-wrap">
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                class="form-control @error('username') is-invalid @enderror" 
                                value="{{ old('username') }}" 
                                placeholder="Contoh: ahmad cirebon" 
                                required
                            >
                        </div>
                        <div class="input-hint">Minimal 4 karakter, dapat menggunakan huruf, angka, atau spasi.</div>
                        @error('username')
                            <div class="invalid-feedback">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="form-row two-col">
                        <!-- Password -->
                        <div class="form-group">
                            <label for="password" class="form-label">
                                <span>Kata Sandi <span class="required-star">*</span></span>
                            </label>
                            <div class="form-input-wrap">
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="form-control has-trailing-icon @error('password') is-invalid @enderror" 
                                    placeholder="Minimal 6 karakter" 
                                    required 
                                    autocomplete="new-password"
                                >
                                <button 
                                    type="button" 
                                    class="btn-toggle-password" 
                                    onclick="togglePasswordVisibility('password', this)" 
                                    aria-label="Tampilkan kata sandi"
                                    title="Tampilkan kata sandi"
                                >
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                    </svg>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">
                                <span>Konfirmasi Kata Sandi <span class="required-star">*</span></span>
                            </label>
                            <div class="form-input-wrap">
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    class="form-control has-trailing-icon" 
                                    placeholder="Ulangi kata sandi" 
                                    required 
                                    autocomplete="new-password"
                                >
                                <button 
                                    type="button" 
                                    class="btn-toggle-password" 
                                    onclick="togglePasswordVisibility('password_confirmation', this)" 
                                    aria-label="Tampilkan kata sandi"
                                    title="Tampilkan kata sandi"
                                >
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-neo btn-neo-navy" style="margin-top: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    <span>Daftarkan Akun Pemohon</span>
                </button>
            </form>

            <!-- Already have account -->
            <div style="text-align: center; margin-top: 24px; padding-top: 18px; border-top: 2px dashed var(--border-subtle);">
                <p style="font-size: 0.9rem; color: var(--ink-muted); margin-bottom: 10px;">
                    Sudah pernah mendaftar akun sebelumnya?
                </p>
                <a href="{{ route('login') }}" class="btn-neo btn-neo-outline" style="height: 44px; font-size: 0.875rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <polyline points="10 17 15 12 10 7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    <span>Masuk ke Akun Anda</span>
                </a>
            </div>

            <!-- Back to Landing Link -->
            <div style="text-align: center; margin-top: 18px;">
                <a href="{{ route('landing') }}" class="neo-link" style="font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>Kembali ke Halaman Informasi JAMKESDA</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Realtime 16-digit NIK counter & numeric enforcement
    const nikInput = document.getElementById('nik');
    const nikCounter = document.getElementById('nik-counter');
    if (nikInput && nikCounter) {
        nikInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            const len = this.value.length;
            nikCounter.textContent = len + '/16 digit';
            if (len === 16) {
                nikCounter.style.color = 'var(--gov-green)';
                nikCounter.style.fontWeight = 'bold';
            } else {
                nikCounter.style.color = 'var(--ink-light)';
                nikCounter.style.fontWeight = 'normal';
            }
        });
    }

    // Blokir input angka pada Nama Lengkap (hanya huruf, spasi, tanda titik/petik/strip)
    const nameInput = document.getElementById('name');
    if (nameInput) {
        nameInput.addEventListener('keydown', function(e) {
            // Blokir tombol angka 0-9 dari keyboard biasa atau numpad
            if (!e.ctrlKey && !e.metaKey && !e.altKey) {
                if ((e.key >= '0' && e.key <= '9')) {
                    e.preventDefault();
                }
            }
        });
        nameInput.addEventListener('input', function() {
            // Hapus angka jika ter-paste atau ter-input
            this.value = this.value.replace(/[0-9]/g, '');
        });
    }

    // Blokir input huruf/simbol pada Nomor WhatsApp (hanya angka)
    const phoneInput = document.getElementById('nomor_telepon');
    if (phoneInput) {
        phoneInput.addEventListener('keydown', function(e) {
            const allowed = ['Backspace', 'Tab', 'Enter', 'ArrowLeft', 'ArrowRight', 'Delete', 'Home', 'End'];
            if (allowed.includes(e.key) || e.ctrlKey || e.metaKey) {
                return;
            }
            if (e.key < '0' || e.key > '9') {
                e.preventDefault();
            }
        });
        phoneInput.addEventListener('input', function() {
            // Hapus karakter non-angka jika ter-paste
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
</script>
@endpush
