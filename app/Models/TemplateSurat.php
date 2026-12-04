<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateSurat extends Model
{
    protected $table = 'template_surats';

    protected $fillable = [
        'jenis_surat',
        'nama_template',
        'desa_kelurahan_id',
        'konten_template',
        'keterangan',
        'is_active',
        'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function desaKelurahan()
    {
        return $this->belongsTo(DesaKelurahan::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function getJenisLabelAttribute(): string
    {
        return match ($this->jenis_surat) {
            'surat_permohonan' => 'Surat Permohonan Desa / Kuwu',
            'sktm' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'sptjm' => 'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)',
            'surat_rekomendasi' => 'Surat Rekomendasi Dinas Sosial',
            default => ucwords(str_replace('_', ' ', $this->jenis_surat)),
        };
    }

    public function getJenisSuratLabelAttribute(): string
    {
        return $this->getJenisLabelAttribute();
    }
}
