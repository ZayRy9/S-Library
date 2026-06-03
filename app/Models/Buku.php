<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $table = 'buku'; // Diperbaiki komentarnya
    protected $primaryKey = 'id_buku'; 
    
    protected $fillable = [
        'judul_buku', 'kategori', 'pengarang', 'penerbit', 'tahun_terbit', 'asal_buku', 'isbn', 'cover_buku'
    ];

    // Relasi 1 Buku punya Banyak Eksemplar
    public function eksemplar(): HasMany
    {
        return $this->hasMany(Eksemplar::class, 'id_buku', 'id_buku');
    }
}