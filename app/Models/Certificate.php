<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id',
        'song_id',
        'issued_at'
    ];

    public function song()
    {
        return $this->belongsTo(Song::class);
    }
}
