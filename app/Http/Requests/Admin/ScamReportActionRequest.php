<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScamReportActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'action' => ['required', 'string', Rule::in(['DEDUCT_SCORE', 'SUSPEND', 'BLACKLIST', 'DISMISS'])],
            'deduction_amount' => ['required_if:action,DEDUCT_SCORE', 'nullable', 'integer', 'min:5', 'max:50'],
            'admin_note' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }
}
