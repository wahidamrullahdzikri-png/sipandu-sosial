<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel users menyimpan semua pengguna:
     *   masyarakat | puskesos | dinsos | superadmin
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->nullable()->unique()
                ->comment('NIK KTP - wajib untuk masyarakat');
            $table->string('username', 50)->unique()
                ->comment('Username unik untuk login semua role');
            $table->string('name', 150)
                ->comment('Nama lengkap pengguna');
            $table->string('email', 255)->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('nomor_telepon', 20)->nullable();
            $table->enum('role', ['masyarakat', 'puskesos', 'dinsos', 'superadmin'])
                ->default('masyarakat')
                ->comment('Role pengguna dalam sistem');
            $table->boolean('is_active')->default(true)
                ->comment('Status aktif akun');
            $table->rememberToken();
            $table->timestamps();

            $table->index('role', 'idx_users_role');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
