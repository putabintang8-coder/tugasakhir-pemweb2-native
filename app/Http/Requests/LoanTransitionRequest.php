<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoanTransitionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required','in:disetujui,ditolak,dipinjam,dikembalikan'],
        ];
    }
}
