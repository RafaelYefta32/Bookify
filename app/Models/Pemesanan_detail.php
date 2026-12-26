<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan_detail extends Model
{
    protected $table = 'tbpemesanan_detail';
    public $timestamps = false;

    protected $fillable = [
        'ID_Keranjang',
        'ID_Pemesanan',
        'ISBN',
        'Jumlah_buku',
        'Total_harga',
    ];
}
