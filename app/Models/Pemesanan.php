<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'tbpemesanan';
    protected $primaryKey = 'ID_Pemesanan';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'ID_Pemesanan',
        'Alamat',
        'Metode_kirim',
        'Tanggal',
    ];
}
