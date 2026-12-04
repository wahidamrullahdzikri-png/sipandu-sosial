@extends('layouts.superadmin')

@section('title', 'Edit Template ' . $template->nama_template)
@section('page-title', 'Edit Template Dokumen Surat')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">

    <!-- Top Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">
                Edit Template: {{ $template->nama_template }}
            </h2>
            <span class="glass-badge glass-badge-cyan">{{ $template->jenis_surat_label }}</span>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('superadmin.template-surat.preview', $template->id) }}" target="_blank" class="glass-btn glass-btn-sm" style="color: var(--glass-cyan);">
                Pratinjau Cetak
            </a>
            <a href="{{ route('superadmin.template-surat.index') }}" class="glass-btn glass-btn-sm">
                &larr; Kembali
            </a>
        </div>
    </div>

    <!-- Main Glass Form -->
    <div class="glass-panel" style="padding: 28px;">
        <form action="{{ route('superadmin.template-surat.update', $template->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Nama Template <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <input type="text" name="nama_template" value="{{ old('nama_template', $template->nama_template) }}" required class="glass-input">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                        Jenis Dokumen <span style="color: var(--glass-rose)">*</span>
                    </label>
                    <select name="jenis_surat" class="glass-select" required>
                        <option value="surat_permohonan" {{ old('jenis_surat', $template->jenis_surat) === 'surat_permohonan' ? 'selected' : '' }}>Surat Permohonan Desa / Kuwu</option>
                        <option value="sktm" {{ old('jenis_surat', $template->jenis_surat) === 'sktm' ? 'selected' : '' }}>Surat Keterangan Tidak Mampu (SKTM)</option>
                        <option value="sptjm" {{ old('jenis_surat', $template->jenis_surat) === 'sptjm' ? 'selected' : '' }}>SPTJM Kuwu / Lurah</option>
                        <option value="surat_rekomendasi" {{ old('jenis_surat', $template->jenis_surat) === 'surat_rekomendasi' ? 'selected' : '' }}>Surat Rekomendasi Dinas Sosial</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">Keterangan Template</label>
                <input type="text" name="keterangan" value="{{ old('keterangan', $template->keterangan) }}" class="glass-input">
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-subtle); margin-bottom: 6px;">
                    Konten Template HTML <span style="color: var(--glass-rose)">*</span>
                </label>
                <textarea name="konten_template" rows="18" required class="glass-textarea" style="font-family: monospace; font-size: 0.85rem; line-height: 1.6;">{{ old('konten_template', $template->konten_template) }}</textarea>
                <div style="font-size: 0.75rem; color: var(--text-dim); margin-top: 6px;">
                    Gunakan tag seperti <code>@{{nama_pasien}}</code>, <code>@{{nik_pasien}}</code>, <code>@{{desa}}</code>, <code>@{{nama_kuwu}}</code>, dll.
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 0.85rem; color: var(--text-pure);">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $template->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--glass-cyan);">
                    <span>Template Aktif Digunakan Sistem</span>
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <a href="{{ route('superadmin.template-surat.index') }}" class="glass-btn">Batal</a>
                <button type="submit" class="glass-btn glass-btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection