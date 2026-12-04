<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah enum status menjadi string agar mendukung seluruh alur state machine PRD
        DB::statement("ALTER TABLE `pengajuans` MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'menunggu_verifikasi_desa'");
        DB::statement("ALTER TABLE `dokumen_pengajuans` MODIFY COLUMN `status_dokumen` VARCHAR(50) NOT NULL DEFAULT 'menunggu'");
        DB::statement("ALTER TABLE `surat_rekomendasis` MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'draft'");

        Schema::table('pengajuans', function (Blueprint $table) {
            if (! Schema::hasColumn('pengajuans', 'is_urgent')) {
                $table->boolean('is_urgent')->default(false)->after('status');
            }
            if (! Schema::hasColumn('pengajuans', 'catatan_desa')) {
                $table->text('catatan_desa')->nullable()->after('catatan_puskesos');
            }
            if (! Schema::hasColumn('pengajuans', 'tanggal_pengajuan')) {
                $table->timestamp('tanggal_pengajuan')->nullable()->after('diputuskan_at');
            }
            if (! Schema::hasColumn('pengajuans', 'tanggal_selesai')) {
                $table->timestamp('tanggal_selesai')->nullable()->after('tanggal_pengajuan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengajuans', function (Blueprint $table) {
            $table->dropColumn(['is_urgent', 'catatan_desa', 'tanggal_pengajuan', 'tanggal_selesai']);
        });
    }
};
