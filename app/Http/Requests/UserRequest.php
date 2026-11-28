<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($this->route('user'))],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'is_active' => ['required', 'boolean'],
            'password' => [$this->route('user') ? 'nullable' : 'required', 'string', 'min:12', 'max:72', 'confirmed'],
        ];
    }

    public function accountValues(): array
    {
        $values = $this->safe()->except('password');
        if ($this->filled('password')) {
            $values['password_hash'] = Hash::make($this->validated('password'));
        }
        return $values;
    }
}
