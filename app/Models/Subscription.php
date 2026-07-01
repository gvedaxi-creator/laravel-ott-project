<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Plan;
class Subscription extends Model
{
    protected $table = 'subscriptions';
    protected $fillable = [
        'user_id','plan_id','start_date','end_date','amount'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function plan(){
        return $this->belongsTo(Plan::class);
    }
}
