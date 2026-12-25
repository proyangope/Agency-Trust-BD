<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserRole;
use App\Rules\NotDisposableEmail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $updates = [];

        if ($this->has('email') && is_string($this->input('email'))) {
            $updates['email'] = strtolower(trim($this->input('email')));
        }

        if ($this->has('phone') && is_string($this->input('phone'))) {
            $normalized = preg_replace('/[\s\-()]+/', '', trim($this->input('phone'))) ?? '';

            if (str_starts_with($normalized, '+8801')) {
                $normalized = '01' . substr($normalized, 5);
            } elseif (str_starts_with($normalized, '8801')) {
                $normalized = '01' . substr($normalized, 4);
            }

            $updates['phone'] = $normalized;
        }

        if ($updates !== []) {
            $this->merge($updates);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $allowedRoles = array_map(
            static fn (UserRole $role): string => $role->value,
            UserRole::registerable()
        );

        return [
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'lowercase', 'email:rfc,dns', 'max:255', 'unique:users,email', new NotDisposableEmail()],
            'phone' => ['required', 'string', 'regex:/^01[3-9]\d{8}$/', 'unique:users,phone'],
            'role' => ['required', 'string', Rule::in($allowedRoles)],
            'agency_name' => ['required_if:role,AGENCY', 'nullable', 'string', 'max:180'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.email' => 'Please enter a valid, deliverable email address.',
            'phone.regex' => 'Please enter a valid 11-digit Bangladesh mobile number starting with 01 (e.g., 017XXXXXXXX).',
            'phone.unique' => 'This Bangladesh mobile number is already linked to another account.',
            'role.in' => 'Selected account type is invalid. Admin accounts cannot be registered publicly.',
            'agency_name.required_if' => 'Please provide your official registered agency name.',
            'password.confirmed' => 'The password confirmation does not match.',
        ];
    }
}
