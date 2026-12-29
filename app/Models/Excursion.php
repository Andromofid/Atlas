<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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


    public function hasTranslation(string $locale): bool
    {
        return $this->seoPlainText($this->title[$locale] ?? '') !== ''
            && $this->seoPlainText($this->description[$locale] ?? '') !== '';
    }

    public function seoTitle(): string
    {
        $destination = str_ireplace('Nuvora Travel', '', $this->seoPlainText($this->title()));
        $destination = preg_replace('/^[\s|–—-]+|[\s|–—-]+$/u', '', $destination);

        if ($destination === '') {
            return __('Private Trip from Marrakech');
        }

        if (preg_match('/\bMarrakech\b/iu', $destination)) {
            return $destination;
        }

        return __(':destination – Private Trip from Marrakech', ['destination' => $destination]);
    }

    public function seoDescription(): string
    {
        $description = $this->seoPlainText($this->description[app()->getLocale()] ?? '');

        if ($description !== '') {
            if (mb_strlen($description) <= 160) {
                return $description;
            }

            if (preg_match('/^.{120,160}(?<=[.!?…]|[.!?…]["»”’)\]])(?= [\p{Lu}\p{N}"«“]|$)/u', $description, $sentence)) {
                return $sentence[0];
            }

            if (preg_match('/^.{1,160}(?= |$)/u', $description, $excerpt)) {
                return $excerpt[0] . (mb_strlen($excerpt[0]) < 160 ? '…' : '');
            }
        }

        $destination = $this->seoPlainText($this->title()) ?: 'Marrakech';
        $description = __('Explore :destination on a private trip with a driver.', ['destination' => $destination]);

        return $this->duration_hours > 0
            ? $description . ' ' . trans_choice('Duration: :count hour.|Duration: :count hours.', (int) $this->duration_hours)
            : $description;
    }

    public function plainDescription(): string
    {
        return $this->seoPlainText($this->description());
    }

    private function seoPlainText(string $value): string
    {
        $value = preg_replace('~<(script|style)\b[^>]*>.*?</\1\s*>~isu', '', $value);
        $value = preg_replace('~</?(?:br|div|h[1-6]|li|p|ul|ol|section|tr|td|th)\b[^>]*>~iu', ' ', $value);

        return Str::squish(html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn() => $this->cover_image
            ? Storage::disk(config('atlas.image_disk'))->url($this->cover_image)
            : null);
    }
}
