<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Produk;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin (Pakai updateOrCreate biar gak error Duplicate Entry)
        User::updateOrCreate(
            ['username' => 'admin'], // Cek berdasarkan username
            [
                'nama'     => 'Admin Wingman',
                'email'    => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'hp'       => '08123456789',
                'alamat'   => 'Cirebon',
                'role'     => 'admin',
            ]
        );

        // 2. Buat Data Produk Awal (Pakai updateOrCreate biar aman)
        Produk::updateOrCreate(
            ['nama' => 'Wingman Denim Indigo 14oz'], // Cek berdasarkan nama produk
            [
                'harga'     => 450000,
                'stok'      => 20,
                'poto'      => 'denim1.jpg',
                'kategori'  => 'Celana',
                'deskripsi' => 'Selvedge denim berkualitas tinggi warna Indigo.',
            ]
        );
    }
}