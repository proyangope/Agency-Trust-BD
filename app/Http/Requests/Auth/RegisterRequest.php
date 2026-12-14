<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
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
            'email' => ['required', 'string', 'lowercase', 'email', 'max:180', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'role' => ['required', 'string', Rule::in($allowedRoles)],
            'agency_name' => ['required_if:role,AGENCY', 'nullable', 'string', 'max:180'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role.in' => 'Selected account type is invalid. Admin accounts cannot be registered publicly.',
            'agency_name.required_if' => 'Please provide your official registered agency name.',
        ];
    }
}
