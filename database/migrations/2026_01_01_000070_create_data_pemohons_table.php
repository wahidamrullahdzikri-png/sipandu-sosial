<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_pemohons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->string('nik_pemohon', 16);
            $table->string('nama_pemohon', 150);
            $table->enum('hubungan_pasien', [
                'diri_sendiri',
                'orang_tua',
                'anak',
                'pasangan',
                'saudara',
                'keluarga_lainnya',
            ])->default('diri_sendiri')->comment('Hubungan pemohon dengan pasien');
            $table->string('nomor_telepon', 20);
            $table->text('alamat');
            $table->string('rt', 5)->nullable();
            $table->string('rw', 5)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->timestamps();

            $table->unique('pengajuan_id', 'uk_pemohon_pengajuan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pemohons');
    }
};
