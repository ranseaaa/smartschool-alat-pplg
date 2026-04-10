<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id',
        'nama_alat',
        'status',
        'kode_alat',          // <-- tambahkan ini
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // TAMBAHKAN METHOD BOOTED INI
    protected static function booted()
    {
        static::creating(function ($alat) {
            // Hitung jumlah alat yang sudah ada (untuk menentukan nomor urut berikutnya)
            $count = Alat::count(); // total data saat ini (sebelum insert)
            $nextNumber = $count + 1;
            $alat->kode_alat = 'PPLG-AL' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        });
    }
}