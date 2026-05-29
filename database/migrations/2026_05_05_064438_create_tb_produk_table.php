<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {Schema::create('tb_produk', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->integer('harga');
        $table->integer('stok'); // Sesuai PDF[cite: 1]
        $table->text('poto');
        $table->string('kategori');
        $table->text('deskripsi'); // Sesuai PDF[cite: 1]
        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_produk');
    }
};