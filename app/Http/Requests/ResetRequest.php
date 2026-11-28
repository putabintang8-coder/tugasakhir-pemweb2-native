<?php

namespace App\Http\Requests;

class ResetRequest extends EmailRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:12', 'max:72', 'confirmed'],
        ];
    }
}
