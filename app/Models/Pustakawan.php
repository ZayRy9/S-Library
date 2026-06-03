<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pustakawan extends Model
{
    use HasFactory;

    protected $table = 'pustakawan'; // Memaksa nama tabel menjadi 'admin'
    protected $primaryKey = 'id_pustakawan'; // Memaksa ID

    protected $fillable = [
        'nama_pustakawan',
        'email',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id_pustakawan', 'id_pustakawan');
    }
}