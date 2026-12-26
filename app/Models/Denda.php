<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'tbdenda';
    protected $primaryKey = 'ID_Denda';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'ID_Denda',
        'ID_Pinjaman',
        'Jumlah',
    ];
}
