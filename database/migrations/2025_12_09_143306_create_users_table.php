<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. TABEL USERS
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            
            $table->unsignedBigInteger('id_anggota')->nullable();
            $table->unsignedBigInteger('id_pustakawan')->nullable();
            
            $table->string('username')->unique(); 
            $table->string('password');
            $table->enum('role', ['kepala_perpus','pustakawan', 'anggota'])->default('anggota');
            $table->rememberToken();
            $table->timestamps();
        
            // Foreign key tetap sama
            $table->foreign('id_anggota')->references('id_anggota')->on('anggota')->onDelete('cascade');
            $table->foreign('id_pustakawan')->references('id_pustakawan')->on('pustakawan')->onDelete('cascade');
        });

        // 2. TABEL PASSWORD RESET
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('username')->primary(); 
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 3. TABEL SESSIONS
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            // Catatan: Laravel bawaan mencari kolom bernama 'user_id' untuk session, 
            // jadi untuk session kita biarkan namanya user_id agar tidak error internal.
            $table->foreignId('user_id')->nullable()->index(); 
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};