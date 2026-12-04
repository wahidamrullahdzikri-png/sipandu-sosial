<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenPengajuan extends Model
{
    protected $table = 'dokumen_pengajuans';

    protected $fillable = [
        'pengajuan_id',
        'jenis_dokumen',
        'nama_file_asli',
        'nama_file',
        'path_file',
        'ukuran_file',
        'mime_type',
        'status_dokumen',
        'catatan_dokumen',
        'diunggah_oleh',
        'versi',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'diunggah_oleh');
    }

    public function pemeriksaans()
    {
        return $this->hasMany(PemeriksaanDokumen::class, 'dokumen_id');
    }

    public static function getJenisDokumenMasyarakat(): array
    {
        return [
            'ktp_pasien' => ['label' => 'KTP Pasien', 'required' => true, 'desc' => 'Foto atau scan KTP pasien yang bersangkutan (asli/jelas)'],
            'kartu_keluarga' => ['label' => 'Kartu Keluarga (KK)', 'required' => true, 'desc' => 'Scan/foto Kartu Keluarga terbaru'],
            'surat_rawat_inap' => ['label' => 'Surat Keterangan Rawat Inap', 'required' => true, 'desc' => 'Surat keterangan rawat inap dari rumah sakit yang merawat'],
            'foto_kondisi_pasien' => ['label' => 'Foto Kondisi Pasien', 'required' => true, 'desc' => 'Foto pasien di ruang perawatan rumah sakit'],
            'foto_rumah_pasien' => ['label' => 'Foto Rumah Pasien', 'required' => true, 'desc' => 'Foto tampak depan rumah tempat tinggal pasien'],
            'bukti_dtsen' => ['label' => 'Bukti DTSEN', 'required' => true, 'desc' => 'Tangkapan layar / surat keterangan status DTSEN'],
            'bukti_bukan_bpjs' => ['label' => 'Bukti Status Kepesertaan BPJS', 'required' => true, 'desc' => 'Tangkapan layar JKN / surat keterangan bukan BPJS aktif / tunggakan'],
            'sptm_pribadi' => ['label' => 'SPTM (Surat Pernyataan Tidak Mampu Pribadi)', 'required' => false, 'desc' => 'Wajib bagi pendaftar Desil 6-10 / belum tahu DTSEN bermaterai'],
        ];
    }

    public function getNamaJenisAttribute(): string
    {
        $all = self::getJenisDokumenMasyarakat() + [
            'surat_permohonan_desa' => ['label' => 'Surat Permohonan Desa / Kuwu'],
            'sktm' => ['label' => 'Surat Keterangan Tidak Mampu (SKTM)'],
            'sptjm' => ['label' => 'SPTJM Kuwu / Lurah'],
        ];

        return $all[$this->jenis_dokumen]['label'] ?? ucwords(str_replace('_', ' ', $this->jenis_dokumen));
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status_dokumen) {
            'sesuai' => '<span class="badge badge-green">Sesuai</span>',
            'tidak_sesuai' => '<span class="badge badge-red">Tidak Sesuai</span>',
            'tidak_terbaca' => '<span class="badge badge-yellow">Tidak Terbaca / Buram</span>',
            'perlu_diperbaiki' => '<span class="badge badge-red">Perlu Diperbaiki</span>',
            'belum_tersedia' => '<span class="badge badge-secondary">Belum Tersedia</span>',
            default => '<span class="badge badge-blue">Menunggu Pemeriksaan</span>',
        };
    }
}
