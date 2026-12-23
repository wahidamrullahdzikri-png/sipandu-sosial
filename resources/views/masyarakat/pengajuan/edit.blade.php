@extends('layouts.masyarakat')

@section('title', 'Perbaikan Pengajuan ' . $pengajuan->nomor_pengajuan)

@section('styles')
<style>
    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }

    @media (min-width: 640px) {
        .form-grid-2 {
            grid-template-columns: 1fr 1fr;
        }
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }

    @media (min-width: 640px) {
        .form-grid-3 {
            grid-template-columns: 1fr 1fr 1fr;
        }
    }

    .doc-revision-box {
        background: #f8fafc;
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        padding: 16px;
        margin-bottom: 14px;
        box-shadow: var(--shadow-hard-sm);
    }

    .doc-revision-box.has-issue {
        border-color: var(--gov-red);
        background: #fff5f5;
    }

    .doc-issue-alert {
        background: var(--gov-red-light);
        color: var(--gov-red-dark);
        border: 1px solid var(--gov-red);
        border-radius: 3px;
        padding: 6px 10px;
        font-size: 0.8rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')
<div style="max-width: 900px; margin: 0 auto;">

    <!-- Top Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 4px;">
                Perbaiki Permohonan ({{ $pengajuan->nomor_pengajuan }})
            </h2>
            <p style="color: var(--gov-muted); font-size: 0.85rem; margin: 0;">
                Perbarui data dan unggah ulang berkas yang memerlukan revisi.
            </p>
        </div>
        <a href="{{ route('masyarakat.pengajuan.show', $pengajuan->id) }}" class="btn-neo btn-neo-white btn-neo-sm">
            &larr; Batalkan
        </a>
    </div>

    <!-- Catatan Perbaikan Petugas -->
    @if ($pengajuan->catatan_desa || $pengajuan->catatan_dinsos)
        <div class="alert-box error" style="margin-bottom: 24px;">
            <div class="alert-icon">⚠</div>
            <div class="alert-content">
                <strong>Catatan Perbaikan dari {{ $pengajuan->status === 'perbaikan_desa' ? 'Puskesos Desa' : 'Dinas Sosial' }}:</strong>
                <div style="background: rgba(0,0,0,0.06); padding: 8px 12px; border-radius: 4px; font-weight: 700; color: var(--gov-red-dark); margin-top: 6px;">
                    "{{ $pengajuan->status === 'perbaikan_desa' ? $pengajuan->catatan_desa : $pengajuan->catatan_dinsos }}"
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('masyarakat.pengajuan.update', $pengajuan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- 1. IDENTITAS PEMOHON -->
        <div class="neo-card">
            <div class="neo-card-header">
                <h3 class="neo-card-title">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>1. Identitas Pemohon & Domisili</span>
                </h3>
            </div>

            <div class="form-grid-2">
                <div class="neo-form-group">
                    <label class="neo-label">NIK Pemohon <span class="req">*</span></label>
                    <input type="text" id="edit_nik_pemohon" name="nik_pemohon" class="neo-input" maxlength="16" inputmode="numeric" pattern="[0-9]{16}" required
                           value="{{ old('nik_pemohon', $pengajuan->dataPemohon->nik_pemohon) }}">
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">Nama Pemohon <span class="req">*</span></label>
                    <input type="text" id="edit_nama_pemohon" name="nama_pemohon" class="neo-input" required
                           value="{{ old('nama_pemohon', $pengajuan->dataPemohon->nama_pemohon) }}">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="neo-form-group">
                    <label class="neo-label">Hubungan dengan Pasien <span class="req">*</span></label>
                    <select name="hubungan_pasien" class="neo-select" required>
                        @foreach (['diri_sendiri' => 'Diri Sendiri', 'orang_tua' => 'Orang Tua', 'anak' => 'Anak', 'pasangan' => 'Suami/Istri', 'saudara' => 'Saudara Kandung', 'keluarga_lainnya' => 'Keluarga Lainnya'] as $val => $lbl)
                            <option value="{{ $val }}" {{ old('hubungan_pasien', $pengajuan->dataPemohon->hubungan_pasien) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">No. Telepon / WhatsApp <span class="req">*</span></label>
                    <input type="tel" id="edit_nomor_telepon" name="nomor_telepon" class="neo-input" inputmode="numeric" pattern="[0-9]*" maxlength="15" required
                           value="{{ old('nomor_telepon', $pengajuan->dataPemohon->nomor_telepon) }}">
                </div>
            </div>

            <!-- Pemilihan Domisili: Kecamatan terlebih dahulu, kemudian Desa/Kelurahan -->
            <div class="form-grid-2">
                <div class="neo-form-group">
                    <label class="neo-label">Kecamatan Domisili (Kabupaten Cirebon) <span class="req">*</span></label>
                    <select id="select_kecamatan" class="neo-select" required onchange="filterDesaByKecamatan(this.value)">
                        <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
                        @foreach (\App\Support\WilayahCirebon::getKecamatanList() as $kec)
                            <option value="{{ $kec }}">{{ $kec }}</option>
                        @endforeach
                    </select>
                    <div class="neo-hint">Pilih kecamatan tempat tinggal pemohon</div>
                </div>

                <div class="neo-form-group">
                    <label class="neo-label">Desa / Kelurahan Domisili <span class="req">*</span></label>
                    <select name="desa_kelurahan_id" id="desa_kelurahan_id" class="neo-select" required>
                        <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
                    </select>
                    <div class="neo-hint">Permohonan akan diverifikasi oleh Admin Puskesos desa ini.</div>
                </div>
            </div>

            <div class="neo-form-group">
                <label class="neo-label">Alamat Lengkap Pemohon <span class="req">*</span></label>
                <textarea name="alamat_pemohon" class="neo-textarea" rows="2" required>{{ old('alamat_pemohon', $pengajuan->dataPemohon->alamat) }}</textarea>
            </div>

            <div class="form-grid-2">
                <div class="neo-form-group">
                    <label class="neo-label">RT</label>
                    <input type="text" id="edit_rt_pemohon" name="rt_pemohon" class="neo-input" inputmode="numeric" pattern="[0-9]*" maxlength="5"
                           value="{{ old('rt_pemohon', $pengajuan->dataPemohon->rt) }}">
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">RW</label>
                    <input type="text" id="edit_rw_pemohon" name="rw_pemohon" class="neo-input" inputmode="numeric" pattern="[0-9]*" maxlength="5"
                           value="{{ old('rw_pemohon', $pengajuan->dataPemohon->rw) }}">
                </div>
            </div>
        </div>

        <!-- 2. IDENTITAS PASIEN & RS -->
        <div class="neo-card">
            <div class="neo-card-header">
                <h3 class="neo-card-title">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>2. Identitas Pasien & Perawatan</span>
                </h3>
            </div>

            <div class="form-grid-2">
                <div class="neo-form-group">
                    <label class="neo-label">NIK Pasien <span class="req">*</span></label>
                    <input type="text" id="edit_nik_pasien" name="nik_pasien" class="neo-input" maxlength="16" inputmode="numeric" pattern="[0-9]{16}" required
                           value="{{ old('nik_pasien', $pengajuan->dataPasien->nik_pasien) }}">
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">Nama Pasien <span class="req">*</span></label>
                    <input type="text" id="edit_nama_pasien" name="nama_pasien" class="neo-input" required
                           value="{{ old('nama_pasien', $pengajuan->dataPasien->nama_pasien) }}">
                </div>
            </div>

            <div class="form-grid-3">
                <div class="neo-form-group">
                    <label class="neo-label">Jenis Kelamin <span class="req">*</span></label>
                    <select name="jenis_kelamin" class="neo-select" required>
                        <option value="laki_laki" {{ old('jenis_kelamin', $pengajuan->dataPasien->jenis_kelamin) === 'laki_laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="perempuan" {{ old('jenis_kelamin', $pengajuan->dataPasien->jenis_kelamin) === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">Tempat Lahir <span class="req">*</span></label>
                    <input type="text" id="edit_tempat_lahir" name="tempat_lahir" class="neo-input" required
                           value="{{ old('tempat_lahir', $pengajuan->dataPasien->tempat_lahir) }}">
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">Tanggal Lahir <span class="req">*</span></label>
                    <input type="date" name="tanggal_lahir" class="neo-input" required
                           value="{{ old('tanggal_lahir', $pengajuan->dataPasien->tanggal_lahir?->format('Y-m-d')) }}">
                </div>
            </div>

            <div class="neo-form-group">
                <label class="neo-label">Alamat Domisili Pasien <span class="req">*</span></label>
                <textarea name="alamat_pasien" class="neo-textarea" rows="2" required>{{ old('alamat_pasien', $pengajuan->dataPasien->alamat_pasien) }}</textarea>
            </div>

            <div class="form-grid-3">
                <div class="neo-form-group">
                    <label class="neo-label">Nama Rumah Sakit <span class="req">*</span></label>
                    <input type="text" name="nama_rumah_sakit" class="neo-input" required
                           value="{{ old('nama_rumah_sakit', $pengajuan->dataPasien->nama_rumah_sakit) }}">
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">Tanggal Mulai Rawat Inap <span class="req">*</span></label>
                    <input type="date" name="tanggal_rawat_inap" class="neo-input" required
                           value="{{ old('tanggal_rawat_inap', $pengajuan->dataPasien->tanggal_rawat_inap?->format('Y-m-d')) }}">
                </div>
                <div class="neo-form-group">
                    <label class="neo-label">Ruang / Kelas Perawatan</label>
                    <input type="text" name="ruang_kelas" class="neo-input"
                           value="{{ old('ruang_kelas', $pengajuan->dataPasien->ruang_kelas) }}">
                </div>
            </div>
        </div>

        <!-- 3. STATUS DTSEN -->
        <div class="neo-card">
            <div class="neo-card-header">
                <h3 class="neo-card-title">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>3. Informasi Sosial & Status DTSEN</span>
                </h3>
            </div>

            <div class="neo-form-group">
                <label class="neo-label">Status DTSEN <span class="req">*</span></label>
                <select name="status_dtsen" class="neo-select" required>
                    @for ($i = 1; $i <= 10; $i++)
                        <option value="desil_{{ $i }}" {{ old('status_dtsen', $pengajuan->infoSosial->status_dtsen) === "desil_{$i}" ? 'selected' : '' }}>
                            Desil {{ $i }}
                        </option>
                    @endfor
                    <option value="belum_tahu" {{ old('status_dtsen', $pengajuan->infoSosial->status_dtsen) === 'belum_tahu' ? 'selected' : '' }}>
                        Belum Mengetahui DTSEN
                    </option>
                </select>
            </div>

            <div class="neo-form-group">
                <label class="neo-label">Keterangan Kondisi Ekonomi</label>
                <textarea name="keterangan_ekonomi" class="neo-textarea" rows="3">{{ old('keterangan_ekonomi', $pengajuan->infoSosial->keterangan_ekonomi) }}</textarea>
            </div>

            <div class="neo-form-group">
                <label class="neo-label">Keterangan Tambahan</label>
                <textarea name="keterangan_tambahan" class="neo-textarea" rows="2">{{ old('keterangan_tambahan', $pengajuan->infoSosial->keterangan_tambahan) }}</textarea>
            </div>
        </div>

        <!-- 4. UPLOAD ULANG DOKUMEN -->
        <div class="neo-card">
            <div class="neo-card-header">
                <h3 class="neo-card-title">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    <span>4. Unggah Ulang Dokumen Persyaratan</span>
                </h3>
            </div>
            <p style="font-size: 0.82rem; color: var(--gov-muted); margin-bottom: 16px;">
                Pilih file baru <strong>hanya jika</strong> Anda ingin mengganti / memperbaiki dokumen yang diminta. Jika dokumen sudah benar, biarkan kosong.
            </p>

            @foreach ($jenisDokumen as $key => $dok)
                @php
                    $existing = $pengajuan->dokumenPengajuans->firstWhere('jenis_dokumen', $key);
                    $hasError = $existing && in_array($existing->status_dokumen, ['tidak_sesuai', 'tidak_terbaca', 'perlu_diperbaiki']);
                @endphp

                <div class="doc-revision-box {{ $hasError ? 'has-issue' : '' }}">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 8px; margin-bottom: 8px;">
                        <div>
                            <strong style="font-size: 0.88rem; color: var(--gov-navy);">{{ $dok['label'] }}</strong>
                            @if ($existing)
                                {!! $existing->status_badge !!}
                                <span style="font-size: 0.72rem; color: var(--gov-muted); margin-left: 6px;">
                                    (File: {{ $existing->nama_file_asli }})
                                </span>
                            @else
                                <span class="status-badge status-draft" style="font-size: 0.65rem;">Belum Diunggah</span>
                            @endif
                        </div>

                        @if ($existing)
                            <a href="{{ route('masyarakat.dokumen.show', $existing->id) }}" target="_blank" class="btn-neo btn-neo-white btn-neo-sm" style="font-size: 0.72rem; padding: 4px 8px;">
                                <span>Lihat File Lama</span>
                            </a>
                        @endif
                    </div>

                    @if ($existing && $existing->catatan_dokumen)
                        <div class="doc-issue-alert">
                            ⚠️ Catatan Petugas: "{{ $existing->catatan_dokumen }}"
                        </div>
                    @endif

                    <input type="file" name="dokumen[{{ $key }}]" class="neo-input" accept=".jpg,.jpeg,.png,.pdf"
                           style="padding: 8px 10px; font-size: 0.82rem;">
                    <div class="neo-hint">Pilih file baru (.jpg, .png, .pdf maks 5MB) untuk mengganti berkas ini.</div>
                </div>
            @endforeach
        </div>

        <!-- Tombol Aksi Simpan -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 40px;">
            <a href="{{ route('masyarakat.pengajuan.show', $pengajuan->id) }}" class="btn-neo btn-neo-white">
                Batal
            </a>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="submit" name="action" value="draft" class="btn-neo btn-neo-white">
                    💾 Simpan Perubahan (Draft)
                </button>
                <button type="submit" name="action" value="submit" class="btn-neo btn-neo-gold">
                    🚀 Kirimkan Kembali Perbaikan
                </button>
            </div>
        </div>

    </form>
</div>
@endsection

@section('scripts')
<script>
    const allDesas = @json($desas->map(fn($d) => ['id' => $d->id, 'nama_desa' => $d->nama_desa, 'kecamatan' => $d->kecamatan]));

    function filterDesaByKecamatan(selectedKecamatan, preselectedDesaId = null) {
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
            opt.textContent = 'Desa/Kel. ' + d.nama_desa;
            if (preselectedDesaId && String(preselectedDesaId) === String(d.id)) {
                opt.selected = true;
            }
            desaSelect.appendChild(opt);
        });
    }

    function attachNumericOnly(el) {
        if (!el) return;
        el.addEventListener('keydown', function(e) {
            const allowed = ['Backspace', 'Tab', 'Enter', 'ArrowLeft', 'ArrowRight', 'Delete', 'Home', 'End'];
            if (allowed.includes(e.key) || e.ctrlKey || e.metaKey) return;
            if (e.key < '0' || e.key > '9') e.preventDefault();
        });
        el.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }

    function attachNoDigits(el) {
        if (!el) return;
        el.addEventListener('keydown', function(e) {
            if (!e.ctrlKey && !e.metaKey && !e.altKey && e.key >= '0' && e.key <= '9') {
                e.preventDefault();
            }
        });
        el.addEventListener('input', function() {
            this.value = this.value.replace(/[0-9]/g, '');
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const preselectedDesaId = "{{ old('desa_kelurahan_id', $pengajuan->desa_kelurahan_id) }}";
        if (preselectedDesaId) {
            const found = allDesas.find(d => String(d.id) === String(preselectedDesaId));
            if (found) {
                const kecSelect = document.getElementById('select_kecamatan');
                kecSelect.value = found.kecamatan;
                filterDesaByKecamatan(found.kecamatan, found.id);
            }
        }

        attachNumericOnly(document.getElementById('edit_nik_pemohon'));
        attachNumericOnly(document.getElementById('edit_nik_pasien'));
        attachNumericOnly(document.getElementById('edit_nomor_telepon'));
        attachNumericOnly(document.getElementById('edit_rt_pemohon'));
        attachNumericOnly(document.getElementById('edit_rw_pemohon'));

        attachNoDigits(document.getElementById('edit_nama_pemohon'));
        attachNoDigits(document.getElementById('edit_nama_pasien'));
        attachNoDigits(document.getElementById('edit_tempat_lahir'));
    });
</script>
@endsection