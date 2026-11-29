<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Excursion extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'description',
        'duration_hours',
        'pricing_model',
        'price_mad',
        'cover_image',
        'is_active',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'is_active' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function title(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        return $this->title[$locale] ?? $this->title['en'] ?? '';
    }

    public function priceFor(int $passengers): int
    {
        return $this->pricing_model === 'per_person'
            ? $this->price_mad * $passengers
            : $this->price_mad;
    }
    public function description(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        return $this->description[$locale] ?? $this->description['en'] ?? '';
    }
}
