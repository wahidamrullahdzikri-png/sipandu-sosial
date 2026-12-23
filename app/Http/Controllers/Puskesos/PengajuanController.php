<?php

namespace App\Http\Controllers\Puskesos;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puskesos\Concerns\ResolvesPuskesosContext;
use App\Models\AktivitasLog;
use App\Models\DataPasien;
use App\Models\DataPemohon;
use App\Models\DokumenPengajuan;
use App\Models\InfoSosial;
use App\Models\Pengajuan;
use App\Models\StatusHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengajuanController extends Controller
{
    use ResolvesPuskesosContext;

    /**
     * Daftar seluruh pengajuan warga pada desa tugas
     */
    public function index(Request $request)
    {
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desaId = $adminPuskesos->desa_kelurahan_id;
        $desa = $adminPuskesos->desaKelurahan;

        $query = Pengajuan::with(['dataPasien', 'dataPemohon', 'infoSosial', 'dokumenPengajuans'])
            ->where('desa_kelurahan_id', $desaId)
            ->where('status', '!=', 'draft');

        // Filter Tab Status
        $activeTab = $request->query('status', 'semua');
        if ($activeTab !== 'semua') {
            if ($activeTab === 'diteruskan') {
                $query->whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos']);
            } elseif ($activeTab === 'selesai') {
                $query->whereIn('status', ['disetujui', 'selesai']);
            } else {
                $query->where('status', $activeTab);
            }
        }

        // Filter Kasus Mendesak / Urgent
        if ($request->boolean('urgent_only')) {
            $query->where('is_urgent', true);
        }

        // Filter Pencarian
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhereHas('dataPasien', function ($qp) use ($search) {
                        $qp->where('nama_pasien', 'like', "%{$search}%")
                            ->orWhere('nik_pasien', 'like', "%{$search}%")
                            ->orWhere('nama_rumah_sakit', 'like', "%{$search}%");
                    })
                    ->orWhereHas('dataPemohon', function ($qpm) use ($search) {
                        $qpm->where('nama_pemohon', 'like', "%{$search}%")
                            ->orWhere('nik_pemohon', 'like', "%{$search}%");
                    });
            });
        }

        // Hitung badge counter per status tab (kecualikan draft warga)
        $counts = [
            'semua' => Pengajuan::where('desa_kelurahan_id', $desaId)->where('status', '!=', 'draft')->count(),
            'menunggu_verifikasi_desa' => Pengajuan::where('desa_kelurahan_id', $desaId)->where('status', 'menunggu_verifikasi_desa')->count(),
            'proses_surat_desa' => Pengajuan::where('desa_kelurahan_id', $desaId)->where('status', 'proses_surat_desa')->count(),
            'perbaikan_desa' => Pengajuan::where('desa_kelurahan_id', $desaId)->where('status', 'perbaikan_desa')->count(),
            'diteruskan' => Pengajuan::where('desa_kelurahan_id', $desaId)->whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos'])->count(),
            'selesai' => Pengajuan::where('desa_kelurahan_id', $desaId)->whereIn('status', ['disetujui', 'selesai'])->count(),
        ];

        $pengajuans = $query->orderByDesc('is_urgent')
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('puskesos.pengajuan.index', compact('pengajuans', 'desa', 'activeTab', 'counts'));
    }

    /**
     * Tampilkan detail telaah berkas pengajuan warga
     */
    public function show($id)
    {
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::with([
            'dataPasien',
            'dataPemohon',
            'infoSosial',
            'dokumenPengajuans.pemeriksaans',
            'suratAdministrasis',
            'statusHistories.user',
            'suratRekomendasi',
        ])
            ->where('desa_kelurahan_id', $desaId)
            ->findOrFail($id);

        $desa = $adminPuskesos->desaKelurahan;
        $jenisDokumenMaster = DokumenPengajuan::getJenisDokumenMasyarakat();

        return view('puskesos.pengajuan.show', compact('pengajuan', 'desa', 'jenisDokumenMaster'));
    }

    /**
     * Form Bantuan Pendaftaran Langsung di Balai Desa (On-the-spot Register)
     */
    public function createBantuan()
    {
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desa = $adminPuskesos->desaKelurahan;
        $jenisDokumen = DokumenPengajuan::getJenisDokumenMasyarakat();

        return view('puskesos.pengajuan.create-bantuan', compact('desa', 'jenisDokumen'));
    }

    /**
     * Simpan pendaftaran bantuan langsung oleh Admin Puskesos
     */
    public function storeBantuan(Request $request)
    {
        $user = Auth::user();
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desaId = $adminPuskesos->desa_kelurahan_id;
        $desa = $adminPuskesos->desaKelurahan;

        $isHighDesil = in_array($request->status_dtsen, [
            'desil_6', 'desil_7', 'desil_8', 'desil_9', 'desil_10', 'belum_tahu',
        ], true);

        $request->validate([
            // Pemohon
            'nik_pemohon' => ['required', 'digits:16'],
            'nama_pemohon' => ['required', 'string', 'max:150'],
            'hubungan_pasien' => ['required', 'in:diri_sendiri,orang_tua,anak,pasangan,saudara,keluarga_lainnya'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'alamat_pemohon' => ['required', 'string', 'max:500'],
            'rt_pemohon' => ['nullable', 'string', 'max:5'],
            'rw_pemohon' => ['nullable', 'string', 'max:5'],

            // Pasien
            'nik_pasien' => ['required', 'digits:16'],
            'nama_pasien' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', 'in:laki_laki,perempuan'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat_pasien' => ['required', 'string', 'max:500'],
            'rt_pasien' => ['nullable', 'string', 'max:5'],
            'rw_pasien' => ['nullable', 'string', 'max:5'],
            'nama_rumah_sakit' => ['required', 'string', 'max:200'],
            'tanggal_rawat_inap' => ['required', 'date'],
            'ruang_kelas' => ['nullable', 'string', 'max:100'],

            // Status Sosial
            'status_dtsen' => ['required', 'in:desil_1,desil_2,desil_3,desil_4,desil_5,desil_6,desil_7,desil_8,desil_9,desil_10,belum_tahu'],
            'keterangan_ekonomi' => [$isHighDesil ? 'required' : 'nullable', 'string', 'max:2000'],

            // Dokumen Wajib
            'dokumen.ktp_pasien' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'dokumen.kartu_keluarga' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'dokumen.surat_rawat_inap' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'dokumen.foto_kondisi_pasien' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'dokumen.foto_rumah_pasien' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'dokumen.bukti_dtsen' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'dokumen.bukti_bukan_bpjs' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'dokumen.sptm_pribadi' => [$isHighDesil ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'keterangan_ekonomi.required' => 'Keterangan kondisi ekonomi wajib diisi untuk pendaftar Desil 6–10 atau belum mengetahui DTSEN.',
            'dokumen.sptm_pribadi.required' => 'Dokumen SPTM Pribadi wajib diunggah untuk pendaftar Desil 6–10 atau belum mengetahui DTSEN.',
        ]);

        $uploadedPaths = [];

        DB::beginTransaction();

        try {
            // 1. Temukan atau buat user akun masyarakat pemohon berdasarkan NIK
            $wargaUser = User::where('nik', $request->nik_pemohon)->first();

            if (! $wargaUser) {
                $username = 'warga_'.$request->nik_pemohon;
                $email = $username.'@warga.sipandu.id';

                $wargaUser = User::create([
                    'nik' => $request->nik_pemohon,
                    'username' => $username,
                    'name' => $request->nama_pemohon,
                    'email' => $email,
                    'password' => Hash::make(Str::password(16)),
                    'nomor_telepon' => $request->nomor_telepon,
                    'role' => 'masyarakat',
                    'is_active' => true,
                ]);
            }

            // 2. Buat Pengajuan
            $pengajuan = Pengajuan::create([
                'nomor_pengajuan' => Pengajuan::generateNomorPengajuan(),
                'user_id' => $wargaUser->id,
                'desa_kelurahan_id' => $desaId,
                'status' => 'menunggu_verifikasi_desa',
                'tanggal_pengajuan' => now(),
                'is_urgent' => $request->boolean('is_urgent'),
            ]);

            // 3. Simpan Data Pemohon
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

            // 4. Simpan Data Pasien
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
                'nomor_telepon_pasien' => $request->nomor_telepon,
                'nama_rumah_sakit' => $request->nama_rumah_sakit,
                'alamat_rumah_sakit' => '-',
                'tanggal_rawat_inap' => $request->tanggal_rawat_inap,
                'ruang_kelas' => $request->ruang_kelas ?? 'Kelas III',
            ]);

            // 5. Simpan Info Sosial
            InfoSosial::create([
                'pengajuan_id' => $pengajuan->id,
                'status_dtsen' => $request->status_dtsen,
                'keterangan_ekonomi' => $request->keterangan_ekonomi,
                'keterangan_tambahan' => 'Pendaftaran dibantu oleh Petugas Puskesos Balai Desa',
            ]);

            // 6. Upload Dokumen
            if ($request->hasFile('dokumen')) {
                foreach ($request->file('dokumen') as $jenis => $file) {
                    if ($file && $file->isValid()) {
                        $extension = $file->getClientOriginalExtension();
                        $savedName = $jenis.'_'.time().'_'.Str::random(8).'.'.$extension;
                        $path = $file->storeAs('dokumen_pengajuan/'.$pengajuan->id, $savedName, 'local');
                        $uploadedPaths[] = $path;

                        DokumenPengajuan::create([
                            'pengajuan_id' => $pengajuan->id,
                            'jenis_dokumen' => $jenis,
                            'nama_file_asli' => $file->getClientOriginalName(),
                            'nama_file' => $savedName,
                            'path_file' => $path,
                            'ukuran_file' => $file->getSize(),
                            'mime_type' => $file->getClientMimeType(),
                            'status_dokumen' => 'menunggu_pemeriksaan',
                            'diunggah_oleh' => $user->id,
                            'versi' => 1,
                        ]);
                    }
                }
            }

            // Catat Status History & Aktivitas Log
            StatusHistory::create([
                'pengajuan_id' => $pengajuan->id,
                'status_lama' => 'draft',
                'status_baru' => 'menunggu_verifikasi_desa',
                'catatan' => 'Pendaftaran bantuan langsung oleh Petugas Puskesos Desa.',
                'changed_by' => $user->id,
                'created_at' => now(),
            ]);

            AktivitasLog::catat(
                aksi: 'pendaftaran_bantuan_puskesos',
                keterangan: "Petugas Puskesos mendaftarkan berkas permohonan baru atas nama {$request->nama_pasien} (No: {$pengajuan->nomor_pengajuan}).",
                model: $pengajuan
            );

            DB::commit();

            return redirect()->route('puskesos.pengajuan.show', $pengajuan->id)
                ->with('success', "Pendaftaran bantuan atas nama {$request->nama_pasien} berhasil dibuat dengan nomor {$pengajuan->nomor_pengajuan}. Silakan lakukan verifikasi berkas.");
        } catch (\Throwable $e) {
            DB::rollBack();

            foreach ($uploadedPaths as $uploadedPath) {
                Storage::disk('local')->delete($uploadedPath);
            }

            return back()->withInput()->with('error', 'Gagal menyimpan pendaftaran: '.$e->getMessage());
        }
    }
}
