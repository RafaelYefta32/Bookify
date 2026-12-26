<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'tbpembayaran';
    protected $primaryKey = 'ID_Pembayaran';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'ID_Pembayaran',
        'ID_Pemesanan',
        'Total_harga',
        'Tanggal',
        'Status',
        'Metode_bayar'
    ];
}
