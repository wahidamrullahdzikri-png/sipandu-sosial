@extends('layouts.puskesos')

@section('title', 'Riwayat & Audit Trail Wilayah')
@section('page-title', 'Riwayat & Audit Trail Wilayah')
@section('page-subtitle', 'Jejak Audit Aktivitas & Status Pengajuan Desa ' . ($desa->nama_desa ?? ''))

@section('content')
    <div class="glass-card" style="padding: 26px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; flex-wrap: wrap; gap: 14px;">
            <div>
                <h3 style="font-size: 1.2rem; font-weight: 800; color: #0f172a; letter-spacing: -0.2px;">
                    Log Jejak Status Berkas Wilayah
                </h3>
                <p style="font-size: 0.82rem; color: #64748b; margin-top: 3px;">
                    Catatan otomatis setiap perubahan status verifikasi dokumen dan penerusan berkas warga Desa {{ $desa->nama_desa ?? '' }}
                </p>
            </div>
            <div style="font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; font-weight: 800; background: #e2e8f0; border: 1.5px solid #0f172a; padding: 4px 12px; border-radius: 8px;">
                TOTAL {{ $histories->total() }} LOG
            </div>
        </div>

        @if ($histories->isEmpty())
            <div style="text-align: center; padding: 56px 20px;">
                <div style="width: 54px; height: 54px; margin: 0 auto 14px; background: rgba(2, 132, 199, 0.1); border: 2px solid #0f172a; border-radius: 14px; box-shadow: 3px 3px 0 #0f172a; display: flex; align-items: center; justify-content: center;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0f172a" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
                <div style="font-weight: 800; color: #0f172a; font-size: 1.05rem;">Belum Ada Riwayat</div>
                <p style="font-size: 0.84rem; color: #64748b; margin-top: 4px;">
                    Aktivitas perubahan status pengajuan akan dicatat otomatis di sini.
                </p>
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="glass-table" style="width: 100%; border-collapse: separate; border-spacing: 0;">
                    <thead>
                        <tr>
                            <th style="background: rgba(241, 245, 249, 0.9); padding: 14px 18px; font-size: 0.74rem; font-weight: 800; text-transform: uppercase; color: #334155; border-bottom: 2.5px solid #0f172a; border-top-left-radius: 12px;">Waktu & Tanggal</th>
                            <th style="background: rgba(241, 245, 249, 0.9); padding: 14px 18px; font-size: 0.74rem; font-weight: 800; text-transform: uppercase; color: #334155; border-bottom: 2.5px solid #0f172a;">No. Registrasi</th>
                            <th style="background: rgba(241, 245, 249, 0.9); padding: 14px 18px; font-size: 0.74rem; font-weight: 800; text-transform: uppercase; color: #334155; border-bottom: 2.5px solid #0f172a;">Nama Pasien</th>
                            <th style="background: rgba(241, 245, 249, 0.9); padding: 14px 18px; font-size: 0.74rem; font-weight: 800; text-transform: uppercase; color: #334155; border-bottom: 2.5px solid #0f172a;">Perubahan Status</th>
                            <th style="background: rgba(241, 245, 249, 0.9); padding: 14px 18px; font-size: 0.74rem; font-weight: 800; text-transform: uppercase; color: #334155; border-bottom: 2.5px solid #0f172a;">Catatan / Keterangan</th>
                            <th style="background: rgba(241, 245, 249, 0.9); padding: 14px 18px; font-size: 0.74rem; font-weight: 800; text-transform: uppercase; color: #334155; border-bottom: 2.5px solid #0f172a; border-top-right-radius: 12px;">Petugas Pelaksana</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($histories as $h)
                            <tr>
                                <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12); white-space: nowrap; font-size: 0.78rem; color: #475569; font-family: 'JetBrains Mono', monospace; font-weight: 600;">
                                    {{ $h->created_at->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                    <a href="{{ route('puskesos.pengajuan.show', $h->pengajuan_id) }}" style="font-family: 'JetBrains Mono', monospace; font-size: 0.84rem; font-weight: 800; color: #0284c7; text-decoration: underline;">
                                        {{ $h->pengajuan->nomor_pengajuan ?? '-' }}
                                    </a>
                                </td>
                                <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                    <strong style="color: #0f172a; font-size: 0.88rem; font-weight: 800;">
                                        {{ $h->pengajuan->dataPasien->nama_pasien ?? '-' }}
                                    </strong>
                                </td>
                                <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                    <span class="badge-glass badge-cyan" style="font-size: 0.74rem;">
                                        {{ $h->getStatusLabel($h->status_baru) }}
                                    </span>
                                </td>
                                <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12); font-size: 0.82rem; color: #334155; max-width: 340px; line-height: 1.5; font-weight: 500;">
                                    {{ $h->catatan ?: '-' }}
                                </td>
                                <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12); font-size: 0.84rem; font-weight: 800; color: #0f172a;">
                                    {{ $h->user->name ?? 'Sistem' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 24px;">
                {{ $histories->links() }}
            </div>
        @endif
    </div>
@endsection
