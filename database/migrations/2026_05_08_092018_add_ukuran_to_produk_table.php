<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    // Ganti 'produk' jadi 'tb_produk'
    Schema::table('tb_produk', function (Blueprint $table) {
        $table->string('ukuran')->nullable()->after('kategori');
    });
}

public function down(): void
{
    Schema::table('tb_produk', function (Blueprint $table) {
        $table->dropColumn('ukuran');
    });
}
};