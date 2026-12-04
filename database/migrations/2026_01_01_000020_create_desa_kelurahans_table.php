<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desa_kelurahans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_desa', 20)->nullable()->unique()
                ->comment('Kode desa resmi BPS jika ada');
            $table->string('nama_desa', 100);
            $table->string('kecamatan', 100);
            $table->string('kabupaten', 100)->default('Cirebon');
            $table->string('provinsi', 100)->default('Jawa Barat');
            $table->text('alamat_kantor')->nullable();
            $table->string('nama_kuwu_lurah', 150)->nullable()
                ->comment('Nama Kuwu atau Lurah saat ini');
            $table->string('jabatan_pejabat', 100)->nullable()->default('Kuwu')
                ->comment('Kuwu atau Lurah');
            $table->string('nip_pejabat', 30)->nullable();
            $table->string('telepon_kantor', 20)->nullable();
            $table->string('format_nomor_surat', 100)->nullable()
                ->comment('Contoh: {NO}/DESA-{KODE}/{BULAN}/{TAHUN}');
            $table->unsignedInteger('nomor_surat_terakhir')->default(0)
                ->comment('Counter nomor surat terakhir');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('kecamatan', 'idx_desa_kecamatan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desa_kelurahans');
    }
};
