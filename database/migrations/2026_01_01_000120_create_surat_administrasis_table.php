<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_administrasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->enum('jenis_surat', [
                'surat_permohonan',
                'sktm',
                'sptjm',
            ])->comment('Jenis surat yang dibuat Puskesos');
            $table->string('nomor_surat', 100)->nullable()
                ->comment('Nomor surat yang tertera di dokumen');
            $table->date('tanggal_surat')->nullable();
            $table->string('path_draft', 500)->nullable()
                ->comment('Path file draft sebelum tanda tangan');
            $table->string('path_final', 500)->nullable()
                ->comment('Path file final setelah TTD dan materai');
            $table->enum('status', ['draft', 'menunggu_ttd', 'final'])
                ->default('draft');
            $table->foreignId('dibuat_oleh')->constrained('users')
                ->comment('Admin Puskesos yang membuat surat');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('pengajuan_id', 'idx_surat_pengajuan');
            $table->index('jenis_surat', 'idx_surat_jenis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_administrasis');
    }
};
