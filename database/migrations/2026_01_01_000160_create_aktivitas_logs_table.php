<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aktivitas_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('NULL jika aksi sistem otomatis');
            $table->string('role', 20)->nullable();
            $table->string('aksi', 100)
                ->comment('Contoh: login, buat_pengajuan, ubah_status, buat_surat');
            $table->string('model_type', 100)->nullable()
                ->comment('Nama model yang terdampak');
            $table->unsignedBigInteger('model_id')->nullable()
                ->comment('ID record yang terdampak');
            $table->text('keterangan')->nullable()
                ->comment('Deskripsi detail aktivitas');
            $table->json('data_lama')->nullable()
                ->comment('Data sebelum perubahan');
            $table->json('data_baru')->nullable()
                ->comment('Data setelah perubahan');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('user_id', 'idx_log_user');
            $table->index(['model_type', 'model_id'], 'idx_log_model');
            $table->index('created_at', 'idx_log_created');
            $table->index('aksi', 'idx_log_aksi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktivitas_logs');
    }
};
