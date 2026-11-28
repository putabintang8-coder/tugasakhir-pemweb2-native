<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RetentionScheduleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'active_years' => ['required', 'integer', 'between:0,4294967295'],
            'inactive_years' => ['required', 'integer', 'between:0,4294967295'],
            'final_disposition' => ['required', Rule::in(array_keys(config('archive.dispositions')))],
            'notes' => ['nullable', 'string', 'max:16000'],
        ];
    }
}
