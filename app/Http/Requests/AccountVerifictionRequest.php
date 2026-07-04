<?php

namespace App\Http\Requests;

use App\Http\Requests\ApiRequest;
use Illuminate\Foundation\Http\FormRequest;

class AccountVerifictionRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'id_proof' => 'required|mimes:jpeg,jpg,png,gi',
            'message' => 'required|string',
            'mobile_no' => 'required|numeric',
        ];
    }
}
