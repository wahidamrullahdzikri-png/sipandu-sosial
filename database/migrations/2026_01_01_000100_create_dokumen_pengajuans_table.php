<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->enum('jenis_dokumen', [
                // Dokumen upload masyarakat
                'ktp_pasien',
                'kartu_keluarga',
                'surat_rawat_inap',
                'foto_kondisi_pasien',
                'foto_rumah_pasien',
                'bukti_dtsen',
                'bukti_bukan_bpjs',
                'sptm_pribadi',           // Khusus Desil 6-10
                // Dokumen surat dari Puskesos
                'surat_permohonan_desa',
                'sktm',
                'sptjm',
            ])->comment('Jenis dokumen yang diunggah');
            $table->string('nama_file_asli', 255)->comment('Nama file saat diupload pengguna');
            $table->string('nama_file', 255)->comment('Nama file tersimpan di server');
            $table->string('path_file', 500)->comment('Path relatif di storage');
            $table->unsignedInteger('ukuran_file')->comment('Ukuran dalam bytes');
            $table->string('mime_type', 100);
            $table->enum('status_dokumen', [
                'menunggu',
                'sesuai',
                'tidak_sesuai',
                'tidak_terbaca',
                'belum_tersedia',
                'perlu_diperbaiki',
            ])->default('menunggu');
            $table->text('catatan_dokumen')->nullable()
                ->comment('Catatan admin tentang dokumen ini');
            $table->foreignId('diunggah_oleh')->constrained('users')
                ->comment('User yang mengupload dokumen');
            $table->unsignedTinyInteger('versi')->default(1)
                ->comment('Versi upload jika dokumen diganti');
            $table->timestamps();

            $table->index('pengajuan_id', 'idx_dokumen_pengajuan');
            $table->index('jenis_dokumen', 'idx_dokumen_jenis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pengajuans');
    }
};
