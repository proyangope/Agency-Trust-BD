<?php

namespace App\Http\Requests\Client;

use App\Models\User;
use App\Support\AgencyOptions;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isWorker() ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('phone') && is_string($this->input('phone'))) {
            $normalized = preg_replace('/[\s\-()]+/', '', trim($this->input('phone'))) ?? '';

            if (str_starts_with($normalized, '+8801')) {
                $normalized = '01' . substr($normalized, 5);
            } elseif (str_starts_with($normalized, '8801')) {
                $normalized = '01' . substr($normalized, 4);
            }

            $this->merge(['phone' => $normalized]);
        }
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
            'phone' => [
                'required',
                'string',
                'regex:/^01[3-9]\d{8}$/',
                Rule::unique('users', 'phone')->ignore($this->user()?->user_id, 'user_id'),
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value) || ! preg_match('/^01[3-9]\d{8}$/', $value)) {
                        return;
                    }

                    $exists = User::query()
                        ->where('user_id', '!=', $this->user()?->user_id)
                        ->whereIn('phone', [$value, '+88' . $value, '88' . $value])
                        ->exists();

                    if ($exists) {
                        $fail('This Bangladesh mobile number is already linked to another account.');
                    }
                },
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'preferred_country' => ['required', 'string', Rule::in(AgencyOptions::countries())],
            'job_skill' => ['required', 'string', Rule::in(AgencyOptions::jobSkills())],
            'experience' => ['required', 'string', Rule::in(AgencyOptions::workerExperiences())],
            'passport_status' => ['required', 'string', Rule::in(AgencyOptions::workerPassportStatuses())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid 11-digit Bangladesh mobile number starting with 01 (e.g., 017XXXXXXXX).',
            'phone.unique' => 'This Bangladesh mobile number is already linked to another account.',
        ];
    }
}
