<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';
    public $primarykey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'nama_produk',
        'deskripsi',
        'harga',
        'stok'
    ];

    public static $rules = [
        'nama_produk' => 'required',
        'deskripsi' => 'string',
        'harga' => 'required | double | min:1',
        'stok' => 'required | integer | min:0'
    ];
}
