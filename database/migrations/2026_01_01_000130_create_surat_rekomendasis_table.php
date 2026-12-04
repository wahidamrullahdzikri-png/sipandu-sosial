<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->string('nomor_surat', 100)->comment('Nomor surat rekomendasi resmi Dinsos');
            $table->date('tanggal_surat');
            $table->string('path_dokumen', 500)->nullable()
                ->comment('Path file surat rekomendasi');
            $table->enum('status', ['draft', 'final'])->default('draft');
            $table->foreignId('dibuat_oleh')->constrained('users')
                ->comment('Admin Dinsos yang menerbitkan rekomendasi');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique('pengajuan_id', 'uk_rekomendasi_pengajuan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_rekomendasis');
    }
};
