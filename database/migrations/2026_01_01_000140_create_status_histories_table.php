<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuans')->cascadeOnDelete();
            $table->string('status_lama', 50)->nullable()
                ->comment('NULL jika ini adalah status pertama');
            $table->string('status_baru', 50);
            $table->text('catatan')->nullable()
                ->comment('Alasan perubahan atau catatan admin');
            $table->foreignId('changed_by')->constrained('users')
                ->comment('User yang melakukan perubahan status');
            $table->timestamp('created_at')->useCurrent();

            // Tidak butuh updated_at karena riwayat tidak diubah
            $table->index('pengajuan_id', 'idx_history_pengajuan');
            $table->index('changed_by', 'idx_history_changed_by');
            $table->index('created_at', 'idx_history_created');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_histories');
    }
};
