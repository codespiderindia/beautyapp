<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserAvailability extends Model
{
    protected $table = 'user_availabilities';

    protected $fillable = [
        'user_id', 'day','start_time','end_time','working'
    ];


    public function user(){
        return $this->belongsTo('App\User');
    }
}
