<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaan_dokumens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->foreignId('dokumen_id')->constrained('dokumen_pengajuans')->cascadeOnDelete();
            $table->foreignId('pemeriksa_id')->constrained('users')
                ->comment('User admin yang memeriksa');
            $table->enum('role_pemeriksa', ['puskesos', 'dinsos']);
            $table->enum('hasil', [
                'sesuai',
                'tidak_sesuai',
                'tidak_terbaca',
                'belum_tersedia',
                'perlu_diperbaiki',
            ]);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('pengajuan_id', 'idx_periksa_pengajuan');
            $table->index('dokumen_id', 'idx_periksa_dokumen');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_dokumens');
    }
};
