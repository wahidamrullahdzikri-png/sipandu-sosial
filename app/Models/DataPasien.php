<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPasien extends Model
{
    protected $table = 'data_pasiens';

    protected $fillable = [
        'pengajuan_id',
        'nik_pasien',
        'nama_pasien',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat_pasien',
        'rt',
        'rw',
        'kelurahan_pasien',
        'kecamatan_pasien',
        'nomor_telepon_pasien',
        'nama_rumah_sakit',
        'alamat_rumah_sakit',
        'tanggal_rawat_inap',
        'ruang_kelas',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_rawat_inap' => 'date',
        ];
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'laki_laki' ? 'Laki-laki' : 'Perempuan';
    }
}
