<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama biar gak double kalau di-run ulang
        User::where('username', 'admin')->delete();

        User::create([
            'nama'     => 'Administrator',
            'username' => 'admin',
            'email'    => 'admin@wingman.com', // TAMBAHKAN INI
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'hp'       => '08123456789',
            'alamat'   => 'Kantor Wingman Denim'
        ]);
    }
}