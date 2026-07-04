<?php

namespace App\Http\Requests;

use App\Http\Requests\ApiRequest;
use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'identity_proof' => 'required',
            'address_proof' => 'required',
            'right_to_work_proof' => 'required',
            'qualification' => 'required',
            'insurance_certificate' => 'required',
            'incorporation_certificate' => 'required',
        ];
    }
}
