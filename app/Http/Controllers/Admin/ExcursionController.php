<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExcursionRequest;
use App\Models\Excursion;
use App\Support\SocialImage;
use App\Support\ResponsiveCover;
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
            $data['cover_image'] = $this->storeCover($request);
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
            $data['cover_image'] = $this->storeCover($request);
        } elseif ($request->boolean('remove_image')) {
            $data['cover_image'] = null;
        }

        $oldCover = $excursion->cover_image;
        $excursion->update($data);
        if ($oldCover && $excursion->wasChanged('cover_image')) {
            $this->deleteImage($oldCover);
        }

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

        $this->deleteImage($excursion->cover_image);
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

    private function storeCover(ExcursionRequest $request): string
    {
        $cover = $request->file('image')->store('excursions', $this->disk());
        if (! $cover) {
            throw new \RuntimeException('Could not store the excursion cover.');
        }
        try {
            SocialImage::generate($cover);
            ResponsiveCover::generate($cover);
        } catch (\Throwable $error) {
            report($error);
        }

        return $cover;
    }

    private function deleteImage(?string $cover): void
    {
        if ($cover) {
            SocialImage::remove($cover);
            ResponsiveCover::remove($cover);
            Storage::disk($this->disk())->delete($cover);
        }
    }
}
