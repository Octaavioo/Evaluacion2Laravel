<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = [
        'title',
        'artist',
        'file'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'song_user');
    }
}