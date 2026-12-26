<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    //
    protected $table = 'tbbuku';
    protected $primaryKey = 'ISBN';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'ISBN',
        'Judul',
        'Genre',
        'Author',
        'Harga',
        'Tahun_terbit',
        'Status_loan',
        'No_rak',
        'Stok',
        'Cover',
    ];

    public $timestamps = false;

    public function getCoverUrlAttribute(): string
    {
        return app(MediaStorage::class)->url('bookCover', $this->Cover);
    }
}
