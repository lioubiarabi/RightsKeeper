<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = [
        'user_id',
        'album_id',
        'title',
        'lyrics',
        'status',
        'spotify_id',
        'released_at',
    ];

    protected $casts = [
        'released_at' => 'datetime',
    ];


    public function isSingle(): bool
    {
        return is_null($this->album_id);
    }

    public function isCertified(): bool
    {
        return $this->status === 'public';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function credits()
    {
        return $this->hasMany(Credit::class);
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }
}
