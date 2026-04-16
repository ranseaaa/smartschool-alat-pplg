<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjamans', 'status_pembayaran')) {
                $table->enum('status_pembayaran', ['belum', 'lunas'])->default('belum')->after('denda');
            }
            if (!Schema::hasColumn('peminjamans', 'metode_pembayaran')) {
                $table->string('metode_pembayaran')->nullable()->after('status_pembayaran');
            }
        });
    }

    public function down()
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['status_pembayaran', 'metode_pembayaran']);
        });
    }
};