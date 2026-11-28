<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool { return true; }

public function rules(): array
{
    return [
        'nim_nip'     => ['required', 'string'],
        'password'    => ['required', 'string'],
        'device_name' => ['nullable', 'string', 'max:50'],
        'fcm_token'   => ['nullable', 'string'],
    ];
}
}
