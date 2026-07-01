<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Review;

class Movie extends Model
{
    protected $table = 'movies';
    protected $fillable = ['title', 'description',  'poster', 'video', 'duration', 'release_date'];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
