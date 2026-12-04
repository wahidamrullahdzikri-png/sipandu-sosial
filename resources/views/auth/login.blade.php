@extends('layouts.guest')

@section('title', 'Masuk — SIPANDU SOSIAL Kabupaten Cirebon')

@section('content')
<div class="auth-container">
    <div class="neo-card">
        <div class="neo-card-header-stripe"></div>
        <div class="neo-card-header">
            <div style="margin-bottom: 12px;">
                <img src="{{ asset('assets/img/logo-dinsos.jpg') }}" alt="Logo Kabupaten Cirebon" style="width: 52px; height: 52px; object-fit: contain; filter: drop-shadow(1px 1px 0px #0f172a);">
            </div>
            <div class="auth-brand-badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
                PORTAL RESMI PELAYANAN JAMKESDA
            </div>

            <h1 class="auth-title">MASUK SIPANDU SOSIAL</h1>
            <p class="auth-subtitle">Sistem Pelayanan & Pendataan Sosial Terpadu Kabupaten Cirebon</p>
        </div>

        <div class="neo-card-body">
            @if (session('status'))
                <div class="gov-notice green">
                    <strong>Pemberitahuan:</strong> {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="gov-notice red">
                    <strong>Gagal Masuk:</strong> {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="gov-notice green">
                    <strong>Berhasil:</strong> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" autocomplete="on">
                @csrf

                <!-- Username or NIK -->
                <div class="form-group">
                    <label for="login" class="form-label">
                        <span>Username atau NIK <span class="required-star">*</span></span>
                    </label>
                    <div class="form-input-wrap">
                        <input 
                            type="text" 
                            id="login" 
                            name="login" 
                            class="form-control @error('login') is-invalid @enderror" 
                            value="{{ old('login') }}" 
                            placeholder="Masukkan 16 digit NIK atau Username" 
                            required 
                            autofocus 
                            autocomplete="username"
                        >
                    </div>
                    <div class="input-hint">Masyarakat dapat menggunakan 16 digit NIK KTP atau Username pendaftaran.</div>
                    @error('login')
                        <div class="invalid-feedback">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <div class="form-label">
                        <span>Kata Sandi (Password) <span class="required-star">*</span></span>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="neo-link" style="font-size: 0.8rem;">Lupa kata sandi?</a>
                        @endif
                    </div>
                    <div class="form-input-wrap">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control has-trailing-icon @error('password') is-invalid @enderror" 
                            placeholder="Masukkan kata sandi Anda" 
                            required 
                            autocomplete="current-password"
                        >
                        <button 
                            type="button" 
                            class="btn-toggle-password" 
                            onclick="togglePasswordVisibility('password', this)" 
                            aria-label="Tampilkan password"
                            title="Tampilkan password"
                        >
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="form-group" style="margin-bottom: 24px;">
                    <label class="form-check">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat sesi saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-neo btn-neo-navy">
                    <span>Masuk ke Akun</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <!-- Register Box Link -->
            <div style="text-align: center; padding-top: 16px; border-top: 2px dashed var(--border-subtle);">
                <p style="font-size: 0.9rem; color: var(--ink-muted); margin-bottom: 12px;">
                    Belum memiliki akun pemohon JAMKESDA?
                </p>
                <a href="{{ route('register') }}" class="btn-neo btn-neo-outline" style="height: 44px; font-size: 0.875rem;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    <span>Daftar Akun Masyarakat Sekarang</span>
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
