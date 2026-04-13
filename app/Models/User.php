<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'status',
        'password',
        'spotify_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function albums()
    {
        return $this->hasMany(Album::class);
    }
    public function songs()
    {
        return $this->hasMany(Song::class);
    }

    public function credits()
    {
        return $this->hasMany(Credit::class);
    }
}
