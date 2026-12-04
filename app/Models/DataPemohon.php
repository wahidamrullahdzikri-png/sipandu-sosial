<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPemohon extends Model
{
    protected $table = 'data_pemohons';

    protected $fillable = [
        'pengajuan_id',
        'nik_pemohon',
        'nama_pemohon',
        'hubungan_pasien',
        'nomor_telepon',
        'alamat',
        'rt',
        'rw',
        'kelurahan',
        'kecamatan',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function getHubunganLabelAttribute(): string
    {
        return match ($this->hubungan_pasien) {
            'diri_sendiri' => 'Diri Sendiri (Pasien Langsung)',
            'orang_tua' => 'Orang Tua (Ayah / Ibu)',
            'anak' => 'Anak Kandung',
            'pasangan' => 'Suami / Istri',
            'saudara' => 'Saudara Kandung',
            'keluarga_lainnya' => 'Keluarga Lainnya',
            default => ucfirst($this->hubungan_pasien),
        };
    }
}
