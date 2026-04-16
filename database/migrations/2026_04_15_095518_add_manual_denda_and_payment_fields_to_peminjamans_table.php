<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            // Untuk denda manual (diisi petugas)
            $table->decimal('denda_manual', 15, 2)->nullable()->after('denda');
            // Untuk pembayaran online (siswa)
            $table->string('payment_method')->nullable()->after('metode_pembayaran'); // qris/transfer
            $table->string('payment_bank')->nullable()->after('payment_method'); // BCA, Mandiri, dll
            $table->string('payment_account')->nullable()->after('payment_bank'); // nomor rekening
            $table->string('qris_image')->nullable()->after('payment_account'); // path foto QRIS
            $table->enum('payment_status', ['pending', 'paid', 'confirmed'])->default('pending')->after('qris_image');
        });
    }

    public function down()
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['denda_manual', 'payment_method', 'payment_bank', 'payment_account', 'qris_image', 'payment_status']);
        });
    }
};