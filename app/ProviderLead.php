<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProviderLead extends Model
{
    protected $table = 'provider_leads';

    protected $fillable = [
        'lead_id', 'provider_id'
    ];
    public function lead(){
        return $this->belongsTo('App\Lead','lead_id','id');
    }
    public function provider(){
        return $this->belongsTo('App\User','provider_id','id');
    }
}
