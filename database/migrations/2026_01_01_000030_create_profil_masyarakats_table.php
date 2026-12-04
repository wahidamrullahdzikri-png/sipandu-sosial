<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_masyarakats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nik', 16)->nullable()
                ->comment('NIK pemilik akun (bukan selalu pasien)');
            $table->string('nama_lengkap', 150);
            $table->string('nomor_telepon', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->text('alamat')->nullable();
            $table->string('rt', 5)->nullable();
            $table->string('rw', 5)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->timestamps();

            $table->unique('user_id', 'uk_profil_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_masyarakats');
    }
};
