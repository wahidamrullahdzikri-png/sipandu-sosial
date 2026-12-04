<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratRekomendasi extends Model
{
    protected $table = 'surat_rekomendasis';

    protected $fillable = [
        'pengajuan_id',
        'nomor_surat',
        'tanggal_surat',
        'path_dokumen',
        'status',
        'dibuat_oleh',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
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
