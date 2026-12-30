<?php

namespace App\Http\Requests\Client;

use App\Support\AgencyOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTouristProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTourist() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:25', Rule::unique('users', 'phone')->ignore($this->user()?->user_id, 'user_id')],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'preferred_country' => ['required', 'string', Rule::in(AgencyOptions::countries())],
            'travel_month' => ['required', 'string', 'max:60'],
            'trip_purpose' => ['required', 'string', Rule::in(AgencyOptions::touristPurposes())],
            'budget' => ['nullable', 'integer', 'min:20000', 'max:50000000'],
            'passport_status' => ['required', 'string', Rule::in(AgencyOptions::touristPassportStatuses())],
            'additional_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
