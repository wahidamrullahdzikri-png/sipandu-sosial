<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuans';

    protected $fillable = [
        'nomor_pengajuan',
        'user_id',
        'desa_kelurahan_id',
        'status',
        'catatan_desa',
        'catatan_dinsos',
        'tanggal_pengajuan',
        'tanggal_selesai',
        'alasan_penolakan',
        'is_urgent',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'is_urgent' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function desaKelurahan()
    {
        return $this->belongsTo(DesaKelurahan::class);
    }

    public function dataPemohon()
    {
        return $this->hasOne(DataPemohon::class);
    }

    public function dataPasien()
    {
        return $this->hasOne(DataPasien::class);
    }

    public function infoSosial()
    {
        return $this->hasOne(InfoSosial::class);
    }

    public function dokumenPengajuans()
    {
        return $this->hasMany(DokumenPengajuan::class);
    }

    public function pemeriksaanDokumens()
    {
        return $this->hasMany(PemeriksaanDokumen::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(StatusHistory::class)->orderBy('created_at', 'asc');
    }

    public function suratAdministrasis()
    {
        return $this->hasMany(SuratAdministrasi::class);
    }

    public function suratRekomendasi()
    {
        return $this->hasOne(SuratRekomendasi::class);
    }

    // ─── Helpers & Badges ────────────────────────────────────────

    public static function generateNomorPengajuan(): string
    {
        $prefix = 'JMK-'.date('Ymd').'-';
        $todayCount = self::whereDate('created_at', today())->count();
        $sequence = str_pad($todayCount + 1, 4, '0', STR_PAD_LEFT);

        $nomor = $prefix.$sequence;
        while (self::where('nomor_pengajuan', $nomor)->exists()) {
            $todayCount++;
            $nomor = $prefix.str_pad($todayCount + 1, 4, '0', STR_PAD_LEFT);
        }

        return $nomor;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'menunggu_verifikasi_desa' => 'Menunggu Verifikasi Desa',
            'perbaikan_desa' => 'Perlu Perbaikan (Desa)',
            'proses_surat_desa' => 'Pembuatan Surat Desa',
            'diteruskan_ke_dinsos' => 'Diteruskan ke Dinsos',
            'menunggu_verifikasi_dinsos' => 'Verifikasi Dinsos',
            'perbaikan_dinsos' => 'Perlu Perbaikan (Dinsos)',
            'disetujui' => 'Disetujui',
            'selesai' => 'Selesai (Rekomendasi Terbit)',
            'ditolak' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'badge-secondary',
            'menunggu_verifikasi_desa' => 'badge-blue',
            'perbaikan_desa' => 'badge-red',
            'proses_surat_desa' => 'badge-yellow',
            'diteruskan_ke_dinsos' => 'badge-cyan',
            'menunggu_verifikasi_dinsos' => 'badge-purple',
            'perbaikan_dinsos' => 'badge-red',
            'disetujui' => 'badge-green',
            'selesai' => 'badge-green',
            'ditolak' => 'badge-danger',
            default => 'badge-blue',
        };
    }

    public function canBeEditedByMasyarakat(): bool
    {
        return in_array($this->status, ['draft', 'perbaikan_desa', 'perbaikan_dinsos']);
    }
}
