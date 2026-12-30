<?php

namespace App\Http\Requests\Client;

use App\Support\AgencyOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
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
            'phone' => ['required', 'string', 'max:25', Rule::unique('users', 'phone')->ignore($this->user()?->user_id, 'user_id')],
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
}
