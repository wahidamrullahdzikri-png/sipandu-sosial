<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel inti pengajuan JAMKESDA.
     * Menyimpan seluruh pengajuan dari masyarakat
     * beserta status dan catatan dari setiap tahap.
     */
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengajuan', 30)->unique()
                ->comment('Format: PSS-TAHUN-BULAN-XXXXX');
            $table->foreignId('user_id')->constrained('users')
                ->comment('Pemilik akun masyarakat yang mengajukan');
            $table->foreignId('desa_kelurahan_id')->constrained('desa_kelurahans')
                ->comment('Desa tujuan pengajuan');
            $table->enum('status', [
                'menunggu_puskesos',
                'diperiksa_puskesos',
                'perlu_perbaikan',
                'siap_diteruskan',
                'diteruskan_dinsos',
                'diverifikasi_dinsos',
                'perlu_perbaikan_dinsos',
                'disetujui_dinsos',
                'ditolak_dinsos',
                'rekomendasi_terbit',
            ])->default('menunggu_puskesos');
            $table->text('catatan_puskesos')->nullable()
                ->comment('Catatan pemeriksaan Admin Puskesos');
            $table->text('catatan_dinsos')->nullable()
                ->comment('Catatan verifikasi Admin Dinas Sosial');
            $table->text('alasan_penolakan')->nullable()
                ->comment('Wajib diisi jika status ditolak_dinsos');
            $table->unsignedBigInteger('puskesos_id')->nullable()
                ->comment('ID admin_puskesos yang menangani');
            $table->unsignedBigInteger('dinsos_id')->nullable()
                ->comment('ID admin_dinsos yang menangani');
            $table->timestamp('submitted_at')->nullable()
                ->comment('Waktu masyarakat mengirim pengajuan');
            $table->timestamp('diteruskan_at')->nullable()
                ->comment('Waktu Puskesos meneruskan ke Dinsos');
            $table->timestamp('diputuskan_at')->nullable()
                ->comment('Waktu Dinsos memberi keputusan');
            $table->timestamps();

            $table->index('status', 'idx_pengajuan_status');
            $table->index('desa_kelurahan_id', 'idx_pengajuan_desa');
            $table->index('puskesos_id', 'idx_pengajuan_puskesos');
            $table->index('dinsos_id', 'idx_pengajuan_dinsos');

            $table->foreign('puskesos_id')
                ->references('id')->on('admin_puskesos')
                ->nullOnDelete();
            $table->foreign('dinsos_id')
                ->references('id')->on('admin_dinsos')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
