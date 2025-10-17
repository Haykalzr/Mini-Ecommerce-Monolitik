<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggans';
    public $primarykey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'nama_pelanggan',
        'email',
        'alamat'
    ];

    public static $rules = [
        'nama_pelanggan' => 'required',
        'email' => 'required | email',
        'alamat' => 'required'
    ];
}
