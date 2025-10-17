<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitass';
    public $primarykey = 'id';
    public $timestamps = true;
    
    protected $fillable = [
        'tipe_aksi',
        'detail_aksi'
    ]; 
}
