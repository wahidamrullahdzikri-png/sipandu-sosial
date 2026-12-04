<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_administrasis', function (Blueprint $table) {
            $table->longText('konten_surat')->nullable()->after('tanggal_surat')
                ->comment('Isi redaksi surat final / hasil editan Puskesos');
            $table->string('qr_token', 64)->nullable()->unique()->after('status')
                ->comment('Token unik verifikasi TTD digital Kuwu');
            $table->timestamp('ditandatangani_pada')->nullable()->after('qr_token')
                ->comment('Waktu pengesahan TTD digital Kuwu');
            $table->string('penandatangan_nama', 150)->nullable()->after('ditandatangani_pada')
                ->comment('Nama Kuwu/Lurah penandatangan');
            $table->string('penandatangan_jabatan', 100)->nullable()->after('penandatangan_nama')
                ->comment('Jabatan penandatangan');
        });
    }

    public function down(): void
    {
        Schema::table('surat_administrasis', function (Blueprint $table) {
            $table->dropColumn([
                'konten_surat',
                'qr_token',
                'ditandatangani_pada',
                'penandatangan_nama',
                'penandatangan_jabatan',
            ]);
        });
    }
};
