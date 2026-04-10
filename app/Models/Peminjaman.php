<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans'; // Paksa nama tabel agar tidak eror SQL

    protected $fillable = [
        'user_id', 
        'alat_id', 
        'tgl_pinjam', 
        'tgl_kembali', 
        'status_peminjaman', 
        'durasi'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function alat() {
        return $this->belongsTo(Alat::class);
    }

    /**
     * Scope untuk filter berdasarkan periode tanggal pinjam
     */
    public function scopeByPeriode($query, $periode = 'bulan_ini', $start = null, $end = null)
    {
        if ($start && $end) {
            return $query->whereBetween('tgl_pinjam', [$start, $end]);
        }
        
        switch ($periode) {
            case 'bulan_lalu':
                return $query->whereYear('tgl_pinjam', now()->subMonth()->year)
                             ->whereMonth('tgl_pinjam', now()->subMonth()->month);
            case 'bulan_ini':
            default:
                return $query->whereYear('tgl_pinjam', now()->year)
                             ->whereMonth('tgl_pinjam', now()->month);
        }
    }
}
