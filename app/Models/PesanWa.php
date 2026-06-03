<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesanWa extends Model
{
    protected $table = 'pesan_wa'; // Memaksa nama tabel
    protected $primaryKey = 'id_pesan';

    protected $fillable = [
        'no_wa', 
        'isi_pesan', 
        'status', 
        'respon_server'
    ];
}