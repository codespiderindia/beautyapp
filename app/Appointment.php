<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $table = 'appointments';

    protected $fillable = [
        'service_id', 'user_id', 'description','date','time','address',
    ];
    // public function offered_services(){
    //     return $this->hasMany('App\OfferedService');
    // }

    public function service(){
        // return $this->belongsTo('App\ProviderService','service_id','id');
    }
    public function user(){
        return $this->belongsTo('App\User','user_id','id');
    }

    public function provider(){
        return $this->belongsTo('App\User','provider_id','id');
    }
    public function recheduledBy(){
        return $this->belongsTo('App\User','rescheduled_by','id');
    }

    public function canceledBy(){
        return $this->belongsTo('App\User','cancel_by','id');
    }

}
