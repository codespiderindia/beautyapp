<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProviderDocument extends Model
{
    protected $fillable = [
        'user_id', 'document_type','document_name', 'document_number','document_attachment', 'identity_proof', 'address_proof','right_to_work_proof','qualification','insurance_certificate','incorporation_certificate'
    ];
}
