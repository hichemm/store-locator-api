<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true; // tu gères les rôles dans le controller
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'city' => 'required|string',
            'address' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'phone' => 'nullable|string',
            'company_id' => 'nullable|integer|exists:companies,id'
        ];
    }
}
