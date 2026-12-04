<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesaKelurahan extends Model
{
    protected $table = 'desa_kelurahans';

    protected $fillable = [
        'kode_desa', 'nama_desa', 'kecamatan', 'kabupaten', 'provinsi',
        'alamat_kantor', 'nama_kuwu_lurah', 'jabatan_pejabat',
        'nip_pejabat', 'telepon_kantor', 'format_nomor_surat',
        'nomor_surat_terakhir', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function adminPuskesos()
    {
        return $this->hasMany(AdminPuskesos::class);
    }
}
