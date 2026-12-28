<?php

namespace App\Console\Commands;

use App\Models\Excursion;
use App\Support\SocialImage;
use Illuminate\Console\Command;

class GenerateSocialImages extends Command
{
    protected $signature = 'seo:generate-social-images';
    protected $description = 'Generate JPEG sharing previews for assigned excursion covers';

    public function handle(): int
    {
        $status = self::SUCCESS;
        foreach (Excursion::whereNotNull('cover_image')->lazyById() as $trip) {
            try {
                SocialImage::generate($trip->cover_image);
                $this->info($trip->slug);
            } catch (\Throwable $error) {
                $this->error($trip->slug.': '.$error->getMessage());
                $status = self::FAILURE;
            }
        }

        return $status;
    }
}
