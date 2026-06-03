<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('presensi', function (Blueprint $table) {
            $table->id('id_presensi'); 
            
            // 1. Buat kolomnya dulu
            $table->unsignedBigInteger('id_anggota');
            
            // 2. Baru definisikan relasinya secara spesifik
            $table->foreign('id_anggota')->references('id_anggota')->on('anggota')->onDelete('cascade');
            
            $table->date('tanggal_presensi');
            $table->time('waktu_presensi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi');
    }
};
