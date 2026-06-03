<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $primaryKey = 'id_user'; 

    protected $fillable = [
        'id_anggota',
        'id_pustakawan', // Ganti dari id_admin
        'username', 
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }

    // Ganti nama relasi menjadi pustakawan
    public function pustakawan()
    {
        return $this->belongsTo(Pustakawan::class, 'id_pustakawan', 'id_pustakawan');
    }

    // Helper untuk cek role
    public function isPustakawan()
    {
        return $this->id_pustakawan !== null;
    }

    public function isStudent()
    {
        return $this->id_anggota !== null;
    }
}