<?php

return [
    'name'          => 'Nuvora Travel',
    'whatsapp'      => env('ATLAS_WHATSAPP', '212600000000'),   // digits only, with country code
    'phone_display' => env('ATLAS_PHONE', '+212 6 00 00 00 00'),
    'email'         => env('ATLAS_EMAIL', 'hello@example.com'),
    'contact_email' => env('ATLAS_CONTACT_EMAIL'),
    'contact_emails' => array_values(array_filter(array_map(
        'trim',
        explode(',', env('ATLAS_CONTACT_EMAILS', env('ATLAS_CONTACT_EMAIL', '')))
    ))),
    'image_disk' => env('ATLAS_IMAGE_DISK', 'public'),
    // Key by excursion ID after confirming both the integer price_mad and pricing_model.
    'verified_prices' => [],
];
