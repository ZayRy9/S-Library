<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Presensi extends Model
{
    protected $table = 'presensi'; // ✅ Tambahkan ini
    protected $primaryKey = 'id_presensi'; // Opsional, sesuaikan jika kamu buat id kustom di migrasi

    protected $fillable = ['id_anggota', 'tanggal_presensi', 'waktu_presensi'];

    public function anggota() // ✅ Ganti 'member' jadi 'anggota'
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }

    public function getPeriodAttribute()
    {
        if (!$this->waktu_presensi) return '-';
        
        $time = Carbon::parse($this->waktu_presensi)->format('H:i');

        if ($time >= '07:00' && $time < '07:40') return 'Jam ke-1';
        if ($time >= '07:40' && $time < '08:20') return 'Jam ke-2';
        if ($time >= '08:20' && $time < '09:00') return 'Jam ke-3';
        if ($time >= '09:00' && $time < '09:40') return 'Jam ke-4';
        if ($time >= '09:40' && $time < '10:00') return 'Istirahat 1';
        if ($time >= '10:00' && $time < '10:40') return 'Jam ke-5';
        if ($time >= '10:40' && $time < '11:20') return 'Jam ke-6';
        if ($time >= '11:20' && $time < '12:00') return 'Jam ke-7';
        if ($time >= '12:00' && $time < '12:30') return 'Istirahat 2';
        if ($time >= '12:30' && $time < '13:10') return 'Jam ke-8';
        if ($time >= '13:10' && $time < '13:50') return 'Jam ke-9';
        if ($time >= '13:50' && $time <= '14:40') return 'Jam ke-10';
        if ($time > '14:40' && $time <= '16:00') return 'Sepulang Sekolah';
        
        return 'Luar Jam Operasional';
    }
}