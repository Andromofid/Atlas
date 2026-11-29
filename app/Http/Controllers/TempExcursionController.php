<?php

namespace App\Http\Controllers;

use App\Models\Excursion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TempExcursionController extends Controller
{
    public function create()
    {
        return view('temp.excursion-create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'slug'           => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9-]+$/', 'unique:excursions,slug'],
            'title_en'       => ['required', 'string', 'max:150'],
            'title_fr'       => ['nullable', 'string', 'max:150'],
            'description_en' => ['required', 'string', 'max:5000'],
            'description_fr' => ['nullable', 'string', 'max:5000'],
            'duration_hours' => ['required', 'integer', 'between:1,24'],
            'pricing_model'  => ['required', 'in:per_person,per_group'],
            'price_mad'      => ['required', 'integer', 'min:0', 'max:100000'],
            'image'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active'      => ['nullable', 'boolean'],
        ]);

        $slug = $data['slug'] ?: Str::slug($data['title_en']);
        abort_if(Excursion::where('slug', $slug)->exists(), 422, 'Slug already exists.');

        $excursion = Excursion::create([
            'slug'           => $slug,
            'title'          => array_filter(['en' => $data['title_en'], 'fr' => $data['title_fr'] ?? null]),
            'description'    => array_filter(['en' => $data['description_en'], 'fr' => $data['description_fr'] ?? null]),
            'duration_hours' => $data['duration_hours'],
            'pricing_model'  => $data['pricing_model'],
            'price_mad'      => $data['price_mad'],
            'cover_image'    => $request->file('image')?->store('excursions', 'public'),
            'is_active'      => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('temp.excursions.create')
            ->with('created', route('excursions.show', $excursion));
    }
}
