<?php

namespace Tests\Feature;

use App\Models\Excursion;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CanonicalUrlTest extends TestCase
{
    use RefreshDatabase;

    private function excursion(): Excursion
    {
        return Excursion::create([
            'slug' => 'test-valley',
            'title' => ['en' => 'Test Valley', 'fr' => 'Vallée test'],
            'description' => ['en' => 'A private trip.', 'fr' => 'Une excursion privée.'],
            'duration_hours' => 5,
            'pricing_model' => 'per_group',
            'price_mad' => 500,
            'is_active' => true,
        ]);
    }

    private function canonicalLinks(string $html): array
    {
        $document = new DOMDocument();
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $links = (new DOMXPath($document))->query('//link[@rel="canonical"]');
        $urls = [];
        foreach ($links as $link) {
            $this->assertSame('head', $link->parentNode->nodeName);
            $urls[] = $link->getAttribute('href');
        }

        return $urls;
    }

    private function assertAlternates(string $html, array $expected): void
    {
        $document = new DOMDocument();
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $links = (new DOMXPath($document))->query('//link[@hreflang]');
        $this->assertCount(count($expected), $links);
        foreach ($links as $link) {
            $language = $link->getAttribute('hreflang');
            $this->assertSame('head', $link->parentNode->nodeName);
            $this->assertSame('alternate', $link->getAttribute('rel'));
            $this->assertArrayHasKey($language, $expected);
            $this->assertSame($expected[$language], $link->getAttribute('href'));
            unset($expected[$language]);
        }
    }

    public function test_incomplete_translations_keep_the_canonical_only(): void
    {
        $excursion = $this->excursion();
        foreach (['title', 'description'] as $field) {
            $original = $excursion->$field;
            foreach ([['en' => $original['en']], ['en' => $original['en'], 'fr' => '<p>&nbsp;</p>'], ['fr' => $original['fr']]] as $incomplete) {
                $excursion->update([$field => $incomplete]);
                foreach (['en', 'fr'] as $locale) {
                    $path = "/$locale/excursions/$excursion->slug";
                    $html = $this->get($path)->assertOk()->getContent();
                    $this->assertSame([rtrim(config('app.url'), '/').$path], $this->canonicalLinks($html));
                    $this->assertAlternates($html, []);
                }
            }
            $excursion->update([$field => $original]);
        }
    }

    public function test_public_pages_point_to_the_clean_localized_url(): void
    {
        $excursion = $this->excursion();
        $date = now()->addDay()->toDateString();
        $query = "?date=$date&passengers=3&utm_source=test&utm_medium=cpc&utm_campaign=trip&gclid=a&fbclid=b#booking";

        foreach (['http://localhost:8000', 'https://travel.example'] as $origin) {
            config(['app.url' => $origin.'/']);
            foreach (['en', 'fr'] as $locale) {
                foreach (['', '/contact', '/excursions/'.$excursion->slug] as $suffix) {
                    $path = '/'.$locale.$suffix;
                    $response = $this->get('http://alternate.example'.$path.$query)->assertOk();
                    $this->assertSame([$origin.$path], $this->canonicalLinks($response->getContent()));
                    $clean = $this->get($origin.$path)->assertOk();
                    $this->assertSame([$origin.$path], $this->canonicalLinks($clean->getContent()));
                    $expected = [
                        'en' => $origin.'/en'.$suffix,
                        'fr' => $origin.'/fr'.$suffix,
                        'x-default' => $origin.'/en'.$suffix,
                    ];
                    $this->assertAlternates($response->getContent(), $expected);
                    $this->assertAlternates($clean->getContent(), $expected);
                    if (str_starts_with($suffix, '/excursions/')) {
                        $response->assertSee('value="'.$date.'"', false)->assertSee('passengers: 3');
                    }
                }
            }
        }
    }

    public function test_confirmations_errors_admin_and_redirects_have_no_canonical(): void
    {
        $excursion = $this->excursion();
        $booking = $excursion->bookings()->create([
            'customer_name' => 'Test Guest', 'customer_email' => 'guest@example.test',
            'customer_phone' => '+212612345678', 'service_date' => now()->addDay(),
            'passengers' => 2, 'pickup_location' => 'Test hotel', 'locale' => 'fr',
        ]);
        $excursion->update(['is_active' => false]);
        foreach (['en', 'fr'] as $locale) {
            foreach (['booking/'.$booking->reference => 200, 'excursions/test-valley' => 404, 'excursions/missing' => 404] as $path => $status) {
                $response = $this->get("/$locale/$path")->assertStatus($status);
                $this->assertSame([], $this->canonicalLinks($response->getContent()));
                $this->assertAlternates($response->getContent(), []);
                $response->assertDontSee('property="og:', false);
            }
        }
        foreach ([$this->get('/admin/login')->assertOk(), $this->get('/')->assertRedirect(), $this->post('/fr/contact', [])->assertRedirect()] as $response) {
            $this->assertAlternates($response->getContent(), []);
            $response->assertDontSee('property="og:', false);
            $response->assertDontSee('rel="canonical"', false);
        }
    }
}
