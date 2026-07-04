<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserWallet extends Model
{
    protected $table = 'users_wallet';

    protected $fillable = [
        'UserID', 'Amount'
    ];


    public function user(){
        return $this->belongsTo('App\User', 'UserID','id');
    }
}
