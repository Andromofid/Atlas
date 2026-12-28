<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email:rfc', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['prohibited'],   // honeypot
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => __('This field is required.'),
            '*.string' => __('Please enter text.'),
            '*.max' => __('Please use at most :max characters.'),
            '*.email' => __('Please enter a valid email address.'),
            '*.prohibited' => __('Please leave this field empty.'),
            '*.min' => __('Please use at least :min characters.'),
            '*.regex' => __('Please enter a valid phone number.'),
        ];
    }
}
