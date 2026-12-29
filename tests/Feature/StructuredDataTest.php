<?php

namespace Tests\Feature;

use App\Models\Excursion;
use App\Support\SocialImage;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StructuredDataTest extends TestCase
{
    use RefreshDatabase;

    private function trip(string $slug, array $changes = []): Excursion
    {
        return Excursion::create($changes + [
            'slug' => $slug, 'is_active' => true, 'duration_hours' => 6,
            'pricing_model' => 'per_person', 'price_mad' => 400,
            'title' => ['en' => 'A "ridge" & </script>', 'fr' => "Vallée de l'Ourika"],
            'description' => ['en' => '<p>A ridge</p><p>&amp; river.</p>', 'fr' => 'Une excursion privée.'],
        ]);
    }

    private function graph(string $path): array
    {
        config(['app.url' => 'https://nuvora.test/']);
        $html = $this->get($path.'?date=2099-02-01&passengers=7&utm_source=private-marker')->assertOk()->getContent();
        $doc = new DOMDocument();
        $doc->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($doc);
        $scripts = $xpath->query('//script[@type="application/ld+json"]');
        $this->assertCount(1, $scripts);
        $this->assertSame('head', $scripts[0]->parentNode->nodeName);
        $raw = $scripts[0]->textContent;
        foreach (['</script', 'private-marker', '2099-02-01', 'hello@example.com', '212600000000', '+212 6 00 00 00 00'] as $excluded) {
            $this->assertStringNotContainsString($excluded, $raw);
        }
        $data = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('https://schema.org', $data['@context']);
        $nodes = array_column($data['@graph'], null, '@type');
        $this->assertCount(count($nodes), array_unique(array_column($data['@graph'], '@id')));
        $this->assertCount(count($data['@graph']), $nodes);
        $page = $nodes['WebPage'] ?? $nodes['ContactPage'];
        $this->assertSame('https://nuvora.test'.$path, $page['url']);
        $this->assertSame($xpath->evaluate('string(//link[@rel="canonical"]/@href)'), $page['url']);
        $this->assertSame($xpath->evaluate('string(//title)'), $page['name']);
        $this->assertSame($xpath->evaluate('string(//meta[@name="description"]/@content)'), $page['description']);
        $this->assertSame($page['url'].'#webpage', $page['@id']);
        $this->assertSame(substr($path, 1, 2), $page['inLanguage']);
        $this->assertSame('https://nuvora.test/#website', $page['isPartOf']['@id']);
        $this->assertSame($nodes['WebSite']['@id'], $page['isPartOf']['@id']);
        $this->assertSame(['en', 'fr'], $nodes['WebSite']['inLanguage']);
        $this->assertSame('https://nuvora.test/#organization', $nodes['Organization']['@id']);
        $this->assertSame($nodes['Organization']['@id'], $nodes['WebSite']['publisher']['@id']);

        return $nodes;
    }

    public function test_home_lists_follow_visible_order_and_localized_indexability(): void
    {
        $this->assertArrayNotHasKey('ItemList', $this->graph('/en'));
        $first = $this->trip('first');
        $second = $this->trip('second', ['description' => ['en' => 'English only']]);
        $third = $this->trip('third');
        $this->trip('hidden', ['is_active' => false]);
        foreach (['en' => [$first, $second, $third], 'fr' => [$first, $third]] as $lang => $trips) {
            $nodes = $this->graph('/'.$lang);
            $list = $nodes['ItemList'];
            $this->assertSame($list['@id'], $nodes['WebPage']['mainEntity']['@id']);
            $this->assertSame(count($trips), $list['numberOfItems']);
            $this->assertCount(count($trips), $list['itemListElement']);
            foreach ($trips as $i => $trip) {
                $this->assertSame([
                    '@type' => 'ListItem', 'position' => $i + 1, 'name' => $trip->title($lang),
                    'url' => "https://nuvora.test/$lang/excursions/$trip->slug",
                ], $list['itemListElement'][$i]);
            }
        }
    }

    public function test_localized_detail_and_contact_entities(): void
    {
        $disk = Storage::fake('public');
        config(['atlas.image_disk' => 'public']);
        $cover = UploadedFile::fake()->image('ridge.png')->store('covers', 'public');
        SocialImage::generate($cover);
        $trip = $this->trip('ridge', ['cover_image' => $cover]);
        foreach (['en' => 'Home', 'fr' => 'Accueil'] as $lang => $home) {
            foreach (['contact', 'excursions/ridge'] as $path) {
                $nodes = $this->graph("/$lang/$path");
                $page = $nodes['ContactPage'] ?? $nodes['WebPage'];
                $crumb = $nodes['BreadcrumbList'];
                $this->assertSame($crumb['@id'], $page['breadcrumb']['@id']);
                $this->assertSame([1, 2], array_column($crumb['itemListElement'], 'position'));
                $this->assertSame(["https://nuvora.test/$lang", $page['url']], array_column($crumb['itemListElement'], 'item'));
                $label = $path === 'contact' ? 'Contact' : $trip->title($lang);
                $this->assertSame([$home, $label], array_column($crumb['itemListElement'], 'name'));
                if ($path === 'contact') {
                    $this->assertSame($nodes['Organization']['@id'], $nodes['ContactPage']['about']['@id']);
                    continue;
                }
                $entity = $nodes['TouristTrip'];
                $this->assertSame('https://nuvora.test/#trip-'.$trip->id, $entity['@id']);
                $this->assertSame($entity['@id'], $page['mainEntity']['@id']);
                $this->assertSame($nodes['Organization']['@id'], $entity['provider']['@id']);
                $this->assertSame($label, $entity['name']);
                $this->assertSame($lang === 'en' ? 'A ridge & river.' : 'Une excursion privée.', $entity['description']);
                $this->assertSame(SocialImage::url($cover), $entity['image']);
                $this->assertArrayNotHasKey('offers', $entity);
            }
        }
        $disk->delete($cover);
        $this->assertArrayNotHasKey('image', $this->graph('/en/excursions/ridge')['TouristTrip']);
    }

    public function test_only_confirmed_public_unit_prices_have_offers(): void
    {
        $trip = $this->trip('ridge');
        foreach (['per_person' => ['Price per person', 'Prix par personne'], 'per_group' => ['Price per group', 'Prix par groupe']] as $unit => $labels) {
            $trip->update(['pricing_model' => $unit]);
            $this->assertArrayNotHasKey('offers', $this->graph('/en/excursions/ridge')['TouristTrip']);
            config(["atlas.verified_prices.$trip->id" => ['pricing_model' => $unit, 'price_mad' => 400]]);
            foreach (['en', 'fr'] as $i => $lang) {
                $entity = $this->graph("/$lang/excursions/ridge")['TouristTrip'];
                $this->assertArrayNotHasKey('image', $entity);
                $this->assertSame(['@type' => 'Offer', 'price' => 400, 'priceCurrency' => 'MAD', 'url' => $entity['url'], 'description' => $labels[$i]], $entity['offers']);
            }
        }
        foreach ([500, 0] as $price) {
            $trip->update(['price_mad' => $price]);
            $this->assertArrayNotHasKey('offers', $this->graph('/en/excursions/ridge')['TouristTrip']);
        }
    }

    public function test_excluded_responses_have_no_graph(): void
    {
        $trip = $this->trip('ridge', ['description' => ['en' => 'English only']]);
        $this->get('/fr/excursions/ridge')->assertOk()->assertDontSee('application/ld+json');
        $booking = $trip->bookings()->create([
            'customer_name' => 'Guest', 'customer_email' => 'guest@example.test',
            'customer_phone' => '123456789', 'service_date' => now()->addDay(),
            'passengers' => 2, 'pickup_location' => 'Hotel', 'locale' => 'en',
        ]);
        $trip->update(['is_active' => false]);
        foreach (["/en/booking/$booking->reference" => 200, '/admin/login' => 200, '/' => 302,
            '/en/excursions/ridge' => 404, '/missing' => 404, '/sitemap.xml' => 200] as $url => $status) {
            $this->get($url)->assertStatus($status)->assertDontSee('application/ld+json');
        }
        $this->post('/fr/contact', [])->assertRedirect()->assertDontSee('application/ld+json');
    }
}
