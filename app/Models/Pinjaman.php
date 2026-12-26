<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    //
    protected $table = 'tbpinjaman';

    protected $primaryKey = 'ID_Pinjaman';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'ID_Pinjaman',
        'ID_User',
        'ISBN',
        'Tanggal_pinjam',
        'Tanggal_max_kembali',
        'Tanggal_kembali',
        'Status',
    ];
}
