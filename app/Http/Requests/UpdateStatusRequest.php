<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool { return true; }

public function rules(): array
{
    return [
        'status' => ['required', 'string', 'in:Diproses,Selesai,Ditolak'],
        'notes'  => ['required', 'string', 'max:500'],
    ];
}
}
