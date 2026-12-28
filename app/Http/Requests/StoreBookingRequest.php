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

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/[\s().\-]/', '', (string) $this->input('customer_phone'));

        if (str_starts_with($phone, '00')) {
            $phone = '+' . substr($phone, 2);
        }

        $this->merge([
            'customer_phone'  => $phone,
            'customer_name'   => trim(preg_replace('/\s+/', ' ', (string) $this->customer_name)),
            'pickup_location' => trim(preg_replace('/\s+/', ' ', (string) $this->pickup_location)),
        ]);
    }

    public function rules(): array
    {
        return [
            'customer_name'   => ['required', 'string', 'max:100'],
            'customer_email'  => ['required', 'email:rfc', 'max:150'],
            'customer_phone'  => ['required', 'regex:/^\+[1-9]\d{7,14}$/'],
            'service_date'    => ['required', 'date', 'after_or_equal:today'],
            'passengers'      => ['required', 'integer', 'between:1,15'],
            'pickup_location' => ['required', 'string', 'max:150'],
            'notes'           => ['nullable', 'string', 'max:1000'],
            'consent'         => ['accepted'],
            'website'         => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_phone.required' => __('Please enter a valid WhatsApp number.'),
            'customer_phone.regex'    => __('Please enter a valid WhatsApp number.'),
            '*.required' => __('This field is required.'),
            '*.string' => __('Please enter text.'),
            '*.max' => __('Please use at most :max characters.'),
            '*.email' => __('Please enter a valid email address.'),
            '*.prohibited' => __('Please leave this field empty.'),
            '*.date' => __('Please enter a valid date.'),
            '*.after_or_equal' => __('Please choose today or a later date.'),
            '*.integer' => __('Please enter a whole number.'),
            '*.between' => __('Please enter a number between :min and :max.'),
            'consent.accepted' => __('Please accept the terms and the privacy policy to continue.'),
        ];
    }
}
