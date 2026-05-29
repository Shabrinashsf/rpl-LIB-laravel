<?php

namespace App\Http\Requests\Borrow;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBorrowStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:borrowed,returned'],
            'due_date' => ['nullable', 'required_if:status,borrowed', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}