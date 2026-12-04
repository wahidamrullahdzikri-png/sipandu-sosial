@extends('layouts.superadmin')

@section('title', 'Tambah Desa Baru')
@section('page-title', 'Tambah Wilayah Desa & Kuwu')

@section('content')
<div style="max-width: 820px; margin: 0 auto;">

    <!-- Top Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">
                Tambah Desa / Kelurahan Baru
            </h2>
            <p style="color: var(--text-subtle); font-size: 0.85rem; margin: 0;">
                Tambahkan wilayah desa beserta identitas Kuwu/Lurah penandatangan berkas surat.
            </p>
        </div>
        <a href="{{ route('superadmin.desa.index') }}" class="glass-btn glass-btn-sm">
            &larr; Kembali
        </a>
    </div>

    <!-- Main Glass Form -->
    <div class="glass-panel" style="padding: 28px;">
        <form action="{{ route('superadmin.desa.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Kode Desa (Kemendagri) <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="kode_desa" value="{{ old('kode_desa') }}" required class="glass-input" placeholder="Contoh: 3209010005">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Nama Desa / Kelurahan <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="nama_desa" value="{{ old('nama_desa') }}" required class="glass-input" placeholder="Contoh: Suranenggala Kidul">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Kecamatan <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <select name="kecamatan" required class="glass-select">
                        <option value="">-- Pilih Kecamatan (40 Kecamatan) --</option>
                        @foreach (\App\Support\WilayahCirebon::getKecamatanList() as $kec)
                            <option value="{{ $kec }}" {{ old('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Telepon Kantor Desa</label>
                    <input type="text" name="telepon_kantor" value="{{ old('telepon_kantor') }}" class="glass-input" placeholder="0231-xxxxxx">
                </div>
            </div>

            <div style="margin-bottom: 22px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Alamat Kantor Balai Desa</label>
                <textarea name="alamat_kantor" rows="2" class="glass-textarea" placeholder="Jl. Raya Desa No. 1...">{{ old('alamat_kantor') }}</textarea>
            </div>

            <!-- Pejabat Kuwu / Lurah Box -->
            <div class="glass-panel glass-panel-sm" style="background: rgba(56, 189, 248, 0.08); border-color: var(--glass-cyan-border); padding: 20px; margin-bottom: 24px;">
                <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 0.95rem; font-weight: 700; color: var(--glass-cyan); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                    <span>👔 Data Pejabat Penandatangan Surat (Kuwu / Lurah)</span>
                </h4>

                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-bottom: 14px;">
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                            Nama Lengkap Kuwu / Lurah <span style="color: var(--glass-rose)">*</span>
                        </label>
                        <input type="text" name="nama_kuwu_lurah" value="{{ old('nama_kuwu_lurah') }}" required class="glass-input" placeholder="Contoh: H. Ahmad Supardi, S.Sos.">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                            Sebutan Jabatan <span style="color: var(--glass-rose)">*</span>
                        </label>
                        <select name="jabatan_pejabat" class="glass-select">
                            <option value="Kuwu" {{ old('jabatan_pejabat') === 'Kuwu' ? 'selected' : '' }}>Kuwu (Desa)</option>
                            <option value="Lurah" {{ old('jabatan_pejabat') === 'Lurah' ? 'selected' : '' }}>Lurah (Kelurahan)</option>
                            <option value="Pj. Kuwu" {{ old('jabatan_pejabat') === 'Pj. Kuwu' ? 'selected' : '' }}>Pj. Kuwu</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">NIP Pejabat (Khusus PNS / Lurah)</label>
                        <input type="text" name="nip_pejabat" value="{{ old('nip_pejabat') }}" class="glass-input" placeholder="Kosongkan jika Kuwu non-PNS">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Format Penomoran Surat</label>
                        <input type="text" name="format_nomor_surat" value="{{ old('format_nomor_surat', '440/{nomor}/Desa/{tahun}') }}" class="glass-input">
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <a href="{{ route('superadmin.desa.index') }}" class="glass-btn">Batal</a>
                <button type="submit" class="glass-btn glass-btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>Simpan Desa</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection