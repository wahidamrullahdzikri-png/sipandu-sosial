@extends('layouts.superadmin')

@section('title', 'Edit Pengguna ' . $pengguna->name)
@section('page-title', 'Edit Data Pengguna')

@section('content')
<div style="max-width: 820px; margin: 0 auto;">

    <!-- Top Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">
                Edit Pengguna: {{ $pengguna->name }}
            </h2>
            <span class="glass-badge glass-badge-cyan">{{ $pengguna->getRoleLabel() }}</span>
        </div>
        <a href="{{ route('superadmin.pengguna.index') }}" class="glass-btn glass-btn-sm">
            &larr; Kembali
        </a>
    </div>

    <!-- Main Glass Form -->
    <div class="glass-panel" style="padding: 28px;">
        <form action="{{ route('superadmin.pengguna.update', $pengguna->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Nama Lengkap <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $pengguna->name) }}" required class="glass-input">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Username Login <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="username" value="{{ old('username', $pengguna->username) }}" required class="glass-input">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $pengguna->nomor_telepon) }}" class="glass-input">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Email</label>
                    <input type="email" name="email" value="{{ old('email', $pengguna->email) }}" class="glass-input">
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">NIK KTP</label>
                <input type="text" name="nik" value="{{ old('nik', $pengguna->nik) }}" maxlength="16" class="glass-input">
            </div>

            <!-- Role specific fields -->
            @if ($pengguna->role === 'puskesos')
                <div class="glass-panel glass-panel-sm" style="background: rgba(52, 211, 153, 0.08); border-color: var(--glass-emerald-border); padding: 18px; margin-bottom: 22px;">
                    <div style="font-family: 'Space Grotesk', sans-serif; font-size: 0.9rem; font-weight: 700; color: var(--glass-emerald); margin-bottom: 12px;">
                        📍 Penugasan Wilayah Desa Binaan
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
                        <input type="text" name="jabatan_puskesos" value="{{ old('jabatan_puskesos', $pengguna->adminPuskesos?->jabatan) }}" class="glass-input">
                    </div>
                </div>
            @elseif ($pengguna->role === 'dinsos')
                <div class="glass-panel glass-panel-sm" style="background: rgba(192, 132, 252, 0.08); border-color: var(--glass-purple-border); padding: 18px; margin-bottom: 22px;">
                    <div style="font-family: 'Space Grotesk', sans-serif; font-size: 0.9rem; font-weight: 700; color: var(--glass-purple); margin-bottom: 12px;">
                        🏛️ Informasi Staf Dinas Sosial
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">NIP Pegawai</label>
                            <input type="text" name="nip_dinsos" value="{{ old('nip_dinsos', $pengguna->adminDinsos?->nip) }}" class="glass-input">
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Jabatan</label>
                            <input type="text" name="jabatan_dinsos" value="{{ old('jabatan_dinsos', $pengguna->adminDinsos?->jabatan) }}" class="glass-input">
                        </div>
                    </div>
                </div>
            @endif

            <!-- Reset Password Field -->
            <div style="border-top: 1px solid var(--glass-border-subtle); padding-top: 18px; margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--glass-amber); margin-bottom: 6px;">
                    🔑 Reset Password (Kosongkan jika tidak ingin diubah)
                </label>
                <input type="password" name="password" placeholder="Password baru minimal 6 karakter" class="glass-input">
            </div>

            @if ($pengguna->id !== auth()->id())
                <div style="margin-bottom: 24px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 0.85rem; color: var(--text-pure);">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pengguna->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--glass-cyan);">
                        <span>Status Akun Aktif</span>
                    </label>
                </div>
            @endif

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <a href="{{ route('superadmin.pengguna.index') }}" class="glass-btn">Batal</a>
                <button type="submit" class="glass-btn glass-btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@if ($pengguna->role === 'puskesos')
@section('scripts')
<script>
    const allDesas = @json($desas->map(fn($d) => ['id' => $d->id, 'nama_desa' => $d->nama_desa, 'kecamatan' => $d->kecamatan]));

    function filterDesaPuskesos(selectedKecamatan, preselectedDesaId = null) {
        const desaSelect = document.getElementById('desa_kelurahan_id');
        if (!desaSelect) return;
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

    document.addEventListener('DOMContentLoaded', function() {
        const preselectedDesaId = "{{ old('desa_kelurahan_id', $pengguna->adminPuskesos?->desa_kelurahan_id) }}";
        if (preselectedDesaId) {
            const found = allDesas.find(d => String(d.id) === String(preselectedDesaId));
            if (found) {
                const kecSelect = document.getElementById('select_kecamatan_puskesos');
                if (kecSelect) {
                    kecSelect.value = found.kecamatan;
                    filterDesaPuskesos(found.kecamatan, found.id);
                }
            }
        }
    });
</script>
@endsection
@endif