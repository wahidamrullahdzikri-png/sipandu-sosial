<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_puskesos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('desa_kelurahan_id')->constrained('desa_kelurahans')
                ->comment('Desa yang menjadi tanggung jawab admin ini');
            $table->string('nama_lengkap', 150);
            $table->string('jabatan', 100)->nullable()->default('Admin Puskesos');
            $table->string('nomor_hp', 20)->nullable();
            $table->timestamps();

            $table->unique('user_id', 'uk_admin_puskesos_user');
            $table->index('desa_kelurahan_id', 'idx_admin_puskesos_desa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_puskesos');
    }
};
