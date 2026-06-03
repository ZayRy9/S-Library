<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eksemplar extends Model
{
    protected $table = 'eksemplar'; // ✅ Diperbaiki (sebelumnya 'admin')
    protected $primaryKey = 'id_eksemplar'; 
    
    protected $fillable = [
        'id_buku', 'label_internal', 'status'
    ];

    // Eksemplar ini merujuk ke detail katalog buku apa?
    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }

    // Riwayat peminjaman
    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_eksemplar', 'id_eksemplar');
    }
}