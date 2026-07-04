<?php

namespace App\Http\Requests;

use App\Http\Requests\ApiRequest;
use Illuminate\Foundation\Http\FormRequest;

class SocilaLoginRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name'=> 'required|max:50',
            'last_name'=> 'required|max:50',
            'email' => 'required|string|email',
            'type'=> 'required',
            'profile_image'=> 'required'
                 
        ];
    }
}
