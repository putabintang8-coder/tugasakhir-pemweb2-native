<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArchiveAccessRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['bail', 'nullable', 'required_without:unit_id', 'prohibits:unit_id', 'integer', Rule::exists('users', 'id')->where('is_active', true)],
            'unit_id' => ['bail', 'nullable', 'required_without:user_id', 'integer', 'exists:units,id'],
            'permission' => ['required', Rule::in(['view', 'download', 'edit'])],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required_without' => 'Pilih satu pengguna atau satu unit kerja.',
            'unit_id.required_without' => 'Pilih satu pengguna atau satu unit kerja.',
            'user_id.prohibits' => 'Pilih hanya satu penerima izin.',
        ];
    }
}
