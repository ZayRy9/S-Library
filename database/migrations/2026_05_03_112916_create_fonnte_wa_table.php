<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fonnte_wa', function (Blueprint $table) {
            $table->id('id_fonnte'); 
            $table->string('key')->unique(); // Pengganti 'key' (ex: 'token_api')
            $table->text('value')->nullable(); // Pengganti 'value'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fonnte_wa');
    }
};