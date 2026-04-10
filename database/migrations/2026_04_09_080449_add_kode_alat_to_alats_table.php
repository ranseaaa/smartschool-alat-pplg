<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('alats', function (Blueprint $table) {
            // Tambah kolom kode_alat setelah id, unik
            $table->string('kode_alat')->unique()->after('id');
            // Jika masih ada kolom merk dan ingin dihapus
            if (Schema::hasColumn('alats', 'merk')) {
                $table->dropColumn('merk');
            }
        });

        // Isi kode_alat untuk data lama (berdasarkan kategori dan id)
        $alats = \App\Models\Alat::with('kategori')->get();
        foreach ($alats as $alat) {
            $prefix = match ($alat->kategori->nama_kategori ?? 'UMUM') {
                'Elektronik' => 'ELK',
                'Komponen Komputer' => 'KOM',
                default => 'ALAT',
            };
            // Format: PREFIX-001
            $alat->kode_alat = $prefix . '-' . str_pad($alat->id, 3, '0', STR_PAD_LEFT);
            $alat->saveQuietly();
        }
    }

    public function down()
    {
        Schema::table('alats', function (Blueprint $table) {
            $table->dropColumn('kode_alat');
            // jika sebelumnya drop merk, bisa rollback dengan menambah lagi
        });
    }
};