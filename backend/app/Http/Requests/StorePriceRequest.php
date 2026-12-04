<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePriceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pass_id' => ['required', 'integer', 'exists:passes,id'],
            'class' => ['required', 'integer', Rule::in([1, 2])],
            'age_group' => ['required', 'string', Rule::in(['adult', 'senior', 'youth', 'twin'])],
            'price' => ['required', 'numeric', 'min:0'],
        ];
    }
}
