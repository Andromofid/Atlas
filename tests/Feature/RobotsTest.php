<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Excursion;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class RobotsTest extends TestCase
{
    use RefreshDatabase;

    private const INDEX = 'index, follow, max-image-preview:large';

    private function trip(): Excursion
    {
        return Excursion::create([
            'slug' => 'sample', 'title' => ['en' => 'Valley', 'fr' => 'Vallée'],
            'description' => ['en' => 'Travel to the valley.'], 'duration_hours' => 5,
            'pricing_model' => 'per_group', 'price_mad' => 500, 'is_active' => true,
        ]);
    }

    private function assertRobots(TestResponse $response, ?string $directive): void
    {
        $response->assertHeaderMissing('X-Robots-Tag');
        $dom = new DOMDocument();
        $dom->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $tags = (new DOMXPath($dom))->query('//meta[@name="robots"]');
        $this->assertCount($directive === null ? 0 : 1, $tags);
        if ($directive !== null) {
            $this->assertSame('head', $tags[0]->parentNode->nodeName);
            $this->assertSame($directive, $tags[0]->getAttribute('content'));
        }
    }

    public function test_public_indexing_tracks_the_current_translation(): void
    {
        $trip = $this->trip();
        foreach (['en', 'fr'] as $locale) {
            foreach (['', '/contact'] as $suffix) {
                $this->assertRobots($this->get("/$locale$suffix")->assertOk(), self::INDEX);
            }
        }

        $date = now()->addDay()->toDateString();
        $query = "?date=$date&passengers=3&utm_source=test&gclid=sample";
        foreach (['en' => self::INDEX, 'fr' => 'noindex, follow'] as $locale => $directive) {
            $path = "/$locale/excursions/sample";
            $response = $this->get($path.$query)->assertOk();
            $this->assertRobots($response, $directive);
            $response->assertSee('rel="canonical" href="'.rtrim(config('app.url'), '/').$path.'"', false)
                ->assertDontSee('rel="alternate"', false)->assertSee('value="'.$date.'"', false);
        }
        $trip->update(['description' => ['en' => 'Visit the valley.', 'fr' => 'Visitez la vallée.']]);
        foreach (['en', 'fr'] as $locale) {
            $response = $this->get("/$locale/excursions/sample$query")->assertOk();
            $this->assertRobots($response, self::INDEX);
            $response->assertSee('rel="alternate" hreflang="fr"', false)->assertSee('property="og:url"', false);
        }
        $trip->update(['is_active' => false]);
        foreach (['sample', 'missing'] as $slug) {
            $this->assertRobots($this->get("/fr/excursions/$slug")->assertNotFound(), null);
        }
    }

    public function test_confirmations_and_admin_pages_exclude_indexing(): void
    {
        $trip = $this->trip();
        $this->post('/en/excursions/sample/book', [
            'customer_name' => 'Test Guest', 'customer_email' => 'test@example.test',
            'customer_phone' => '+212612345678', 'pickup_location' => 'Test hotel',
            'service_date' => now()->addDay()->toDateString(), 'passengers' => 2, 'consent' => 1,
        ])->assertSessionHasNoErrors()->assertRedirect();
        $booking = Booking::sole();
        foreach (['en', 'fr'] as $locale) {
            $response = $this->get("/$locale/booking/$booking->reference")->assertOk();
            $this->assertRobots($response, 'noindex, nofollow');
            $response->assertDontSee('rel="canonical"', false)->assertDontSee('rel="alternate"', false)
                ->assertDontSee('property="og:', false);
        }
        $this->assertRobots($this->get('/admin/login')->assertOk(), 'noindex, nofollow');
        $pages = ['/admin', '/admin/bookings', "/admin/bookings/$booking->id", '/admin/excursions',
            '/admin/excursions/create', "/admin/excursions/$trip->id/edit"];
        foreach ($pages as $path) {
            $this->get($path)->assertRedirect(route('admin.login'));
        }
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach ($pages as $path) {
            $this->assertRobots($this->get($path)->assertOk(), 'noindex, nofollow');
        }
    }
}
