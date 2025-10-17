<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanans';
    public $primarykey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_pelanggan',
        'id_produk',
        'jumlah',
        'total_harga',
        'status_pesanan'
    ];

    public static $rules = [
        'id_pelanggan' => 'required',
        'id_produk' => 'required',
        'jumlah' => 'required | min:1',
        'total_harga' => 'required | min:1',
        'status_pesanan' => 'required'
    ];
}
