<?php

namespace App\Http\Requests;

use App\Http\Requests\ApiRequest;
use Illuminate\Foundation\Http\FormRequest;

class CreateAppointmentRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'service_id' => 'required|string',
            'description' => 'required|string',
            'date' => 'required|string',
            'time' => 'required|string',
            'address' => 'required|string',
            
        ];
    }
}
