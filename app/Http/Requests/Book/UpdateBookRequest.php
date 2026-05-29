<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string'],
            'author' => ['nullable', 'string'],
            'publisher' => ['nullable', 'string'],
            'isbn' => ['nullable', 'string'],
            'published_year' => ['nullable', 'integer'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:1024'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['uuid', 'exists:tags,id'],
        ];
    }
}