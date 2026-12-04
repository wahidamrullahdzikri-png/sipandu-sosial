<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_pasiens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->string('nik_pasien', 16);
            $table->string('nama_pasien', 150);
            $table->enum('jenis_kelamin', ['laki_laki', 'perempuan']);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->text('alamat_pasien');
            $table->string('rt', 5)->nullable();
            $table->string('rw', 5)->nullable();
            $table->string('kelurahan_pasien', 100)->nullable();
            $table->string('kecamatan_pasien', 100)->nullable();
            $table->string('nomor_telepon_pasien', 20)->nullable();
            $table->string('nama_rumah_sakit', 200);
            $table->text('alamat_rumah_sakit')->nullable();
            $table->date('tanggal_rawat_inap');
            $table->string('ruang_kelas', 100)->nullable()
                ->comment('Ruang/kelas perawatan jika ada');
            $table->timestamps();

            $table->unique('pengajuan_id', 'uk_pasien_pengajuan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pasiens');
    }
};
