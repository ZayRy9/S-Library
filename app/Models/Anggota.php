<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    protected $table = 'anggota'; 
    protected $primaryKey = 'id_anggota'; 
    
    protected $fillable = [
        'nama_anggota', 'kelas', 'no_wa', 'uid_rfid'
    ];

    // Satu Anggota bisa memiliki banyak data Transaksi
    public function transaksi(): HasMany
    {
        // Parameter: (Model Tujuan, Foreign Key di tabel tujuan, Local Key di tabel ini)
        return $this->hasMany(Transaksi::class, 'id_anggota', 'id_anggota');
    }
}