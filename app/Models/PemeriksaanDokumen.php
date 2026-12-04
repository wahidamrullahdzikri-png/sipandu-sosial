<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemeriksaanDokumen extends Model
{
    protected $table = 'pemeriksaan_dokumens';

    protected $fillable = [
        'pengajuan_id',
        'dokumen_id',
        'pemeriksa_id',
        'role_pemeriksa',
        'hasil',
        'catatan',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function dokumen()
    {
        return $this->belongsTo(DokumenPengajuan::class, 'dokumen_id');
    }

    public function pemeriksa()
    {
        return $this->belongsTo(User::class, 'pemeriksa_id');
    }
}
