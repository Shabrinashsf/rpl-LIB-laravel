<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'phone_number' => ['required', 'string'],
            'prodi_id' => ['required', 'uuid', 'exists:prodis,id'],
            'batch' => ['required', 'integer'],
            'profile_img' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:1024'],
        ];
    }
}