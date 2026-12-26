<?php

namespace App\Models;

use App\Support\MediaStorage;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $table = "tbuser";
    protected $fillable = [
        'name',
        'phone_number',
        'email',
        'password',
        'Image',
        'user_type'
    ];

    public function getImageUrlAttribute(): string
    {
        return app(MediaStorage::class)->url('profilePicture', $this->Image);
    }

}
