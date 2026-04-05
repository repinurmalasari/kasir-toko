<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    public $timestamps = false;

    public function detilPenjualan()
    {
        return $this->hasMany(DetilPenjualan::class, 'penjualan_id');
    }

    protected $fillable = [
        'user_id',
        'pelanggan_id',
        'nomor_transaksi',
        'tanggal',
        'total',
        'tunai',
        'kembalian',
        'status',
        'subtotal',
        'pajak'
    ];

    protected $attributes = [
        'status' => 'selesai'
    ];
}
