@extends('layouts.dinsos')

@section('title', 'Risalah Sidang & Jejak Audit Trail')
@section('page-title', 'Risalah Sidang & Audit Trail')
@section('page-subtitle', 'Jejak Rekam Keputusan Verifikasi JAMKESDA Tingkat Kabupaten Cirebon')

@section('content')
    <div class="editorial-box">
        <div class="editorial-box-header">
            <div class="editorial-box-title">
                <span>§ RISALAH PUTUSAN VERIFIKASI & LOG PERUBAHAN STATUS</span>
            </div>
            <div>
                <form method="GET" action="{{ route('dinsos.riwayat.index') }}" style="display: flex; gap: 8px;">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari No. Reg / Pasien..." class="editorial-input" style="padding: 4px 10px; font-size: 0.76rem; width: 220px;">
                    <button type="submit" class="btn-editorial btn-editorial-default btn-editorial-sm">Cari</button>
                </form>
            </div>
        </div>

        <div class="editorial-box-body" style="padding: 0;">
            @if ($histories->isEmpty())
                <div style="padding: 40px; text-align: center; color: var(--ink-muted); font-size: 0.88rem;">
                    Belum ada risalah sidang atau log tercatat.
                </div>
            @else
                <div style="overflow-x: auto;">
                    <table class="table-editorial">
                        <thead>
                            <tr>
                                <th>Waktu & Tanggal</th>
                                <th>No. Registrasi</th>
                                <th>Pasien & Asal Desa</th>
                                <th>Status Baru Ditetapkan</th>
                                <th>Risalah / Catatan Sidang</th>
                                <th>Pejabat / Verifikator</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($histories as $h)
                                <tr>
                                    <td style="font-family: var(--font-mono); font-size: 0.72rem; color: var(--ink-muted); white-space: nowrap;">
                                        {{ $h->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        <a href="{{ route('dinsos.pengajuan.show', $h->pengajuan_id) }}" class="reg-stamp">
                                            {{ $h->pengajuan->nomor_pengajuan ?? '-' }}
                                        </a>
                                    </td>
                                    <td>
                                        <strong style="color: var(--ink-black); font-size: 0.85rem; display: block;">
                                            {{ $h->pengajuan->dataPasien->nama_pasien ?? '-' }}
                                        </strong>
                                        <span style="font-size: 0.72rem; color: var(--ink-light);">
                                            Desa {{ $h->pengajuan->desaKelurahan->nama_desa ?? '-' }}, Kec. {{ $h->pengajuan->desaKelurahan->kecamatan ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="stamp-badge {{ in_array($h->status_baru, ['selesai', 'disetujui']) ? 'stamp-badge-green' : ($h->status_baru === 'ditolak' ? 'stamp-badge-red' : ($h->status_baru === 'perbaikan_dinsos' ? 'stamp-badge-amber' : 'stamp-badge-navy')) }}">
                                            {{ $h->getStatusLabel($h->status_baru) }}
                                        </span>
                                    </td>
                                    <td style="font-size: 0.8rem; color: var(--ink-charcoal); max-width: 320px;">
                                        {{ $h->catatan ?: '-' }}
                                    </td>
                                    <td>
                                        <span style="font-family: var(--font-mono); font-size: 0.78rem; font-weight: 700; color: var(--editorial-navy);">
                                            {{ $h->user->name ?? 'Sistem' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="padding: 16px;">
                    {{ $histories->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

