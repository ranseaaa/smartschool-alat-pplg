<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id', 'alat_id', 'durasi', 'tgl_pinjam', 'tgl_harus_kembali',
        'tgl_kembali', 'status_peminjaman', 'denda', 'kondisi_kembali', 'catatan_denda',
        'status_pembayaran', 'metode_pembayaran',
        'denda_manual', 'payment_method', 'payment_bank', 'payment_account', 'qris_image', 'payment_status', 'bukti_pembayaran',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function alat() {
        return $this->belongsTo(Alat::class);
    }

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

    public function hitungDenda($tgl_kembali_real, $kondisi)
    {
        $denda = 0;
        if ($this->tgl_harus_kembali && $tgl_kembali_real > $this->tgl_harus_kembali) {
            $hariTelat = $tgl_kembali_real->diffInDays($this->tgl_harus_kembali);
            $denda += $hariTelat * 5000;
        }
        if ($kondisi == 'rusak' && $this->denda_manual) {
            $denda += $this->denda_manual;
        }
        return $denda;
    }
}