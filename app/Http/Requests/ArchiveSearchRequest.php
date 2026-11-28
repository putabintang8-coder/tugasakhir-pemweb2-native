<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArchiveSearchRequest extends FormRequest
{
    protected $redirectRoute = 'archives.index';

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:160'],
            'classification_id' => ['nullable', 'integer', 'exists:classifications,id'],
            'unit_id' => ['nullable', 'integer', 'exists:units,id'],
            'tag_id' => ['nullable', 'integer'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', Rule::when($this->filled('date_from'), 'after_or_equal:date_from')],
            'confidentiality' => ['nullable', Rule::in(['publik', 'internal', 'rahasia'])],
            'status' => ['nullable', Rule::in(['draft', 'aktif', 'inaktif', 'musnah', 'permanen'])],
            'page' => ['nullable', 'integer', 'between:1,2147483647'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_from.date_format' => 'Tanggal awal tidak valid.',
            'date_to.date_format' => 'Tanggal akhir tidak valid.',
            'date_to.after_or_equal' => 'Tanggal akhir harus sama dengan atau sesudah tanggal awal.',
        ];
    }
}
