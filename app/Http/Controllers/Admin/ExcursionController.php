<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExcursionRequest;
use App\Models\Excursion;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExcursionController extends Controller
{
    public function index()
    {
        $excursions = Excursion::withCount('bookings')->orderByDesc('is_active')->orderBy('id')->get();

        return view('admin.excursions.index', compact('excursions'));
    }

    public function create()
    {
        $excursion = new Excursion(['duration_hours' => 8, 'pricing_model' => 'per_person', 'is_active' => true]);

        return view('admin.excursions.create', compact('excursion'));
    }

    public function store(ExcursionRequest $request)
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $data['cover_image'] = $request->file('image')->store('excursions', $this->disk());
        }

        $excursion = Excursion::create($data);

        return redirect()->route('admin.excursions.edit', $excursion)->with('status', 'Excursion created.');
    }

    public function edit(Excursion $excursion)
    {
        $excursion->loadCount('bookings');

        return view('admin.excursions.edit', compact('excursion'));
    }

    public function update(ExcursionRequest $request, Excursion $excursion)
    {
        $data = $this->payload($request, $excursion);

        if ($request->hasFile('image')) {
            $this->deleteImage($excursion);
            $data['cover_image'] = $request->file('image')->store('excursions', $this->disk());
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($excursion);
            $data['cover_image'] = null;
        }

        $excursion->update($data);

        return redirect()->route('admin.excursions.edit', $excursion)->with('status', 'Excursion saved.');
    }

    public function toggle(Excursion $excursion)
    {
        $excursion->update(['is_active' => ! $excursion->is_active]);

        return back()->with('status', $excursion->title('en') . ($excursion->is_active ? ' is now visible on the site.' : ' is now hidden.'));
    }

    public function destroy(Excursion $excursion)
    {
        if ($excursion->bookings()->exists()) {
            return back()->with('error', 'This excursion has bookings, so it cannot be deleted. Hide it instead.');
        }

        $this->deleteImage($excursion);
        $excursion->delete();

        return redirect()->route('admin.excursions.index')->with('status', 'Excursion deleted.');
    }

    // ---------------------------------------------------------------

    private function payload(ExcursionRequest $request, ?Excursion $excursion = null): array
    {
        $d = $request->validated();

        $slug = filled($d['slug'] ?? null)
            ? $d['slug']
            : ($excursion?->slug ?? $this->uniqueSlug(Str::slug($d['title_en'])));

        return [
            'slug'           => $slug,
            'title'          => array_filter(['en' => $d['title_en'], 'fr' => $d['title_fr'] ?? null]),
            'description'    => array_filter(['en' => $d['description_en'], 'fr' => $d['description_fr'] ?? null]),
            'duration_hours' => $d['duration_hours'],
            'pricing_model'  => $d['pricing_model'],
            'price_mad'      => $d['price_mad'],
            'is_active'      => $request->boolean('is_active'),
        ];
    }

    private function uniqueSlug(string $base): string
    {
        $base = $base !== '' ? $base : 'excursion';
        $slug = $base;
        $i = 2;

        while (Excursion::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function disk(): string
    {
        return config('atlas.image_disk');
    }

    private function deleteImage(Excursion $excursion): void
    {
        if ($excursion->cover_image) {
            Storage::disk($this->disk())->delete($excursion->cover_image);
        }
    }
}
