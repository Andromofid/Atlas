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
}
