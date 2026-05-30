<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
            'schedule_id' => ['required', 'exists:schedules,id'],
            'ticket_class' => ['required', 'in:ekonomi,bisnis,vip'],
            'passengers' => ['required', 'array', 'min:1', 'max:10'],
            'passengers.*.name' => ['required', 'string', 'max:255'],
            'passengers.*.nik' => ['required', 'string', 'size:16'],
            'passengers.*.phone' => ['nullable', 'string', 'max:20'],
            'passengers.*.type' => ['required', 'in:dewasa,anak,bayi'],
        ];
    }
}
