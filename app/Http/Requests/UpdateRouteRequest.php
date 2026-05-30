<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRouteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'origin_port' => ['required', 'string', 'max:255'],
            'destination_port' => ['required', 'string', 'max:255'],
            'origin_code' => ['required', 'string', 'max:10'],
            'destination_code' => ['required', 'string', 'max:10'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:1'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }
}
