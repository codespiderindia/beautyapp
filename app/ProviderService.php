<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProviderService extends Model
{
    
    protected $fillable = [
        'user_id', 'category_id', 'service_name','duration','price'
    ];
    public function provider(){
        return $this->belongsTo('App\User','user_id','id');
    }
    public function category(){
        return $this->belongsTo('App\Service','category_id','id');
    }
}
