<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('info_sosials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->enum('status_dtsen', [
                'desil_1', 'desil_2', 'desil_3', 'desil_4', 'desil_5',
                'desil_6', 'desil_7', 'desil_8', 'desil_9', 'desil_10',
                'belum_tahu',
            ])->default('belum_tahu')->comment('Status DTSEN pemohon');
            $table->text('keterangan_ekonomi')->nullable()
                ->comment('Penjelasan kondisi ekonomi - wajib untuk Desil 6-10');
            $table->text('keterangan_tambahan')->nullable()
                ->comment('Keterangan tambahan dari pemohon');
            $table->timestamps();

            $table->unique('pengajuan_id', 'uk_infososial_pengajuan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('info_sosials');
    }
};
