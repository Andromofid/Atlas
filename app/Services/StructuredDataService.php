<?php

namespace App\Services;

use App\Models\Excursion;

class StructuredDataService
{
    public function graph(string $route, string $origin, string $url, string $title, string $description,
        ?Excursion $trip, ?string $image, iterable $excursions): array
    {
        $locale = app()->getLocale();
        $root = $origin.'/';
        $organization = ['@id' => $root.'#organization'];
        $website = ['@id' => $root.'#website'];
        $brand = config('atlas.name');
        $nodes = [
            $organization + ['@type' => 'Organization', 'name' => $brand, 'url' => $root, 'logo' => $root.'images/logo.svg'],
            $website + ['@type' => 'WebSite', 'name' => $brand, 'url' => $root, 'inLanguage' => ['en', 'fr'], 'publisher' => $organization],
        ];
        $page = [
            '@type' => $route === 'contact' ? 'ContactPage' : 'WebPage',
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $title.' | '.$brand,
            'description' => $description,
            'inLanguage' => $locale,
            'isPartOf' => $website,
        ];

        if ($route === 'home') {
            $list = $this->excursionList($excursions, $locale, $origin, $url);
            if ($list !== null) {
                $page['mainEntity'] = ['@id' => $list['@id']];
                $nodes[] = $list;
            }
        } else {
            $breadcrumb = ['@id' => $url.'#breadcrumb'];
            $page['breadcrumb'] = $breadcrumb;
            $nodes[] = $breadcrumb + [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => $origin.route('home', ['locale' => $locale], absolute: false)],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $trip?->title() ?? __('Contact'), 'item' => $url],
                ],
            ];
            if ($trip) {
                $entity = $this->touristTrip($trip, $root, $url, $organization, $image);
                $page['mainEntity'] = ['@id' => $entity['@id']];
                $nodes[] = $entity;
            } else {
                $page['about'] = $organization;
            }
        }

        $nodes[] = $page;

        return ['@context' => 'https://schema.org', '@graph' => $nodes];
    }

    private function excursionList(iterable $excursions, string $locale, string $origin, string $url): ?array
    {
        $items = [];
        foreach ($excursions as $trip) {
            if ($trip->is_active && $trip->hasTranslation($locale)) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => count($items) + 1,
                    'name' => $trip->title(),
                    'url' => $origin.route('excursions.show', ['locale' => $locale, 'excursion' => $trip->slug], absolute: false),
                ];
            }
        }

        return $items ? [
            '@type' => 'ItemList', '@id' => $url.'#excursions', 'name' => __('Our Excursions from Marrakech'),
            'numberOfItems' => count($items), 'itemListElement' => $items,
        ] : null;
    }

    private function touristTrip(Excursion $trip, string $root, string $url, array $organization, ?string $image): array
    {
        $entity = [
            '@type' => 'TouristTrip', '@id' => $root.'#trip-'.$trip->getKey(),
            'name' => $trip->title(), 'description' => $trip->plainDescription(), 'url' => $url,
            'provider' => $organization,
        ];
        if ($image) {
            $entity['image'] = $image;
        }

        $price = (int) $trip->price_mad;
        $verified = config('atlas.verified_prices.'.$trip->getKey());
        $labels = ['per_person' => 'Price per person', 'per_group' => 'Price per group'];
        if ($price > 0 && isset($labels[$trip->pricing_model])
            && ($verified['price_mad'] ?? null) === $price
            && ($verified['pricing_model'] ?? null) === $trip->pricing_model) {
            $entity['offers'] = [
                '@type' => 'Offer', 'price' => $price, 'priceCurrency' => 'MAD', 'url' => $url,
                'description' => __($labels[$trip->pricing_model]),
            ];
        }

        return $entity;
    }
}
