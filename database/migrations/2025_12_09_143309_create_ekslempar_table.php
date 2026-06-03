<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eksemplar', function (Blueprint $table) {
            $table->id('id_eksemplar'); 
            
            // 1. Buat kolomnya dulu (tipe datanya WAJIB unsignedBigInteger agar cocok dengan id() di tabel buku)
            $table->unsignedBigInteger('id_buku');
            
            $table->string('label_internal')->unique();
            $table->enum('status', ['tersedia', 'dipinjam', 'hilang'])->default('tersedia');
            $table->timestamps();

            // 2. Deklarasikan relasi secara manual dan detail
            $table->foreign('id_buku')
                  ->references('id_buku') // <-- Ini kuncinya! Jangan biarkan Laravel menebak (id)
                  ->on('buku')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eksemplar');
    }
};