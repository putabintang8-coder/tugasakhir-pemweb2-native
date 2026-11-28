<?php

namespace App\Http\Requests;

class LoginRequest extends EmailRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'password' => ['required', 'string'],
        ];
    }
}
