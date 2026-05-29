<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_detail', function (Blueprint $table) {
            $table->id('id_detail'); // Primary Key sesuai PDF[cite: 1]
            $table->unsignedBigInteger('id_transaksi'); // Relasi ke tb_transaksi[cite: 1]
            $table->unsignedBigInteger('id_produk'); // Relasi ke tb_produk[cite: 1]
            $table->integer('jumlah'); // Kuantitas barang yang dibeli[cite: 1]
            $table->timestamps();
        
            // Relasi
            $table->foreign('id_transaksi')->references('id_transaksi')->on('tb_transaksi')->onDelete('cascade');
            $table->foreign('id_produk')->references('id')->on('tb_produk')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_detail');
    }
};