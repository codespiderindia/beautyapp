<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';

    public function offered_services(){
        return $this->hasMany('App\OfferedService');
    }
}
