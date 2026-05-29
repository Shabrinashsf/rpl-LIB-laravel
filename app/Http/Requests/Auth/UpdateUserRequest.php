<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string'],
            'phone_number' => ['nullable', 'string'],
            'prodi_id' => ['nullable', 'uuid', 'exists:prodis,id'],
            'batch' => ['nullable', 'integer'],
            'profile_img' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:1024'],
        ];
    }
}