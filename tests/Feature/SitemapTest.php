<?php

namespace Tests\Feature;

use App\Models\Excursion;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    private function trip(string $slug): Excursion
    {
        return Excursion::create([
            'slug' => $slug, 'title' => ['en' => 'Valley', 'fr' => 'Vallée'],
            'description' => ['en' => 'Visit the valley.', 'fr' => 'Visitez la vallée.'],
            'is_active' => true, 'duration_hours' => 4, 'price_mad' => 500, 'pricing_model' => 'per_group',
        ]);
    }

    private function entries(): array
    {
        $response = $this->get('http://alternate.example/sitemap.xml?date=2099-05-15&passengers=3&utm_source=test')
            ->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $xml = $response->getContent();
        $this->assertStringStartsWith('<?xml version="1.0" encoding="UTF-8"?>', $xml);
        $doc = new DOMDocument();
        $this->assertTrue($doc->loadXML($xml, LIBXML_NONET));
        $this->assertSame('urlset', $doc->documentElement->localName);
        $this->assertSame('http://www.sitemaps.org/schemas/sitemap/0.9', $doc->documentElement->namespaceURI);
        $entries = [];
        foreach ($doc->documentElement->childNodes as $node) {
            if ($node instanceof \DOMElement) {
                $this->assertSame('url', $node->localName);
                $url = $node->getElementsByTagName('loc')->item(0)->textContent;
                $this->assertArrayNotHasKey($url, $entries);
                $entries[$url] = $node->getElementsByTagName('lastmod')->item(0)?->textContent;
            }
        }

        return $entries;
    }

    public function test_entries_are_clean_indexable_canonicals_with_reliable_dates(): void
    {
        $origin = 'https://travel.example';
        config(['app.url' => $origin.'/']);
        $static = array_fill_keys(["$origin/en", "$origin/fr", "$origin/en/contact", "$origin/fr/contact"], null);
        $this->assertSame($static, $this->entries());
        $this->travelTo(now()->setDate(2025, 12, 15));
        $this->trip('valley');
        $this->travelBack();
        $entries = $this->entries();
        $this->assertSame($static + [
            "$origin/en/excursions/valley" => '2025-12-15',
            "$origin/fr/excursions/valley" => '2025-12-15',
        ], $entries);
        foreach (array_keys($entries) as $url) {
            $doc = new DOMDocument();
            $doc->loadHTML($this->get($url)->assertOk()->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new DOMXPath($doc);
            $this->assertSame($url, $xpath->evaluate('string(//link[@rel="canonical"]/@href)'));
            $this->assertStringStartsWith('index, follow', $xpath->evaluate('string(//meta[@name="robots"]/@content)'));
        }
        $this->get('/en/sitemap.xml')->assertNotFound();
        $this->get('/fr/sitemap.xml')->assertNotFound();
    }

    public function test_changes_to_public_content_appear_on_the_next_request(): void
    {
        $this->trip('a');
        $this->trip('b');
        $trip = $this->trip('c');
        $base = rtrim(config('app.url'), '/');
        $en = "$base/en/excursions/c";
        $fr = "$base/fr/excursions/c";
        $this->assertCount(10, $this->entries());
        $trip->update(['description' => ['en' => 'Day trip.', 'fr' => '<p>&nbsp;</p>']]);
        $entries = $this->entries();
        $this->assertCount(9, $entries);
        $this->assertArrayHasKey($en, $entries);
        $this->assertArrayNotHasKey($fr, $entries);
        $trip->update(['description' => ['en' => 'Day trip.', 'fr' => 'Excursion.']]);
        $this->assertArrayHasKey($fr, $this->entries());
        $trip->update(['slug' => 'renamed']);
        $entries = $this->entries();
        foreach ([$en, $fr] as $old) {
            $this->assertArrayNotHasKey($old, $entries);
        }
        foreach (['en', 'fr'] as $locale) {
            $this->assertArrayHasKey("$base/$locale/excursions/renamed", $entries);
        }
        $trip->update(['is_active' => false]);
        $hidden = $this->entries();
        $this->assertCount(8, $hidden);
        $trip->update(['is_active' => true]);
        $this->assertSame($entries, $this->entries());
        $trip->delete();
        $this->assertSame($hidden, $this->entries());
    }
}
