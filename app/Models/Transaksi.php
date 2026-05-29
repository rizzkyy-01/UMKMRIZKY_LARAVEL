<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'tb_transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = ['id_pelanggan', 'tanggal', 'total_harga', 'status_pesanan'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_pelanggan');
    }

    public function detail()
    {
        return $this->hasMany(Detail::class, 'id_transaksi');
    }
}