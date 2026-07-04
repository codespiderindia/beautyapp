<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmergencyAlerts extends Model
{
    protected $table = 'emergency_alerts';

    protected $fillable = [
        'appointment_id', 'provider_id', 'type','status',
    ];

    
    public function appointment(){
        return $this->belongsTo('App\Appointment','appointment_id','id');
    }

    public function provider(){
        return $this->belongsTo('App\User','provider_id','id');
    }
    

}
