<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\DataPasien;
use App\Models\DataPemohon;
use App\Models\DesaKelurahan;
use App\Models\DokumenPengajuan;
use App\Models\InfoSosial;
use App\Models\Pengajuan;
use App\Models\StatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PengajuanController extends Controller
{
    /**
     * Daftar seluruh pengajuan milik masyarakat yang sedang login.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Pengajuan::with(['dataPasien', 'desaKelurahan', 'suratRekomendasi'])
            ->where('user_id', $user->id);

        // Filter status jika dipilih
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian nomor pengajuan atau nama pasien
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhereHas('dataPasien', function ($qp) use ($search) {
                        $qp->where('nama_pasien', 'like', "%{$search}%")
                            ->orWhere('nik_pasien', 'like', "%{$search}%")
                            ->orWhere('nama_rumah_sakit', 'like', "%{$search}%");
                    });
            });
        }

        $pengajuans = $query->latest()->paginate(10)->withQueryString();

        return view('masyarakat.pengajuan.index', compact('pengajuans'));
    }

    /**
     * Tampilkan formulir multi-step pengajuan baru.
     */
    public function create()
    {
        $user = Auth::user();
        $profil = $user->profilMasyarakat;

        $desas = DesaKelurahan::where('is_active', true)
            ->orderBy('kecamatan')
            ->orderBy('nama_desa')
            ->get();

        $jenisDokumen = DokumenPengajuan::getJenisDokumenMasyarakat();

        return view('masyarakat.pengajuan.create', compact('user', 'profil', 'desas', 'jenisDokumen'));
    }

    /**
     * Simpan pengajuan baru (sebagai draft atau langsung diajukan).
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $isSubmit = $request->input('action') === 'submit';

        // Validasi form data
        $rules = [
            // Step 1: Pemohon
            'desa_kelurahan_id' => ['required', 'exists:desa_kelurahans,id'],
            'nik_pemohon' => ['required', 'digits:16'],
            'nama_pemohon' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'hubungan_pasien' => ['required', 'in:diri_sendiri,orang_tua,anak,pasangan,saudara,keluarga_lainnya'],
            'nomor_telepon' => ['required', 'string', 'regex:/^[0-9]+$/', 'min:10', 'max:15'],
            'alamat_pemohon' => ['required', 'string', 'max:500'],
            'rt_pemohon' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:5'],
            'rw_pemohon' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:5'],

            // Step 2: Pasien & Rawat Inap
            'nik_pasien' => ['required', 'digits:16'],
            'nama_pasien' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'jenis_kelamin' => ['required', 'in:laki_laki,perempuan'],
            'tempat_lahir' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat_pasien' => ['required', 'string', 'max:500'],
            'rt_pasien' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:5'],
            'rw_pasien' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:5'],
            'nomor_telepon_pasien' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'min:10', 'max:15'],
            'nama_rumah_sakit' => ['required', 'string', 'max:200'],
            'tanggal_rawat_inap' => ['required', 'date'],
            'ruang_kelas' => ['nullable', 'string', 'max:100'],

            // Step 3: DTSEN & Sosial
            'status_dtsen' => ['required', 'in:desil_1,desil_2,desil_3,desil_4,desil_5,desil_6,desil_7,desil_8,desil_9,desil_10,belum_tahu'],
            'keterangan_ekonomi' => [
                in_array($request->status_dtsen, ['desil_6', 'desil_7', 'desil_8', 'desil_9', 'desil_10', 'belum_tahu']) && $isSubmit
                    ? 'required'
                    : 'nullable',
                'string',
            ],
            'keterangan_tambahan' => ['nullable', 'string'],
        ];

        // Validasi Dokumen jika aksi SUBMIT
        if ($isSubmit) {
            $rules['dokumen.ktp_pasien'] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
            $rules['dokumen.kartu_keluarga'] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
            $rules['dokumen.surat_rawat_inap'] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
            $rules['dokumen.foto_kondisi_pasien'] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
            $rules['dokumen.foto_rumah_pasien'] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
            $rules['dokumen.bukti_dtsen'] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
            $rules['dokumen.bukti_bukan_bpjs'] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];

            // SPTM pribadi wajib jika desil 6-10 / belum tahu
            if (in_array($request->status_dtsen, ['desil_6', 'desil_7', 'desil_8', 'desil_9', 'desil_10', 'belum_tahu'])) {
                $rules['dokumen.sptm_pribadi'] = ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
            }
        } else {
            // Draft mode: semua dokumen opsional
            $rules['dokumen.*'] = ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'];
        }

        $request->validate($rules, [
            'desa_kelurahan_id.required' => 'Pilih desa/kelurahan domisili pemohon.',
            'nik_pemohon.digits' => 'NIK Pemohon harus 16 digit angka.',
            'nama_pemohon.regex' => 'Nama Pemohon hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka).',
            'nomor_telepon.regex' => 'Nomor telepon / WhatsApp pemohon hanya boleh berisi angka.',
            'nomor_telepon.min' => 'Nomor telepon / WhatsApp pemohon minimal 10 digit angka.',
            'nomor_telepon.max' => 'Nomor telepon / WhatsApp pemohon maksimal 15 digit angka.',
            'rt_pemohon.regex' => 'RT Pemohon hanya boleh berisi angka.',
            'rw_pemohon.regex' => 'RW Pemohon hanya boleh berisi angka.',
            'nik_pasien.digits' => 'NIK Pasien harus 16 digit angka.',
            'nama_pasien.regex' => 'Nama Pasien hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka).',
            'tempat_lahir.regex' => 'Tempat lahir hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka).',
            'rt_pasien.regex' => 'RT Pasien hanya boleh berisi angka.',
            'rw_pasien.regex' => 'RW Pasien hanya boleh berisi angka.',
            'nomor_telepon_pasien.regex' => 'Nomor telepon pasien hanya boleh berisi angka.',
            'nomor_telepon_pasien.min' => 'Nomor telepon pasien minimal 10 digit angka.',
            'nomor_telepon_pasien.max' => 'Nomor telepon pasien maksimal 15 digit angka.',
            'keterangan_ekonomi.required' => 'Penjelasan kondisi ekonomi wajib diisi untuk status DTSEN Desil 6-10 atau Belum Tahu.',
            'dokumen.*.required' => 'Dokumen persyaratan wajib diunggah untuk mengajukan permohonan.',
            'dokumen.*.mimes' => 'Format dokumen harus berupa JPG, PNG, atau PDF.',
            'dokumen.*.max' => 'Ukuran masing-masing dokumen maksimal 5MB.',
        ]);

        DB::beginTransaction();

        try {
            $desa = DesaKelurahan::findOrFail($request->desa_kelurahan_id);
            $status = $isSubmit ? 'menunggu_verifikasi_desa' : 'draft';

            // 1. Buat Pengajuan
            $pengajuan = Pengajuan::create([
                'nomor_pengajuan' => Pengajuan::generateNomorPengajuan(),
                'user_id' => $user->id,
                'desa_kelurahan_id' => $desa->id,
                'status' => $status,
                'tanggal_pengajuan' => $isSubmit ? now() : null,
                'is_urgent' => $request->boolean('is_urgent'),
            ]);

            // 2. Buat Data Pemohon
            DataPemohon::create([
                'pengajuan_id' => $pengajuan->id,
                'nik_pemohon' => $request->nik_pemohon,
                'nama_pemohon' => $request->nama_pemohon,
                'hubungan_pasien' => $request->hubungan_pasien,
                'nomor_telepon' => $request->nomor_telepon,
                'alamat' => $request->alamat_pemohon,
                'rt' => $request->rt_pemohon,
                'rw' => $request->rw_pemohon,
                'kelurahan' => $desa->nama_desa,
                'kecamatan' => $desa->kecamatan,
            ]);

            // 3. Buat Data Pasien
            DataPasien::create([
                'pengajuan_id' => $pengajuan->id,
                'nik_pasien' => $request->nik_pasien,
                'nama_pasien' => $request->nama_pasien,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat_pasien' => $request->alamat_pasien,
                'rt' => $request->rt_pasien,
                'rw' => $request->rw_pasien,
                'kelurahan_pasien' => $desa->nama_desa,
                'kecamatan_pasien' => $desa->kecamatan,
                'nomor_telepon_pasien' => $request->nomor_telepon_pasien,
                'nama_rumah_sakit' => $request->nama_rumah_sakit,
                'alamat_rumah_sakit' => $request->alamat_rumah_sakit,
                'tanggal_rawat_inap' => $request->tanggal_rawat_inap,
                'ruang_kelas' => $request->ruang_kelas,
            ]);

            // 4. Buat Info Sosial
            InfoSosial::create([
                'pengajuan_id' => $pengajuan->id,
                'status_dtsen' => $request->status_dtsen,
                'keterangan_ekonomi' => $request->keterangan_ekonomi,
                'keterangan_tambahan' => $request->keterangan_tambahan,
            ]);

            // 5. Upload Dokumen Persyaratan
            if ($request->hasFile('dokumen')) {
                foreach ($request->file('dokumen') as $jenis => $file) {
                    if ($file && $file->isValid()) {
                        $extension = $file->getClientOriginalExtension();
                        $savedName = $jenis.'_'.time().'_'.Str::random(8).'.'.$extension;
                        $path = $file->storeAs('dokumen_pengajuan/'.$pengajuan->id, $savedName, 'local');

                        DokumenPengajuan::create([
                            'pengajuan_id' => $pengajuan->id,
                            'jenis_dokumen' => $jenis,
                            'nama_file_asli' => $file->getClientOriginalName(),
                            'nama_file' => $savedName,
                            'path_file' => $path,
                            'ukuran_file' => $file->getSize(),
                            'mime_type' => $file->getClientMimeType(),
                            'status_dokumen' => 'menunggu',
                            'diunggah_oleh' => $user->id,
                            'versi' => 1,
                        ]);
                    }
                }
            }

            // 6. Catat Status History
            StatusHistory::create([
                'pengajuan_id' => $pengajuan->id,
                'status_lama' => null,
                'status_baru' => $status,
                'catatan' => $isSubmit ? 'Pengajuan baru diajukan oleh masyarakat ke Puskesos Desa.' : 'Pengajuan disimpan sebagai draft.',
                'changed_by' => $user->id,
                'created_at' => now(),
            ]);

            // 7. Catat Aktivitas Log
            AktivitasLog::catat(
                aksi: $isSubmit ? 'ajukan_pengajuan' : 'simpan_draft_pengajuan',
                keterangan: "Pengajuan {$pengajuan->nomor_pengajuan} berhasil ".($isSubmit ? 'diajukan' : 'disimpan sebagai draft')." untuk pasien {$request->nama_pasien}.",
                model: $pengajuan
            );

            DB::commit();

            $msg = $isSubmit
                ? "Permohonan JAMKESDA ({$pengajuan->nomor_pengajuan}) berhasil dikirimkan ke Puskesos Desa {$desa->nama_desa}!"
                : "Draft permohonan JAMKESDA ({$pengajuan->nomor_pengajuan}) berhasil disimpan.";

            return redirect()->route('masyarakat.pengajuan.show', $pengajuan->id)
                ->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan pengajuan: '.$e->getMessage());
        }
    }

    /**
     * Tampilkan detail & tracking status permohonan.
     */
    public function show(int $id)
    {
        $user = Auth::user();

        $pengajuan = Pengajuan::with([
            'desaKelurahan',
            'dataPemohon',
            'dataPasien',
            'infoSosial',
            'dokumenPengajuans.pemeriksaans.pemeriksa',
            'statusHistories.user',
            'suratAdministrasis',
            'suratRekomendasi',
        ])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $jenisDokumen = DokumenPengajuan::getJenisDokumenMasyarakat();

        return view('masyarakat.pengajuan.show', compact('pengajuan', 'jenisDokumen'));
    }

    /**
     * Tampilkan formulir edit / revisi perbaikan pengajuan.
     */
    public function edit(int $id)
    {
        $user = Auth::user();

        $pengajuan = Pengajuan::with([
            'desaKelurahan',
            'dataPemohon',
            'dataPasien',
            'infoSosial',
            'dokumenPengajuans',
        ])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        if (! $pengajuan->canBeEditedByMasyarakat()) {
            return redirect()->route('masyarakat.pengajuan.show', $pengajuan->id)
                ->with('warning', 'Pengajuan ini sedang dalam proses verifikasi dan tidak dapat diedit saat ini.');
        }

        $desas = DesaKelurahan::where('is_active', true)
            ->orderBy('kecamatan')
            ->orderBy('nama_desa')
            ->get();

        $jenisDokumen = DokumenPengajuan::getJenisDokumenMasyarakat();

        return view('masyarakat.pengajuan.edit', compact('pengajuan', 'desas', 'jenisDokumen'));
    }

    /**
     * Simpan perbaikan data / upload dokumen revisi.
     */
    public function update(Request $request, int $id)
    {
        $user = Auth::user();

        $pengajuan = Pengajuan::where('user_id', $user->id)->findOrFail($id);

        if (! $pengajuan->canBeEditedByMasyarakat()) {
            return redirect()->route('masyarakat.pengajuan.show', $pengajuan->id)
                ->with('error', 'Pengajuan tidak dapat diedit.');
        }

        $isSubmit = $request->input('action') === 'submit';

        $rules = [
            'desa_kelurahan_id' => ['required', 'exists:desa_kelurahans,id'],
            'nik_pemohon' => ['required', 'digits:16'],
            'nama_pemohon' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'hubungan_pasien' => ['required', 'in:diri_sendiri,orang_tua,anak,pasangan,saudara,keluarga_lainnya'],
            'nomor_telepon' => ['required', 'string', 'regex:/^[0-9]+$/', 'min:10', 'max:15'],
            'alamat_pemohon' => ['required', 'string', 'max:500'],
            'rt_pemohon' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:5'],
            'rw_pemohon' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:5'],
            'nik_pasien' => ['required', 'digits:16'],
            'nama_pasien' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'jenis_kelamin' => ['required', 'in:laki_laki,perempuan'],
            'tempat_lahir' => ['required', 'string', 'max:100', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat_pasien' => ['required', 'string', 'max:500'],
            'rt_pasien' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:5'],
            'rw_pasien' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:5'],
            'nomor_telepon_pasien' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'min:10', 'max:15'],
            'nama_rumah_sakit' => ['required', 'string', 'max:200'],
            'tanggal_rawat_inap' => ['required', 'date'],
            'status_dtsen' => ['required', 'in:desil_1,desil_2,desil_3,desil_4,desil_5,desil_6,desil_7,desil_8,desil_9,desil_10,belum_tahu'],
            'dokumen.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];

        $request->validate($rules, [
            'nik_pemohon.digits' => 'NIK Pemohon harus 16 digit angka.',
            'nama_pemohon.regex' => 'Nama Pemohon hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka).',
            'nomor_telepon.regex' => 'Nomor telepon / WhatsApp pemohon hanya boleh berisi angka.',
            'nomor_telepon.min' => 'Nomor telepon / WhatsApp pemohon minimal 10 digit angka.',
            'nomor_telepon.max' => 'Nomor telepon / WhatsApp pemohon maksimal 15 digit angka.',
            'rt_pemohon.regex' => 'RT Pemohon hanya boleh berisi angka.',
            'rw_pemohon.regex' => 'RW Pemohon hanya boleh berisi angka.',
            'nik_pasien.digits' => 'NIK Pasien harus 16 digit angka.',
            'nama_pasien.regex' => 'Nama Pasien hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka).',
            'tempat_lahir.regex' => 'Tempat lahir hanya boleh berisi huruf dan spasi (tidak boleh mengandung angka).',
            'rt_pasien.regex' => 'RT Pasien hanya boleh berisi angka.',
            'rw_pasien.regex' => 'RW Pasien hanya boleh berisi angka.',
            'nomor_telepon_pasien.regex' => 'Nomor telepon pasien hanya boleh berisi angka.',
            'nomor_telepon_pasien.min' => 'Nomor telepon pasien minimal 10 digit angka.',
            'nomor_telepon_pasien.max' => 'Nomor telepon pasien maksimal 15 digit angka.',
            'dokumen.*.mimes' => 'Format dokumen harus berupa JPG, PNG, atau PDF.',
            'dokumen.*.max' => 'Ukuran masing-masing dokumen maksimal 5MB.',
        ]);

        DB::beginTransaction();

        try {
            $desa = DesaKelurahan::findOrFail($request->desa_kelurahan_id);
            $statusLama = $pengajuan->status;

            // Update Pemohon
            $pengajuan->dataPemohon->update([
                'nik_pemohon' => $request->nik_pemohon,
                'nama_pemohon' => $request->nama_pemohon,
                'hubungan_pasien' => $request->hubungan_pasien,
                'nomor_telepon' => $request->nomor_telepon,
                'alamat' => $request->alamat_pemohon,
                'rt' => $request->rt_pemohon,
                'rw' => $request->rw_pemohon,
                'kelurahan' => $desa->nama_desa,
                'kecamatan' => $desa->kecamatan,
            ]);

            // Update Pasien
            $pengajuan->dataPasien->update([
                'nik_pasien' => $request->nik_pasien,
                'nama_pasien' => $request->nama_pasien,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat_pasien' => $request->alamat_pasien,
                'rt' => $request->rt_pasien,
                'rw' => $request->rw_pasien,
                'kelurahan_pasien' => $desa->nama_desa,
                'kecamatan_pasien' => $desa->kecamatan,
                'nomor_telepon_pasien' => $request->nomor_telepon_pasien,
                'nama_rumah_sakit' => $request->nama_rumah_sakit,
                'alamat_rumah_sakit' => $request->alamat_rumah_sakit,
                'tanggal_rawat_inap' => $request->tanggal_rawat_inap,
                'ruang_kelas' => $request->ruang_kelas,
            ]);

            // Update Info Sosial
            $pengajuan->infoSosial->update([
                'status_dtsen' => $request->status_dtsen,
                'keterangan_ekonomi' => $request->keterangan_ekonomi,
                'keterangan_tambahan' => $request->keterangan_tambahan,
            ]);

            // Re-upload Dokumen jika ada yang diperbarui
            if ($request->hasFile('dokumen')) {
                foreach ($request->file('dokumen') as $jenis => $file) {
                    if ($file && $file->isValid()) {
                        $extension = $file->getClientOriginalExtension();
                        $savedName = $jenis.'_'.time().'_'.Str::random(8).'.'.$extension;
                        $path = $file->storeAs('dokumen_pengajuan/'.$pengajuan->id, $savedName, 'local');

                        $dokumenLama = DokumenPengajuan::where('pengajuan_id', $pengajuan->id)
                            ->where('jenis_dokumen', $jenis)
                            ->first();

                        if ($dokumenLama) {
                            $dokumenLama->update([
                                'nama_file_asli' => $file->getClientOriginalName(),
                                'nama_file' => $savedName,
                                'path_file' => $path,
                                'ukuran_file' => $file->getSize(),
                                'mime_type' => $file->getClientMimeType(),
                                'status_dokumen' => 'menunggu',
                                'catatan_dokumen' => null,
                                'versi' => $dokumenLama->versi + 1,
                            ]);
                        } else {
                            DokumenPengajuan::create([
                                'pengajuan_id' => $pengajuan->id,
                                'jenis_dokumen' => $jenis,
                                'nama_file_asli' => $file->getClientOriginalName(),
                                'nama_file' => $savedName,
                                'path_file' => $path,
                                'ukuran_file' => $file->getSize(),
                                'mime_type' => $file->getClientMimeType(),
                                'status_dokumen' => 'menunggu',
                                'diunggah_oleh' => $user->id,
                                'versi' => 1,
                            ]);
                        }
                    }
                }
            }

            // Tentukan status baru jika disubmit
            if ($isSubmit) {
                $statusBaru = match ($statusLama) {
                    'perbaikan_dinsos' => 'menunggu_verifikasi_dinsos',
                    default => 'menunggu_verifikasi_desa',
                };

                $pengajuan->update([
                    'status' => $statusBaru,
                    'desa_kelurahan_id' => $desa->id,
                    'tanggal_pengajuan' => $pengajuan->tanggal_pengajuan ?: now(),
                ]);

                StatusHistory::create([
                    'pengajuan_id' => $pengajuan->id,
                    'status_lama' => $statusLama,
                    'status_baru' => $statusBaru,
                    'catatan' => 'Pengajuan telah diperbaiki dan dikirimkan kembali oleh pemohon.',
                    'changed_by' => $user->id,
                    'created_at' => now(),
                ]);
            } else {
                $pengajuan->update([
                    'desa_kelurahan_id' => $desa->id,
                ]);
            }

            AktivitasLog::catat(
                aksi: 'update_pengajuan',
                keterangan: "Pengajuan {$pengajuan->nomor_pengajuan} berhasil diperbarui oleh pemohon.",
                model: $pengajuan
            );

            DB::commit();

            return redirect()->route('masyarakat.pengajuan.show', $pengajuan->id)
                ->with('success', 'Perubahan permohonan berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui: '.$e->getMessage());
        }
    }
}
