<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            // Nambahin status pengiriman, defaultnya pas orang baru pesen itu 'pending'
            $table->enum('status_pesanan', ['pending', 'diproses', 'dikirim', 'selesai'])->default('pending')->after('total_harga');
        });
    }

    public function down()
    {
        Schema::table('tb_transaksi', function (Blueprint $table) {
            $table->dropColumn('status_pesanan');
        });
    }
};