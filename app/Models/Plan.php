<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Subscription;

class Plan extends Model
{
    protected $table = 'plans';
    protected $fillable = [
        'name',
        'price',
        'duration',
        'video_quality',
        'screens',
        'is_ad_free',
    ];

    public function subscriptions(){
        return $this->hasMany(Subscription::class);
    }
}
