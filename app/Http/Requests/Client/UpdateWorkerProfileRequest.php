<?php

namespace App\Http\Requests\Client;

use App\Support\AgencyOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isWorker() ?? false;
    }

    /**
     * Streamlined 5-field migrant worker profile (no document uploads).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:25', Rule::unique('users', 'phone')->ignore($this->user()?->user_id, 'user_id')],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'preferred_country' => ['required', 'string', Rule::in(AgencyOptions::countries())],
            'job_skill' => ['required', 'string', Rule::in(AgencyOptions::jobSkills())],
            'experience' => ['required', 'string', Rule::in(AgencyOptions::workerExperiences())],
            'passport_status' => ['required', 'string', Rule::in(AgencyOptions::workerPassportStatuses())],
        ];
    }
}
