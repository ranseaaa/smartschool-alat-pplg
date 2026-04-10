<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // Menentukan nama tabel (karena Laravel defaultnya mencari tabel jamak 'kategoris')
    protected $table = 'kategoris';

    // Daftar kolom yang boleh diisi secara massal (Mass Assignment)
    protected $fillable = [
        'nama_kategori',
    ];

    /**
     * Relasi: Satu Kategori bisa memiliki banyak Alat (One to Many)
     */
    public function alats()
    {
        return $this->hasMany(Alat::class);
    }
}