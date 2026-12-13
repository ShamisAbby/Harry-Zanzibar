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
        // Photos chosen in Admin → Gallery (until then: the tours' photos, each once).
        $images = collect(\App\Support\GalleryContent::forPage())->map(fn ($i) => $i + [
            'caption' => $i['tour'] ?? 'Sansibar', 'tour' => null, 'slug' => null, 'tour_id' => null,
        ]);
        // filter chips: one per tour that has photos here
        $filters = $images->whereNotNull('tour_id')->groupBy('tour_id')
            ->map(fn ($g) => ['id' => $g->first()['tour_id'], 'title' => $g->first()['tour'], 'count' => $g->count()])->values();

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
        $seo = \App\Support\Seo::class;
        $home = \App\Support\HomeContent::get();
        $img = fn (?string $url, ?string $title = null) => ($url && ! str_contains($url, 'placeholder-')) ? ['loc' => $seo::absolute($url), 'title' => $title] : null;
        $latestTour = Tour::active()->max('updated_at');
        $latestPost = BlogPost::published()->max('updated_at');
        $lastmod = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->toAtomString() : null;

        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly', 'lastmod' => $lastmod(max($latestTour, $latestPost)),
                'images' => [$img(\App\Support\HomeContent::url($home['hero']['fallback_image'] ?? null, 'images/harry-mit-gaesten.jpg'), 'Harry mit Gästen auf Sansibar')]],
            ['loc' => route('tours.index'), 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => $lastmod($latestTour)],
            ['loc' => route('tours.dayTrips'), 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => $lastmod($latestTour)],
            ['loc' => route('tours.multiDay'), 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => $lastmod($latestTour)],
            ['loc' => route('about'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('blog.index'), 'priority' => '0.7', 'changefreq' => 'weekly', 'lastmod' => $lastmod($latestPost)],
            ['loc' => route('reviews.index'), 'priority' => '0.6', 'changefreq' => 'weekly'],
            ['loc' => route('gallery'), 'priority' => '0.6', 'changefreq' => 'monthly',
                'images' => collect(\App\Support\GalleryContent::forPage())->take(200)->map(fn ($g) => $img($g['url'] ?? null, $g['caption'] ?? null))->all()],
            ['loc' => route('contact'), 'priority' => '0.6', 'changefreq' => 'yearly'],
        ]);

        Tour::active()->with('gallery')->get()->each(function (Tour $tour) use ($urls, $img) {
            $urls->push([
                'loc' => route('tours.show', $tour->slug),
                'lastmod' => $tour->updated_at?->toAtomString(),
                'priority' => '0.9',
                'changefreq' => 'monthly',
                'images' => collect([$img($tour->featured_image_url, $tour->title)])
                    ->merge($tour->gallery->take(20)->map(fn ($g) => $img($g->image_path ? asset('storage/'.$g->image_path) : null, $g->caption ?? $tour->title)))
                    ->all(),
            ]);
        });

        if (\App\Models\Destination::ready()) {
            $urls->push(['loc' => route('destinations.index'), 'priority' => '0.8', 'changefreq' => 'monthly']);
            \App\Models\Destination::active()->get()->each(function ($d) use ($urls, $img) {
                $urls->push(['loc' => route('destinations.show', $d->slug), 'lastmod' => $d->updated_at?->toAtomString(), 'priority' => '0.8',
                    'changefreq' => 'monthly', 'images' => [$img($d->image_url, $d->name.' – Sansibar')]]);
            });
        }

        BlogPost::published()->get()->each(function (BlogPost $post) use ($urls, $img) {
            $urls->push([
                'loc' => route('blog.show', $post->slug),
                'lastmod' => $post->updated_at?->toAtomString(),
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'images' => [$img($post->featured_image_url, $post->title)],
            ]);
        });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'."\n";
        foreach ($urls as $url) {
            $xml .= "  <url>\n    <loc>".e($seo::absolute($url['loc']))."</loc>\n";
            if (! empty($url['lastmod'])) {
                $xml .= '    <lastmod>'.e($url['lastmod'])."</lastmod>\n";
            }
            $xml .= '    <changefreq>'.e($url['changefreq'] ?? 'monthly')."</changefreq>\n";
            $xml .= '    <priority>'.e($url['priority'])."</priority>\n";
            foreach (collect($url['images'] ?? [])->filter()->unique('loc') as $image) {
                $xml .= "    <image:image>\n      <image:loc>".e($image['loc'])."</image:loc>\n";
                if (! empty($image['title'])) {
                    $xml .= '      <image:title>'.e($image['title'])."</image:title>\n";
                }
                $xml .= "    </image:image>\n";
            }
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $base = \App\Support\Seo::base();
        $lines = [
            'User-agent: *',
            'Allow: /',
            // Admin area, forms and personal pages are not useful in search results
            'Disallow: /admin',
            'Disallow: /buchen/',
            'Disallow: /anfrage/',
            'Disallow: /buchung-bestaetigung',
            'Disallow: /anfrage-bestaetigung',
            'Disallow: /wunschliste',
            'Disallow: /danke',
            'Disallow: /suche',
            'Disallow: /csrf-token',
            '',
            'Sitemap: '.$base.'/sitemap.xml',
        ];

        return response(implode("\n", $lines)."\n", 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
