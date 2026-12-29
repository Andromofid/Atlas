@props(['excursion', 'sizes', 'loading' => 'eager'])
@php($srcset = \App\Support\ResponsiveCover::srcset($excursion->cover_image))
<picture>
    @if ($srcset)
        <source type="image/webp" srcset="{{ $srcset }}" sizes="{{ $sizes }}">
    @endif
    <img src="{{ $excursion->cover_url }}" alt="{{ $excursion->title() }}" loading="{{ $loading }}" {{ $attributes }}>
</picture>
