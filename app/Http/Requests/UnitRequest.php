<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'parent_id' => ['nullable', 'integer', 'exists:units,id'],
            'code' => ['required', 'string', 'max:20', Rule::unique('units')->ignore($this->route('unit'))],
        ];
    }
}
