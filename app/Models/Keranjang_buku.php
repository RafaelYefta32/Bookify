<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keranjang_buku extends Model
{
    protected $table = 'tbkeranjang_buku';
    public $timestamps = false;

    protected $fillable = [
        'ID_Keranjang',
        'ISBN',
        'Status',
        'Total_harga',
        'Jumlah_buku',
    ];
}
