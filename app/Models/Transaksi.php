<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi'; 
    protected $primaryKey = 'id_transaksi'; 
    
    protected $fillable = [
        'id_anggota',
        'id_eksemplar',
        'tanggal_peminjaman',
        'tanggal_jatuh_tempo', 
        'tanggal_pengembalian', 
        'denda',
        'status',
    ];

    // 💡 TAMBAHKAN INI: Memaksa Laravel membaca kolom sebagai objek Datetime/Carbon mutakhir
    protected $casts = [
        'tanggal_peminjaman'   => 'datetime',
        'tanggal_jatuh_tempo'  => 'datetime',
        'tanggal_pengembalian' => 'datetime',
    ];

    // ===== RELASI =====
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }

    public function eksemplar()
    {
        return $this->belongsTo(Eksemplar::class, 'id_eksemplar', 'id_eksemplar'); 
    }

    // ===== ACCESSOR UNTUK WAKTU PEMINJAMAN =====
    public function getBorrowPeriodAttribute()
    {
        if (!$this->tanggal_peminjaman) return '-'; 

        // Karena sudah di-cast ke datetime, kita bisa langsung pakai format() milik Carbon
        $time = $this->tanggal_peminjaman->format('H:i');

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

    // ===== HITUNG DENDA (Logic Murni) =====
    public function calculateFine($checkDate = null)
    {
        // Karena sudah dicasting, tidak perlu Carbon::parse() lagi untuk property internal
        if ($this->status == 'returned' && $this->tanggal_pengembalian) {
            $checkDate = $this->tanggal_pengembalian;
        } else {
            $checkDate = ($checkDate ?? Carbon::today())->startOfDay();
        }
        
        $dueDate = $this->tanggal_jatuh_tempo->startOfDay();

        if ($checkDate->lte($dueDate)) {
            return 0;
        }

        $daysLate = $dueDate->diffInDays($checkDate);
        return $daysLate * 1000; 
    }
}