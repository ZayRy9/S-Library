<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pustakawan', function (Blueprint $table) {
            $table->id('id_pustakawan');
            $table->string('nama_pustakawan');
            $table->string('email')->unique();
            $table->string('jabatan'); // Tambahkan ini
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pustakawan');
    }
};