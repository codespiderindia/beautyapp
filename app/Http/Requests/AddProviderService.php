<?php

namespace App\Http\Requests;

use App\Http\Requests\ApiRequest;
use Illuminate\Foundation\Http\FormRequest;

class AddProviderService extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'service_name' => 'required|string',
            'duration' => 'required|string',
            'price' => 'required|string',
        ];
    }
}
