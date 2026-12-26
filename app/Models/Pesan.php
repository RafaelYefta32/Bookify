<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'tbpesan';
    protected $primaryKey = 'ID_Pesan';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'ID_Pesan',
        'ID_User',
        'Subjek',
        'Pesan',
        'Reply',
        'Tanggal',
    ];
}
