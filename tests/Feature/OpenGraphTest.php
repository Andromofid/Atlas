<?php

namespace Tests\Feature;

use App\Models\Excursion;
use App\Models\User;
use App\Support\SocialImage;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OpenGraphTest extends TestCase
{
    use RefreshDatabase;

    private function metadata(string $url): array
    {
        $document = new DOMDocument();
        $document->loadHTML($this->get($url)->assertOk()->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);
        $tags = [];
        foreach ($xpath->query('//meta[starts-with(@property,"og:")]') as $node) {
            $key = $node->getAttribute('property');
            $this->assertSame('head', $node->parentNode->nodeName);
            $this->assertArrayNotHasKey($key, $tags);
            $tags[$key] = $node->getAttribute('content');
            $this->assertNotSame('', $tags[$key]);
        }
        $this->assertSame($xpath->evaluate('string(//link[@rel="canonical"]/@href)'), $tags['og:url']);
        $this->assertSame($xpath->evaluate('string(//title)'), $tags['og:title'].' | Nuvora Travel');
        $this->assertSame($xpath->evaluate('string(//meta[@name="description"]/@content)'), $tags['og:description']);
        $this->assertSame('website', $tags['og:type']);
        $this->assertSame('Nuvora Travel', $tags['og:site_name']);
        $this->assertSame('image/jpeg', $tags['og:image:type']);
        $this->assertSame('1200', $tags['og:image:width']);
        $this->assertSame('630', $tags['og:image:height']);
        $this->assertMatchesRegularExpression('~^https?://~', $tags['og:image']);

        return $tags;
    }

    public function test_localized_pages_and_cover_lifecycle(): void
    {
        $disk = Storage::fake('public');
        config(['atlas.image_disk' => 'public']);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $fields = [
            'title_en' => 'Valley & Ridge', 'title_fr' => "Vallée de l'Ourika",
            'description_en' => 'Views & villages.', 'description_fr' => "L'eau & les villages.",
            'slug' => 'test-valley', 'pricing_model' => 'per_group', 'duration_hours' => 5,
            'price_mad' => 500, 'is_active' => true,
        ];
        $upload = fn () => UploadedFile::fake()->image('cover.png', 720, 800);
        $this->post('/admin/excursions', $fields + ['image' => $upload()])->assertSessionHasNoErrors();
        $trip = Excursion::sole();
        $card = $this->get('/fr')->assertOk();
        $card->assertSee('480.webp 480w', false)->assertSee('720.webp 720w', false);
        $coverDirectory = 'responsive/'.hash('sha256', $trip->cover_image);
        $webp = getimagesizefromstring($disk->get("$coverDirectory/480.webp"));
        $this->assertSame([480, 533, 'image/webp'], [$webp[0], $webp[1], $webp['mime']]);
        $first = SocialImage::url($trip->cover_image);
        $this->assertNotNull($first);
        $preview = $disk->files('social')[0];
        $size = getimagesizefromstring($disk->get($preview));
        $this->assertSame([1200, 630, 'image/jpeg'], [$size[0], $size[1], $size['mime']]);
        foreach (['en' => 'en_GB', 'fr' => 'fr_FR'] as $locale => $ogLocale) {
            foreach (['', '/contact', '/excursions/test-valley'] as $page) {
                $tags = $this->metadata("/$locale$page?date=2099-05-15&passengers=3&utm_source=sample");
                $this->assertCount(12, $tags);
                $this->assertSame($ogLocale, $tags['og:locale']);
                $this->assertSame($locale === 'fr' ? 'en_GB' : 'fr_FR', $tags['og:locale:alternate']);
                if ($page === '/excursions/test-valley') {
                    $this->assertSame($trip->description($locale), $tags['og:description']);
                    $this->assertSame($trip->title($locale), $tags['og:image:alt']);
                    $this->assertSame($first, $tags['og:image']);
                } else {
                    $this->assertStringEndsWith('/images/social/hero.jpg', $tags['og:image']);
                }
            }
        }

        $this->put("/admin/excursions/$trip->id", $fields + ['image' => $upload()])->assertSessionHasNoErrors();
        $trip->refresh();
        $this->assertNotNull(SocialImage::url($trip->cover_image));
        $this->assertNotSame($first, SocialImage::url($trip->cover_image));
        $disk->assertMissing($preview);
        $disk->assertMissing("$coverDirectory/480.webp");
        $disk->delete($trip->cover_image);
        $trip->update(['description' => ['en' => 'Views & villages.']]);
        foreach (['en', 'fr'] as $locale) {
            $tags = $this->metadata("/$locale/excursions/test-valley");
            $this->assertArrayNotHasKey('og:locale:alternate', $tags);
            $this->assertStringEndsWith('/images/social/hero.jpg', $tags['og:image']);
        }
        $this->put("/admin/excursions/$trip->id", $fields + ['remove_image' => true])->assertSessionHasNoErrors();
        $this->assertNull($trip->refresh()->cover_image);
        $this->assertStringEndsWith('/images/social/hero.jpg', $this->metadata('/en/excursions/test-valley')['og:image']);
    }
}

