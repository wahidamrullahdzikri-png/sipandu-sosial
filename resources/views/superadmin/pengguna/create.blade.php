@extends('layouts.superadmin')

@section('title', 'Tambah Pengguna Baru')
@section('page-title', 'Tambah Akun Pengguna')

@section('content')
<div style="max-width: 820px; margin: 0 auto;">

    <!-- Top Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">
                Tambah Akun Pengguna Baru
            </h2>
            <p style="color: var(--text-subtle); font-size: 0.85rem; margin: 0;">
                Buat akun untuk Admin Puskesos Desa, Admin Dinas Sosial, Super Admin, atau Masyarakat.
            </p>
        </div>
        <a href="{{ route('superadmin.pengguna.index') }}" class="glass-btn glass-btn-sm">
            &larr; Kembali
        </a>
    </div>

    <!-- Main Glass Form -->
    <div class="glass-panel" style="padding: 28px;">
        <form action="{{ route('superadmin.pengguna.store') }}" method="POST">
            @csrf

            <!-- Role Selection (Glass Highlight) -->
            <div style="margin-bottom: 22px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--glass-cyan); margin-bottom: 8px;">
                    Pilih Peran / Hak Akses Pengguna <span style="color: var(--glass-rose)">*</span>
                </label>
                <select name="role" id="roleSelect" onchange="handleRoleChange(this.value)" required class="glass-select" style="font-size: 0.95rem; font-weight: 600;">
                    <option value="puskesos" {{ old('role') === 'puskesos' ? 'selected' : '' }}>🏢 Admin Puskesos Desa (Verifikator Wilayah)</option>
                    <option value="dinsos" {{ old('role') === 'dinsos' ? 'selected' : '' }}>🏛️ Admin Dinas Sosial (Linjamsos)</option>
                    <option value="superadmin" {{ old('role') === 'superadmin' ? 'selected' : '' }}>⚡ Super Administrator (Konsol Utama)</option>
                    <option value="masyarakat" {{ old('role') === 'masyarakat' ? 'selected' : '' }}>👤 Masyarakat Umum (Pemohon)</option>
                </select>
            </div>

            <!-- Bidang Tambahan: Khusus Puskesos (Pilih Desa) -->
            <div id="puskesosFields" class="glass-panel glass-panel-sm" style="background: rgba(52, 211, 153, 0.08); border-color: var(--glass-emerald-border); padding: 18px; margin-bottom: 22px;">
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 0.9rem; font-weight: 700; color: var(--glass-emerald); margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                    <span>📍 Penugasan Wilayah Desa Binaan</span>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; margin-bottom: 14px;">
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                            Pilih Kecamatan <span style="color: var(--glass-rose)">*</span>
                        </label>
                        <select id="select_kecamatan_puskesos" class="glass-select" onchange="filterDesaPuskesos(this.value)">
                            <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
                            @foreach (\App\Support\WilayahCirebon::getKecamatanList() as $kec)
                                <option value="{{ $kec }}">{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                            Pilih Desa / Kelurahan Penugasan <span style="color: var(--glass-rose)">*</span>
                        </label>
                        <select name="desa_kelurahan_id" id="desa_kelurahan_id" class="glass-select">
                            <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Jabatan di Puskesos</label>
                    <input type="text" name="jabatan_puskesos" value="{{ old('jabatan_puskesos', 'Admin Puskesos') }}" class="glass-input" placeholder="Contoh: Petugas Verifikator Puskesos">
                </div>
            </div>

            <!-- Bidang Tambahan: Khusus Dinsos -->
            <div id="dinsosFields" class="glass-panel glass-panel-sm" style="display: none; background: rgba(192, 132, 252, 0.08); border-color: var(--glass-purple-border); padding: 18px; margin-bottom: 22px;">
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 0.9rem; font-weight: 700; color: var(--glass-purple); margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                    <span>🏛️ Informasi Staf Dinas Sosial</span>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">NIP Pegawai</label>
                        <input type="text" name="nip_dinsos" value="{{ old('nip_dinsos') }}" class="glass-input" placeholder="19xxxxxxxxxxxxxxxx">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Jabatan di Dinas</label>
                        <input type="text" name="jabatan_dinsos" value="{{ old('jabatan_dinsos', 'Staf Bidang Linjamsos') }}" class="glass-input">
                    </div>
                </div>
            </div>

            <!-- Data Akun Utama -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Nama Lengkap <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="glass-input" placeholder="Nama lengkap petugas">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Username Login <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="username" value="{{ old('username') }}" required class="glass-input" placeholder="contoh: admin_talun">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Password Awal <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="password" name="password" required class="glass-input" placeholder="Minimal 6 karakter">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}" class="glass-input" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 22px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Email (opsional)</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="glass-input" placeholder="petugas@cirebonkab.go.id">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">NIK (opsional)</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" class="glass-input" placeholder="16 digit angka KTP">
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 0.85rem; color: var(--text-pure);">
                    <input type="checkbox" name="is_active" value="1" checked style="width: 18px; height: 18px; accent-color: var(--glass-cyan);">
                    <span>Status Akun Langsung Aktif</span>
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <a href="{{ route('superadmin.pengguna.index') }}" class="glass-btn">Batal</a>
                <button type="submit" class="glass-btn glass-btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>Simpan Pengguna Baru</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
    const allDesas = @json($desas->map(fn($d) => ['id' => $d->id, 'nama_desa' => $d->nama_desa, 'kecamatan' => $d->kecamatan]));

    function filterDesaPuskesos(selectedKecamatan, preselectedDesaId = null) {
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
            opt.textContent = 'Desa ' + d.nama_desa;
            if (preselectedDesaId && String(preselectedDesaId) === String(d.id)) {
                opt.selected = true;
            }
            desaSelect.appendChild(opt);
        });
    }

    function handleRoleChange(role) {
        document.getElementById('puskesosFields').style.display = (role === 'puskesos') ? 'block' : 'none';
        document.getElementById('dinsosFields').style.display = (role === 'dinsos') ? 'block' : 'none';
    }

    document.addEventListener('DOMContentLoaded', function() {
        handleRoleChange(document.getElementById('roleSelect').value);

        const preselectedDesaId = "{{ old('desa_kelurahan_id') }}";
        if (preselectedDesaId) {
            const found = allDesas.find(d => String(d.id) === String(preselectedDesaId));
            if (found) {
                const kecSelect = document.getElementById('select_kecamatan_puskesos');
                kecSelect.value = found.kecamatan;
                filterDesaPuskesos(found.kecamatan, found.id);
            }
        }
    });
</script>
@endsection