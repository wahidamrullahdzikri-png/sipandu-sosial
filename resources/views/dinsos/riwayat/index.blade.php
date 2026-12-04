@extends('layouts.dinsos')

@section('title', 'Risalah Sidang & Jejak Audit Trail')
@section('page-title', 'Risalah Sidang & Audit Trail')
@section('page-subtitle', 'Jejak Rekam Keputusan Verifikasi JAMKESDA Tingkat Kabupaten Cirebon')

@section('content')
    <div class="editorial-box">
        <div class="editorial-box-header" style="border-top-color: var(--dinsos-blue);">
            <div class="editorial-box-title">
                <span>RISALAH PUTUSAN VERIFIKASI & LOG PERUBAHAN STATUS</span>
            </div>
            <div>
                <form method="GET" action="{{ route('dinsos.riwayat.index') }}" style="display: flex; gap: 8px;">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari No. Reg / Pasien..." class="editorial-input" style="padding: 6px 12px; font-size: 0.78rem; width: 230px;">
                    <button type="submit" class="btn-editorial btn-editorial-default btn-editorial-sm">Cari</button>
                </form>
            </div>
        </div>

        <div class="editorial-box-body" style="padding: 0;">
            @if ($histories->isEmpty())
                <div style="padding: 56px 20px; text-align: center;">
                    <div style="width: 56px; height: 56px; margin: 0 auto 14px; background: rgba(37, 99, 235, 0.1); border: 2px solid var(--border-neo); border-radius: 14px; box-shadow: 2.5px 2.5px 0 var(--border-neo); display: flex; align-items: center; justify-content: center;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0f172a" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div style="font-size: 1.05rem; font-weight: 800; color: var(--ink-black);">Belum Ada Risalah Sidang</div>
                    <p style="font-size: 0.84rem; color: var(--ink-muted); margin-top: 4px;">Aktivitas putusan verifikasi dan perubahan status akan tercatat di sini.</p>
                </div>
            @else
                <div style="overflow-x: auto;">
                    <table class="table-editorial" style="width: 100%; border-collapse: separate; border-spacing: 0;">
                        <thead>
                            <tr>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">Waktu & Tanggal</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">No. Registrasi</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">Pasien & Asal Desa</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">Status Baru Ditetapkan</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">Risalah / Catatan Sidang</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">Pejabat / Verifikator</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($histories as $h)
                                <tr>
                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12); font-family: var(--font-mono); font-size: 0.74rem; color: var(--ink-muted); white-space: nowrap; font-weight: 600;">
                                        {{ $h->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                        <a href="{{ route('dinsos.pengajuan.show', $h->pengajuan_id) }}" style="font-family: var(--font-mono); font-size: 0.84rem; font-weight: 800; color: var(--dinsos-blue); text-decoration: underline;">
                                            {{ $h->pengajuan->nomor_pengajuan ?? '-' }}
                                        </a>
                                    </td>
                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                        <strong style="color: var(--ink-black); font-size: 0.9rem; display: block; font-weight: 800;">
                                            {{ $h->pengajuan->dataPasien->nama_pasien ?? '-' }}
                                        </strong>
                                        <span style="font-size: 0.74rem; color: var(--ink-muted); font-weight: 600;">
                                            Desa {{ $h->pengajuan->desaKelurahan->nama_desa ?? '-' }}, Kec. {{ $h->pengajuan->desaKelurahan->kecamatan ?? '-' }}
                                        </span>
                                    </td>
                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                        <span class="stamp-badge {{ in_array($h->status_baru, ['selesai', 'disetujui']) ? 'stamp-badge-green' : ($h->status_baru === 'ditolak' ? 'stamp-badge-red' : ($h->status_baru === 'perbaikan_dinsos' ? 'stamp-badge-amber' : 'stamp-badge-navy')) }}">
                                            {{ $h->getStatusLabel($h->status_baru) }}
                                        </span>
                                    </td>
                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12); font-size: 0.82rem; color: var(--ink-charcoal); max-width: 340px; line-height: 1.5; font-weight: 500;">
                                        {{ $h->catatan ?: '-' }}
                                    </td>
                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                        <span style="font-family: var(--font-mono); font-size: 0.8rem; font-weight: 800; color: var(--dinsos-blue);">
                                            {{ $h->user->name ?? 'Sistem' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="padding: 20px;">
                    {{ $histories->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
