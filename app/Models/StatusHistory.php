<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusHistory extends Model
{
    public $timestamps = false;

    protected $table = 'status_histories';

    protected $fillable = [
        'pengajuan_id',
        'status_lama',
        'status_baru',
        'catatan',
        'changed_by',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function getStatusLabel(string $status): string
    {
        return match ($status) {
            'draft' => 'Draft Disimpan',
            'menunggu_verifikasi_desa' => 'Diajukan ke Puskesos Desa',
            'perbaikan_desa' => 'Dikembalikan untuk Perbaikan (Desa)',
            'proses_surat_desa' => 'Verifikasi Desa Selesai / Proses Surat',
            'diteruskan_ke_dinsos' => 'Diteruskan ke Dinas Sosial',
            'menunggu_verifikasi_dinsos' => 'Verifikasi Dinas Sosial',
            'perbaikan_dinsos' => 'Perlu Perbaikan (Dinsos)',
            'disetujui' => 'Disetujui oleh Dinas Sosial',
            'selesai' => 'Surat Rekomendasi Terbit',
            'ditolak' => 'Pengajuan Ditolak',
            default => ucfirst(str_replace('_', ' ', $status)),
        };
    }
}
