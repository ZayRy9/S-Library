<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi'); 
            
            // 1. Buat kolomnya terlebih dahulu (Tipe data HARUS unsignedBigInteger)
            $table->unsignedBigInteger('id_anggota');
            $table->unsignedBigInteger('id_eksemplar');

            $table->dateTime('tanggal_peminjaman');
            $table->dateTime('tanggal_jatuh_tempo');
            $table->dateTime('tanggal_pengembalian')->nullable();
            $table->integer('denda')->default(0);
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
            $table->integer('jumlah_buku')->default(1);
            $table->timestamps();

            // 2. Definisikan Foreign Key secara manual dan arahkan ke tabel & kolom yang benar
            $table->foreign('id_anggota')
                  ->references('id_anggota')->on('anggota')
                  ->onDelete('cascade');

            $table->foreign('id_eksemplar')
                  ->references('id_eksemplar')->on('eksemplar')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};