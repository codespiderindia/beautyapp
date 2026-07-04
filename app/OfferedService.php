<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OfferedService extends Model
{
    protected $table = 'offered_services';

    public function service(){
        return $this->belongsTo('App\Service');
    }

    public function user(){
        return $this->belongsTo('App\User');
    }
}
