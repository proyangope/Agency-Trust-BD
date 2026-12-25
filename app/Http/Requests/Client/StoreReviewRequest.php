<?php

namespace App\Http\Requests\Client;

use App\Models\Review;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isClient() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'country' => ['required', 'string', Rule::in(Review::COUNTRIES)],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review_text' => ['required', 'string', 'min:15', 'max:2000'],
            'proof_doc' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'country.required' => 'Please select the destination country for this review.',
            'country.in' => 'Selected destination country is invalid.',
            'proof_doc.required' => 'Proof of Service (payment receipt, visa copy, or official letter) is mandatory for evidence-verified reviews.',
        ];
    }
}
