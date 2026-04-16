<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->timestamp('tgl_harus_kembali')->nullable()->after('tgl_pinjam');
            $table->decimal('denda', 10, 2)->default(0)->after('tgl_kembali');
            $table->enum('kondisi_kembali', ['baik', 'rusak'])->nullable()->after('denda');
            $table->text('catatan_denda')->nullable()->after('kondisi_kembali');
        });
    }

    public function down()
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['tgl_harus_kembali', 'denda', 'kondisi_kembali', 'catatan_denda']);
        });
    }
};