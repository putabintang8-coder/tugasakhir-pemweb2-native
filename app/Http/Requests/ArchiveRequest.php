<?php

namespace App\Http\Requests;

use App\Models\Archive;
use App\Rules\ArchiveDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArchiveRequest extends FormRequest
{
    public function rules(): array
    {
        $archive = $this->route('archive');
        $needsFile = $this->input('archive_type') === 'digital' && !$archive?->currentFile()->exists();
        $unitRules = ['required', 'integer', 'exists:units,id'];
        if (!$this->user()->can('assignUnit', Archive::class)) {
            $unitRules[] = Rule::in([$this->user()->unit_id]);
        }
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:16000'],
            'archive_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:1000-01-01'],
            'archive_type' => ['required', Rule::in(['digital', 'fisik'])],
            'confidentiality' => ['required', Rule::in(['publik', 'internal', 'rahasia'])],
            'classification_id' => ['required', 'integer', 'exists:classifications,id'],
            'unit_id' => $unitRules,
            'physical_location' => ['nullable', 'required_if:archive_type,fisik', 'string', 'max:150'],
            'file' => ['bail', Rule::requiredIf($needsFile), 'nullable', 'file', 'max:'.(config('archive.upload_limit_mb') * 1024), new ArchiveDocument],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Unggah berkas untuk arsip digital.',
            'file.uploaded' => 'Unggahan gagal. Periksa ukuran berkas dan batas unggahan server.',
            'file.file' => 'Unggahan harus berupa berkas.',
            'file.max' => 'Ukuran berkas maksimal '.config('archive.upload_limit_mb').' MB.',
            'physical_location.required_if' => 'Isi lokasi penyimpanan arsip fisik.',
            'archive_date.date_format' => 'Tanggal arsip tidak valid.',
            'archive_date.after_or_equal' => 'Tahun arsip minimal 1000.',
        ];
    }
}
