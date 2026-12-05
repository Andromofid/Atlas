<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExcursionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // protected by the auth + admin middleware
    }

    public function rules(): array
    {
        return [
            'slug'           => [
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('excursions', 'slug')->ignore($this->route('excursion'))
            ],
            'title_en'       => ['required', 'string', 'max:150'],
            'title_fr'       => ['nullable', 'string', 'max:150'],
            'description_en' => ['required', 'string', 'max:5000'],
            'description_fr' => ['nullable', 'string', 'max:5000'],
            'duration_hours' => ['required', 'integer', 'between:1,24'],
            'pricing_model'  => ['required', Rule::in(['per_person', 'per_group'])],
            'price_mad'      => ['required', 'integer', 'min:0', 'max:100000'],
            'image'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image'   => ['nullable', 'boolean'],
            'is_active'      => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex'  => 'The slug can only contain lowercase letters, numbers and dashes.',
            'image.max'   => 'The image must be 2 MB or smaller.',
            'image.image' => 'The file must be an image (JPG, PNG or WebP).',
            'image.mimes' => 'The image must be a JPG, PNG or WebP file.',
        ];
    }
}
