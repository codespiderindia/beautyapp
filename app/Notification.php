<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $appends = ['info_data'];
    
    protected $table = 'notifications';

    protected $fillable = [
        'from_id', 'to_id','message','data'
    ];

    public function getInfoDataAttribute()
    {
        return json_decode($this->data);
    }

    public function fromUser(){
        return $this->belongsTo('App\User','from_id','id');
    }
    public function toUser(){
        return $this->belongsTo('App\User','to_id','id');
    }

    public static function saveNotification($from_id, $to_id,$message,$data){
        $info = [];
        $info['from_id'] = $from_id;
        $info['to_id'] = $to_id;
        $info['message'] = $message;
        $info['data'] = json_encode($data);
        self::create($info);
        return true;
    }
}
