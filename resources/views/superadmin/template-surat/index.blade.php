@extends('layouts.superadmin')

@section('title', 'Template Surat Resmi')
@section('page-title', 'Manajemen Template Surat')

@section('content')

    <!-- Header Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">
                Template Dokumen Surat Resmi JAMKESDA
            </h2>
            <p style="color: var(--text-subtle); font-size: 0.85rem; margin: 0;">
                Format kop dinas, redaksi, dan layout Surat Permohonan Desa, SKTM, SPTJM Kuwu, & Rekomendasi Dinsos.
            </p>
        </div>
        <a href="{{ route('superadmin.template-surat.create') }}" class="glass-btn glass-btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Template Baru</span>
        </a>
    </div>

    <!-- Tags & Placeholders Guide (Liquid Glass Card) -->
    <div class="glass-panel glass-panel-sm" style="padding: 18px 22px; margin-bottom: 22px; background: rgba(56, 189, 248, 0.08); border-color: var(--glass-cyan-border);">
        <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 0.95rem; font-weight: 700; color: var(--glass-cyan); margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
            <span>🏷️ Daftar Tag Placeholder Otomatis</span>
        </h4>
        <p style="font-size: 0.82rem; color: var(--text-subtle); margin-bottom: 12px;">
            Gunakan kode tag berikut dalam redaksi template agar otomatis tergantikan oleh data pengajuan pasien:
        </p>
        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{nomor_surat}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{tanggal_surat}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{nama_pasien}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{nik_pasien}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{tempat_lahir}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{tanggal_lahir}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{alamat_pasien}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{nama_rs}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{desa}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{kecamatan}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{nama_kuwu}}</code>
            <code style="background: rgba(255,255,255,0.8); border: 1px solid rgba(203,213,225,0.8); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; color: var(--gov-navy); font-weight: 600;">@{{nip_kuwu}}</code>
        </div>
    </div>

    <!-- Main Table Panel -->
    <div class="glass-panel" style="padding: 20px;">
        @if ($templates->isEmpty())
            <div style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                <svg width="48" height="48" style="margin: 0 auto 12px; opacity: 0.6;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">Belum Ada Template Surat</h4>
                <p style="font-size: 0.85rem; color: var(--text-dim); margin-bottom: 16px;">Klik tombol di atas untuk membuat template dokumen baru.</p>
                <a href="{{ route('superadmin.template-surat.create') }}" class="glass-btn glass-btn-primary glass-btn-sm">Tambah Template Baru</a>
            </div>
        @else
            <div class="glass-table-wrapper">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Nama Template</th>
                            <th>Kategori Surat</th>
                            <th>Status Template</th>
                            <th>Terakhir Diperbarui</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($templates as $item)
                            <tr>
                                <td>
                                    <strong style="color: var(--text-pure); font-size: 0.9rem;">{{ $item->nama_template }}</strong>
                                    @if ($item->keterangan)
                                        <div style="font-size: 0.75rem; color: var(--text-dim); margin-top: 2px;">{{ $item->keterangan }}</div>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $badgeColor = match($item->jenis_surat) {
                                            'surat_permohonan' => 'glass-badge-cyan',
                                            'sktm' => 'glass-badge-emerald',
                                            'sptjm' => 'glass-badge-amber',
                                            default => 'glass-badge-purple'
                                        };
                                    @endphp
                                    <span class="glass-badge {{ $badgeColor }}">
                                        {{ $item->jenis_surat_label }}
                                    </span>
                                </td>
                                <td>
                                    @if ($item->is_active)
                                        <span class="glass-badge glass-badge-emerald">Aktif Digunakan</span>
                                    @else
                                        <span class="glass-badge glass-badge-rose">Non-Aktif</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.8rem; color: var(--text-dim);">
                                    {{ $item->updated_at->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td>
                                    <div style="display: flex; justify-content: center; gap: 6px;">
                                        <a href="{{ route('superadmin.template-surat.preview', $item->id) }}" target="_blank" class="glass-btn glass-btn-sm" style="color: var(--glass-cyan);" title="Simulasi Cetak">
                                            <span>Pratinjau</span>
                                        </a>
                                        <a href="{{ route('superadmin.template-surat.edit', $item->id) }}" class="glass-btn glass-btn-sm" title="Edit Template">
                                            <span>Edit</span>
                                        </a>
                                        <form action="{{ route('superadmin.template-surat.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus template ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="glass-btn glass-btn-danger glass-btn-sm" title="Hapus Template">
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($templates->hasPages())
                <div style="margin-top: 20px;">
                    {{ $templates->links() }}
                </div>
            @endif
        @endif
    </div>

@endsection