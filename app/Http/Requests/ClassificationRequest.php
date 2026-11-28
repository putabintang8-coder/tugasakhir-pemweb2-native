<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClassificationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'parent_id' => ['nullable', 'integer', 'exists:classifications,id'],
            'code' => ['required', 'string', 'max:30', Rule::unique('classifications')->ignore($this->route('classification'))],
            'retention_schedule_id' => ['nullable', 'integer', 'exists:retention_schedules,id'],
        ];
    }
}
