<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens; 

class User extends Authenticatable
{
    use Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','provider','provider_id','device_type','device_id','device_token'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $appends = ['profile_image'];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getProfileImageAttribute()
    {

        if ($this->profile) {
            $url = url('public/images/profile/' . $this->profile);
        } else {
            $url = url('public/images/user_default.png');
        }
        return $url;
    }
    
    public function user_role()
    {
        return $this->hasOne('App\UserRole');
    }

    public function offered_services()
    {
        return $this->hasMany('App\OfferedService');
    }

    public function user_availabilities()
    {
        return $this->hasMany('App\UserAvailability');
    }

    public function provider_document()
    {
        return $this->hasMany('App\ProviderDocument' ,'user_id' , 'id');
    }

    public function bookings()
    {
        return $this->hasMany('App\Appointment','provider_id','id');
    }
    public function leads()
    {
        return $this->hasMany('App\Appointment','provider_id','id');
    }

    public static function getImage($folder,$name){
        if($name){
            $url = url('public/images/'.$folder.'/' . $name);
           }
           else{
            $url = url('public/images/user_default.png');
           }
           return $url;
    }
    public function providerServices(){
        return $this->hasMany('App\ProviderService','user_id','id');
    }

    public function providerLeads(){
        return $this->hasMany('App\ProviderLead','provider_id','id');
    }
    public function providerLocation(){
        return $this->hasMany('App\ProviderLocation','provider_id','id')->where('status','active');
    }

    public function userWallet()
    {
        return $this->hasMany('App\UserWallet','UserID','id');
    }
}
