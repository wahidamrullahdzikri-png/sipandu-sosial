<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_dinsos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_lengkap', 150);
            $table->string('jabatan', 100)->nullable()->default('Admin Dinas Sosial');
            $table->string('nip', 30)->nullable();
            $table->string('nomor_hp', 20)->nullable();
            $table->timestamps();

            $table->unique('user_id', 'uk_admin_dinsos_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_dinsos');
    }
};
