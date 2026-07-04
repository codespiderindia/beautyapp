<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProviderLocation extends Model
{
    protected $table = 'provider_locations';

    protected $fillable = [
        'provider_id', 'address','city','country','postal_code','latitude','longitude'
    ];

    public function scopeIsWithinMaxDistance($query, $coordinates, $radius = 5) {

        $haversine = "(6371 * acos(cos(radians(" . $coordinates['latitude'] . ")) 
                        * cos(radians(`latitude`)) 
                        * cos(radians(`longitude`) 
                        - radians(" . $coordinates['longitude'] . ")) 
                        + sin(radians(" . $coordinates['latitude'] . ")) 
                        * sin(radians(`latitude`))))";
    
        return $query->select('id', 'provider_id')
                     ->selectRaw("{$haversine} AS distance")
                     ->whereRaw("{$haversine} < ?", [$radius]);
    }

    public function provider(){
        return $this->belongsTo('App\User','provider_id','id');
    }
}
