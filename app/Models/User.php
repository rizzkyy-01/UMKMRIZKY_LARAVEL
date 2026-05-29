<?php

namespace App\Models;

// Tambahkan library Authenticatable bawaan Laravel
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Sesuaikan nama tabel dengan migration (users)
    protected $table = 'users';

    // Kolom yang boleh diisi secara massal sesuai PDF
    protected $fillable = [
        'nama', 
        'email', 
        'username', 
        'password', 
        'hp', 
        'alamat', 
        'role'
    ];

    // Menyembunyikan password saat data user dipanggil (keamanan)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casting agar role terbaca dengan benar
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Laravel otomatis nge-hash password
    ];

    /**
     * Relasi: Satu user bisa punya banyak transaksi
     */
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_pelanggan', 'id');
    }
}