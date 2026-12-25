<?php

namespace App\Http\Requests\Agency;

use App\Support\AgencyOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAgencyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAgency() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            // Public Business Info
            'agency_name' => ['required', 'string', 'max:180'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'city' => ['required', 'string', Rule::in(AgencyOptions::cities())],
            'office_address' => ['required', 'string', 'max:500'],
            'google_maps_url' => ['nullable', 'url', 'max:500'],
            'whatsapp_no' => ['required', 'string', 'max:30'],
            'phone_no' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['string', Rule::in(AgencyOptions::services())],
            'target_countries' => ['required', 'array', 'min:1'],
            'target_countries.*' => ['string', Rule::in(AgencyOptions::countries())],

            // Confidential Verification Documents (Admin-only private storage)
            'trade_license_doc' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'owner_nid_doc' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'office_photo_doc' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'bmet_rl_no' => ['nullable', 'string', 'max:80'],
            'bmet_rl_doc' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'mocat_atab_no' => ['nullable', 'string', 'max:80'],
            'mocat_atab_doc' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }
}
