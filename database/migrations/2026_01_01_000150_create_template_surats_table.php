<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_surats', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_surat', [
                'surat_permohonan',
                'sktm',
                'sptjm',
                'surat_rekomendasi',
            ]);
            $table->string('nama_template', 150);
            $table->foreignId('desa_kelurahan_id')->nullable()
                ->constrained('desa_kelurahans')->nullOnDelete()
                ->comment('NULL = template global untuk Dinsos');
            $table->longText('konten_template')
                ->comment('Konten HTML dengan placeholder seperti {{nama_pasien}}');
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('dibuat_oleh')->constrained('users');
            $table->timestamps();

            $table->index('jenis_surat', 'idx_template_jenis');
            $table->index('desa_kelurahan_id', 'idx_template_desa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_surats');
    }
};
