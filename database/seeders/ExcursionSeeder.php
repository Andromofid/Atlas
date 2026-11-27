<?php

namespace Database\Seeders;

use App\Models\Excursion;
use Illuminate\Database\Seeder;

class ExcursionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['ourika-valley', 'Ourika Valley', 'Vallée de l\'Ourika', 8],
            ['imlil-atlas',   'Imlil & Atlas Mountains', 'Imlil et Haut Atlas', 9],
            ['agafay-desert', 'Agafay Desert', 'Désert d\'Agafay', 5],
        ];

        foreach ($items as [$slug, $en, $fr, $hours]) {
            Excursion::updateOrCreate(['slug' => $slug], [
                'title' => ['en' => $en, 'fr' => $fr],
                'description' => ['en' => 'TODO', 'fr' => 'TODO'],
                'duration_hours' => $hours,
                'pricing_model' => 'per_person',
                'price_mad' => 0, // set your real prices
            ]);
        }
    }
}
