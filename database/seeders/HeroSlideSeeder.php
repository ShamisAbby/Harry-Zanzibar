<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class HeroSlideSeeder extends Seeder
{
    /**
     * Seed a handful of beach-themed homepage hero slides. Real hero
     * photography hasn't been shot/uploaded yet, so this reuses the
     * existing tour seed images (copied into storage/app/public/tours by
     * TourSeeder, which must run before this seeder) as stand-ins.
     */
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Erleben Sie Sansibars schönste Strände',
                'subtitle' => 'Türkisfarbenes Wasser, puderweißer Sand und persönliche Betreuung auf Deutsch.',
                'image' => 'safari-blue.jpg',
                'cta_label' => 'Touren entdecken',
                'cta_url' => '/touren',
                'order' => 1,
            ],
            [
                'title' => 'Schnorcheln am Mnemba-Riff',
                'subtitle' => 'Eines der schönsten Riffe Ostafrikas – mit etwas Glück begegnen Sie wilden Delfinen.',
                'image' => 'mnemba.jpg',
                'cta_label' => 'Schnorcheltouren ansehen',
                'cta_url' => '/touren',
                'order' => 2,
            ],
            [
                'title' => 'Individuelle Mehrtagesreisen im Norden',
                'subtitle' => 'Private Strandvillen zwischen Nungwi und Kendwa, ganz nach Ihren Wünschen geplant.',
                'image' => 'nord-sansibar.jpg',
                'cta_label' => 'Jetzt anfragen',
                'cta_url' => '/kontakt',
                'order' => 3,
            ],
            [
                'title' => 'Stone Town: Geschichte trifft Gewürzmarkt',
                'subtitle' => 'Entdecken Sie die UNESCO-Weltkulturerbestadt mit Ihrem deutschsprachigen Guide Harry.',
                'image' => 'stone-town.jpg',
                'cta_label' => 'Kulturtour buchen',
                'cta_url' => '/touren',
                'order' => 4,
            ],
        ];

        foreach ($slides as $slide) {
            $imagePath = $this->storeSeedImage($slide['image']);

            HeroSlide::firstOrCreate(
                ['title' => $slide['title']],
                [
                    'title' => $slide['title'],
                    'subtitle' => $slide['subtitle'],
                    'image_path' => $imagePath,
                    'external_url' => null,
                    'cta_label' => $slide['cta_label'],
                    'cta_url' => $slide['cta_url'],
                    'order' => $slide['order'],
                    'is_active' => true,
                ]
            );
        }
    }

    /**
     * Reuse TourSeeder's already-copied tour photos in storage/app/public/tours
     * (or copy it now if TourSeeder hasn't run for some reason).
     */
    private function storeSeedImage(string $filename): ?string
    {
        $relative = "tours/{$filename}";

        if (Storage::disk('public')->exists($relative)) {
            return $relative;
        }

        $source = base_path("database/seeders/images/tours/{$filename}");

        if (! is_file($source)) {
            return null;
        }

        Storage::disk('public')->put($relative, file_get_contents($source));

        return $relative;
    }
}
