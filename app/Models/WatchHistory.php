<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WatchHistory extends Model
{
    protected $fillable = ['user_id', 'movie_id', 'progress'];  
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
