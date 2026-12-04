<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilMasyarakat extends Model
{
    protected $table = 'profil_masyarakats';

    protected $fillable = [
        'user_id', 'nik', 'nama_lengkap', 'nomor_telepon',
        'email', 'alamat', 'rt', 'rw', 'kelurahan', 'kecamatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
