<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool { return true; }

public function rules(): array
{
    return [
        'facility_id' => ['required', 'integer', 'exists:facilities,id'],
        'category'    => ['required', 'string', 'in:kelistrikan,ac,proyektor,sipil,jaringan'],
        'title'       => ['required', 'string', 'max:150'],
        'description' => ['required', 'string'],
        'photo'       => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
    ];
}
}
