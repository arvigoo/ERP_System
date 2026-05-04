<?php

namespace App\Modules\User\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Set ke true agar sementara semua user bisa menambah data
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email', // Cek agar email tidak duplikat [cite: 321]
            'password' => 'required|min:8|confirmed', // 'confirmed' mencari input 'password_confirmation'
        ];
    }
}