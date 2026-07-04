<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $table = 'leads';

    protected $fillable = [
        'client_id', 'category_id', 'detail','date','time','address','start_time','end_time','postal_code','city','country','latitude','longitude'
    ];

    public function category(){
        return $this->belongsTo('App\Service','category_id','id');
    }
    public function client(){
        return $this->belongsTo('App\User','client_id','id');
    }
    public function providerLeads(){
        return $this->hasMany('App\ProviderLead','lead_id','id');
    }
    
}
