<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleRequest extends FormRequest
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
            'ship_id' => ['required', 'exists:ships,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'departure_date' => ['required', 'date', 'after_or_equal:today'],
            'departure_time' => ['required', 'date_format:H:i'],
            'arrival_time' => ['nullable', 'date_format:H:i'],
            'price_economy' => ['required', 'numeric', 'min:0'],
            'price_business' => ['required', 'numeric', 'min:0'],
            'price_vip' => ['required', 'numeric', 'min:0'],
            'available_economy' => ['required', 'integer', 'min:0'],
            'available_business' => ['required', 'integer', 'min:0'],
            'available_vip' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:aktif,penuh,dibatalkan'],
        ];
    }
}
