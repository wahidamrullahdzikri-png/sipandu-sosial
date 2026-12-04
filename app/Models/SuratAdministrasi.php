<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratAdministrasi extends Model
{
    protected $table = 'surat_administrasis';

    protected $fillable = [
        'pengajuan_id',
        'jenis_surat',
        'nomor_surat',
        'tanggal_surat',
        'konten_surat',
        'path_draft',
        'path_final',
        'status',
        'qr_token',
        'ditandatangani_pada',
        'penandatangan_nama',
        'penandatangan_jabatan',
        'dibuat_oleh',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'ditandatangani_pada' => 'datetime',
        ];
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
