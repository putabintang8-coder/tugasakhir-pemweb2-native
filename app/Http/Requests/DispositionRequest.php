<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DispositionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'decision' => ['required','in:musnah,permanen,dinilai_kembali'],
            'notes' => ['required','string','max:2000'],
            'next_review_on' => ['exclude_unless:decision,dinilai_kembali','required','date_format:Y-m-d','after:'.now('Asia/Jakarta')->toDateString()],
        ];
    }
}
