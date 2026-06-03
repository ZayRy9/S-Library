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
        Schema::create('anggota', function (Blueprint $table) {
        $table->id('id_anggota');
        $table->string('nama_anggota');
        $table->string('kelas');
        $table->string('no_wa'); // Untuk Notifikasi WhatsApp (ex: 62812xxx)
        $table->string('uid_rfid')->unique(); // UID dari Kartu RFID Anggota
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};
