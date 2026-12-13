<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\HeroSlide;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourGallery;
use Illuminate\Http\Response;

class HomeController extends Controller
{
    public function index()
    {
        // The homepage renders these in a 4-up carousel, so pull a deeper set
        // than the visible count to give the slider something to rotate
        // through; top up with non-featured tours if there aren't enough.
        $featuredTours = Tour::active()
            ->featured()
            ->with('category')
            ->orderBy('order')
            ->take(10)
            ->get();

        if ($featuredTours->count() < 5) {
            $featuredTours = Tour::active()
                ->with('category')
                ->orderByDesc('is_featured')
                ->orderBy('order')
                ->take(10)
                ->get();
        }

        $latestPosts = BlogPost::published()->latest('published_at')->take(3)->get();

        $heroSlides = HeroSlide::active()->get();

        if ($heroSlides->isEmpty()) {
            // Fallback: build pseudo-slides from the three hero_image_* Settings so the
            // hero section always has something to show even before any HeroSlide rows exist.
            $heroSlides = collect([1, 2, 3])->map(function (int $i) {
                $path = Setting::get("hero_image_{$i}");

                if (! $path) {
                    return null;
                }

                return (object) [
                    'title' => null,
                    'subtitle' => null,
                    'image_url' => asset('storage/'.$path),
                    'cta_label' => null,
                    'cta_url' => null,
                ];
            })->filter()->values();
        }

        return view('frontend.home', compact('featuredTours', 'latestPosts', 'heroSlides'));
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function gallery()
    {
        // Every photo of the active tours (main photo + gallery), each shown once.
        // The same picture is often uploaded more than once (or to several tours)
        // under a different file name, so duplicates are found by file content.
        // Cached for 10 minutes; tour saves clear the cache (see Tour::booted()).
        $images = \Illuminate\Support\Facades\Cache::remember('gallery.images', 600, function () {
            $tours = \App\Models\Tour::active()
                ->with(['gallery', 'category:id,name'])
                ->orderByDesc('is_featured')->orderBy('order')
                ->get(['id', 'title', 'slug', 'featured_image', 'tour_category_id', 'is_featured', 'order']);

            $seen = [];
            $items = [];
            $add = function (?string $path, $tour) use (&$seen, &$items) {
                $path = ltrim((string) $path, '/');
                if ($path === '' || str_starts_with($path, 'http')) {
                    return;
                }
                $file = storage_path('app/public/'.$path);
                if (! is_file($file)) {
                    return;
                }
                $key = md5_file($file) ?: $path;
                if (isset($seen[$key])) {
                    return;
                }
                $seen[$key] = true;
                $size = @getimagesize($file) ?: [4, 3];
                $items[] = [
                    'url' => asset('storage/'.$path),
                    'w' => (int) ($size[0] ?: 4),
                    'h' => (int) ($size[1] ?: 3),
                    'tour' => $tour->title,
                    'slug' => $tour->slug,
                    'tour_id' => $tour->id,
                ];
            };

            // gallery photos first (newest first), then the main photos
            foreach ($tours as $tour) {
                foreach ($tour->gallery->sortByDesc('id') as $g) {
                    $add($g->image_path, $tour);
                }
            }
            foreach ($tours as $tour) {
                $add($tour->featured_image, $tour);
            }

            return array_slice($items, 0, 150);
        });

        $images = collect($images);
        // filter chips: tours that have photos, in tour order
        $filters = $images->groupBy('tour_id')->map(fn ($g) => ['id' => $g->first()['tour_id'], 'title' => $g->first()['tour'], 'count' => $g->count()])->values();

        return view('frontend.galerie.index', compact('images', 'filters'));
    }

    public function impressum()
    {
        return view('frontend.legal.impressum');
    }

    public function datenschutz()
    {
        return view('frontend.legal.datenschutz');
    }

    public function cookiePolicy()
    {
        return view('frontend.legal.cookies');
    }

    public function agb()
    {
        return view('frontend.legal.agb');
    }

    public function sitemap(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('about'), 'priority' => '0.8'],
            ['loc' => route('tours.index'), 'priority' => '0.9'],
            ['loc' => route('tours.dayTrips'), 'priority' => '0.8'],
            ['loc' => route('tours.multiDay'), 'priority' => '0.8'],
            ['loc' => route('blog.index'), 'priority' => '0.7'],
            ['loc' => route('reviews.index'), 'priority' => '0.6'],
            ['loc' => route('gallery'), 'priority' => '0.6'],
            ['loc' => route('contact'), 'priority' => '0.6'],
            ['loc' => route('legal.impressum'), 'priority' => '0.3'],
            ['loc' => route('legal.datenschutz'), 'priority' => '0.3'],
            ['loc' => route('legal.cookies'), 'priority' => '0.3'],
            ['loc' => route('legal.agb'), 'priority' => '0.3'],
        ]);

        Tour::active()->get(['slug', 'updated_at'])->each(function (Tour $tour) use ($urls) {
            $urls->push([
                'loc' => route('tours.show', $tour->slug),
                'lastmod' => $tour->updated_at?->toAtomString(),
                'priority' => '0.8',
            ]);
        });

        if (\App\Models\Destination::ready()) {
            $urls->push(['loc' => route('destinations.index'), 'priority' => '0.8']);
        }
        (\App\Models\Destination::ready() ? \App\Models\Destination::active()->get(['slug', 'updated_at']) : collect())->each(function ($d) use ($urls) {
            $urls->push(['loc' => route('destinations.show', $d->slug), 'lastmod' => $d->updated_at?->toAtomString(), 'priority' => '0.8']);
        });

        BlogPost::published()->get(['slug', 'updated_at'])->each(function (BlogPost $post) use ($urls) {
            $urls->push([
                'loc' => route('blog.show', $post->slug),
                'lastmod' => $post->updated_at?->toAtomString(),
                'priority' => '0.6',
            ]);
        });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.e($url['loc'])."</loc>\n";
            if (! empty($url['lastmod'])) {
                $xml .= '    <lastmod>'.e($url['lastmod'])."</lastmod>\n";
            }
            $xml .= '    <priority>'.e($url['priority'])."</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
