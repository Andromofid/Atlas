<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
            'customer_name'   => ['required', 'string', 'max:100'],
            'customer_email'  => ['required', 'email:rfc', 'max:150'],
            'customer_phone'  => ['required', 'string', 'min:6', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'service_date'    => ['required', 'date', 'after_or_equal:today'],
            'passengers'      => ['required', 'integer', 'between:1,15'],
            'pickup_location' => ['required', 'string', 'max:150'],
            'notes'           => ['nullable', 'string', 'max:1000'],
            'website'         => ['prohibited'],   // honeypot: real users never fill it
        ];
    }
}
