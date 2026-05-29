<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_transaksi', function (Blueprint $table) {
    $table->id('id_transaksi'); // Primary Key sesuai PDF[cite: 1]
    $table->unsignedBigInteger('id_pelanggan'); // Foreign Key ke tb_user[cite: 1]
    $table->date('tanggal');
    $table->integer('total_harga');
    $table->timestamps();

    // Relasi ke tabel user
    $table->foreign('id_pelanggan')->references('id')->on('users')->onDelete('cascade');
});
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_transaksi');
    }
};