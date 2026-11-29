<?php

namespace Database\Seeders;

use App\Models\Excursion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ExcursionSeeder extends Seeder
{
    public function run(): void
    {
        $excursions = [
            [
                'slug' => 'ourika-valley',
                'image' => 'ourika.png',
                'duration_hours' => 8,
                'pricing_model' => 'per_person',
                'price_mad' => 400,   // PLACEHOLDER: set your real price
                'title' => [
                    'en' => 'Ourika Valley',
                    'fr' => 'Vallée de l\'Ourika',
                ],
                'description' => [
                    'en' => "A full day in the green Ourika Valley, one hour from Marrakech.\n\nDrive through Berber villages and along the river, stop at viewpoints, and walk to the waterfalls of Setti Fatma at your own pace.\n\nYour private driver picks you up at your hotel or riad in the morning and brings you back in the afternoon.",
                    'fr' => "Une journée complète dans la verte vallée de l'Ourika, à une heure de Marrakech.\n\nTraversez des villages berbères le long de la rivière, arrêtez-vous aux points de vue et marchez jusqu'aux cascades de Setti Fatma à votre rythme.\n\nVotre chauffeur privé vous prend en charge à votre hôtel ou riad le matin et vous ramène dans l'après-midi.",
                ],
            ],
            [
                'slug' => 'imlil-atlas-mountains',
                'image' => 'imlil.png',
                'duration_hours' => 9,
                'pricing_model' => 'per_person',
                'price_mad' => 450,   // PLACEHOLDER
                'title' => [
                    'en' => 'Imlil & the Atlas Mountains',
                    'fr' => 'Imlil et le Haut Atlas',
                ],
                'description' => [
                    'en' => "A day in the High Atlas, at the foot of Mount Toubkal.\n\nTravel through the Asni valley to the mountain village of Imlil, where you can walk through walnut orchards and Berber hamlets with views of snow-capped peaks.\n\nPickup and return at your hotel or riad in Marrakech.",
                    'fr' => "Une journée dans le Haut Atlas, au pied du mont Toubkal.\n\nTraversez la vallée d'Asni jusqu'au village de montagne d'Imlil, où vous pourrez marcher entre noyers et hameaux berbères avec vue sur les sommets enneigés.\n\nPrise en charge et retour à votre hôtel ou riad à Marrakech.",
                ],
            ],
            [
                'slug' => 'agafay-desert',
                'image' => 'agafay.png',
                'duration_hours' => 5,
                'pricing_model' => 'per_person',
                'price_mad' => 350,   // PLACEHOLDER
                'title' => [
                    'en' => 'Agafay Desert',
                    'fr' => 'Désert d\'Agafay',
                ],
                'description' => [
                    'en' => "A half day in the stone desert of Agafay, only 40 minutes from Marrakech.\n\nEnjoy wide rocky landscapes and views of the Atlas Mountains, and stay for the sunset.\n\nPickup and return at your hotel or riad.",
                    'fr' => "Une demi-journée dans le désert de pierres d'Agafay, à seulement 40 minutes de Marrakech.\n\nProfitez de vastes paysages rocailleux et de la vue sur l'Atlas, et restez pour le coucher du soleil.\n\nPrise en charge et retour à votre hôtel ou riad.",
                ],
            ],
        ];

        foreach ($excursions as $item) {
            $data = [
                'title' => $item['title'],
                'description' => $item['description'],
                'duration_hours' => $item['duration_hours'],
                'pricing_model' => $item['pricing_model'],
                'price_mad' => $item['price_mad'],
                'is_active' => true,
            ];

            // Copy the photo into storage/app/public/excursions if the source file exists
            $source = database_path('seeders/images/' . $item['image']);
            if (File::exists($source)) {
                Storage::disk('public')->put('excursions/' . $item['image'], File::get($source));
                $data['cover_image'] = 'excursions/' . $item['image'];
            }

            Excursion::updateOrCreate(['slug' => $item['slug']], $data);
        }
    }
}
