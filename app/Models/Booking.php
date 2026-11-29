<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    protected $fillable = [
        'excursion_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'locale',
        'service_date',
        'passengers',
        'pickup_location',
        'notes',
        'total_mad',
        'status',
        'admin_notes',
    ];

    protected $casts = ['service_date' => 'date'];

    protected static function booted(): void
    {
        static::creating(function (Booking $b) {
            $b->reference ??= 'ATL-' . strtoupper(Str::random(5));

            // price snapshot, never trust a price sent by the browser
            $b->total_mad = $b->excursion->priceFor($b->passengers);
        });
    }
    public function excursion()
    {
        return $this->belongsTo(Excursion::class);
    }
}
