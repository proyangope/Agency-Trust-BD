<?php

namespace App\Http\Requests\Client;

use App\Models\User;
use App\Support\AgencyOptions;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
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
     * Text & numeric inputs only (Strict Out-of-Scope rule: no document uploads on client profiles).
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

            // 1. Destination Preferences
            'target_country' => ['required', 'string', Rule::in(AgencyOptions::countries())],
            'expected_intake' => ['required', 'string', 'max:60'],
            'budget' => ['required', 'integer', 'min:100000', 'max:100000000'],
            'intended_major' => ['required', 'string', 'max:120'],
            'funding_interest' => ['required', 'string', Rule::in(AgencyOptions::studentFundingOptions())],

            // 2. Academic Background
            'latest_degree' => ['required', 'string', Rule::in(AgencyOptions::studentDegrees())],
            'institution_name' => ['required', 'string', 'max:180'],
            'ssc_gpa' => ['required', 'numeric', 'min:1.00', 'max:5.00'],
            'hsc_gpa' => ['required', 'numeric', 'min:1.00', 'max:5.00'],
            'cgpa' => ['nullable', 'numeric', 'min:1.00', 'max:4.00'],
            'graduation_year' => ['nullable', 'integer', 'min:2000', 'max:2035'],

            // 3. English Proficiency
            'english_test_type' => ['required', 'string', Rule::in(AgencyOptions::englishTests())],
            'ielts_score' => ['nullable', 'numeric', 'min:0', 'max:120'],
            'moi_status' => ['required', 'string', Rule::in(AgencyOptions::moiStatuses())],

            // 4. General Details
            'study_gap' => ['required', 'string', Rule::in(AgencyOptions::studyGaps())],
            'current_occupation' => ['required', 'string', Rule::in(AgencyOptions::occupations())],
            'passport_status' => ['required', 'string', Rule::in(AgencyOptions::studentPassportStatuses())],
            'current_city' => ['required', 'string', 'max:150'],
            'additional_notes' => ['nullable', 'string', 'max:1500'],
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
