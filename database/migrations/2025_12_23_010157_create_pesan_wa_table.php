<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesan_wa', function (Blueprint $table) {
            $table->id('id_pesan');
            $table->string('no_wa'); // Pengganti 'phone'
            $table->text('isi_pesan'); // Pengganti 'message'
            $table->string('status'); // Berhasil / Gagal
            $table->text('respon_server')->nullable(); // Pengganti 'response'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_wa');
    }
};