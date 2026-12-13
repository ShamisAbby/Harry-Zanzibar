<?php

namespace App\Support;

use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Support\Facades\Cache;

/**
 * Photos of the public gallery page (/galerie), managed in Admin → Gallery.
 *
 * Stored as one JSON setting: a list of { path, caption, tour_id }. Until the
 * admin saves the gallery for the first time, the page shows the tours'
 * photos (each picture once), so nothing disappears on the way.
 */
class GalleryContent
{
    public const SETTING = 'gallery_items';
    public const CACHE = 'gallery.images.v2';   // new name: never read an older cached format

    /** Items the admin saved, or null if the gallery was never saved. */
    public static function saved(): ?array
    {
        $raw = Setting::get(self::SETTING);
        if ($raw === null || $raw === '') {
            return null;
        }
        $items = json_decode((string) $raw, true);

        return is_array($items) ? array_values($items) : null;
    }

    /** What the admin sees and edits: saved list, or the automatic one. */
    public static function items(): array
    {
        return self::saved() ?? self::autoItems();
    }

    public static function isCustom(): bool
    {
        return self::saved() !== null;
    }

    public static function save(array $items): void
    {
        Setting::set(self::SETTING, json_encode(array_values($items), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        Cache::forget(self::CACHE);
    }

    /** Tours' gallery + main photos, each picture once (by file content). */
    public static function autoItems(): array
    {
        $tours = Tour::active()->with('gallery')
            ->orderByDesc('is_featured')->orderBy('order')
            ->get(['id', 'title', 'slug', 'featured_image', 'is_featured', 'order']);

        $seen = [];
        $items = [];
        $add = function (?string $path, Tour $tour) use (&$seen, &$items) {
            $path = ltrim((string) $path, '/');
            $file = storage_path('app/public/'.$path);
            if ($path === '' || ! is_file($file)) {
                return;
            }
            $key = md5_file($file) ?: $path;
            if (isset($seen[$key])) {
                return;
            }
            $seen[$key] = true;
            $items[] = ['path' => $path, 'caption' => '', 'tour_id' => $tour->id];
        };
        foreach ($tours as $tour) {
            foreach ($tour->gallery->sortByDesc('id') as $g) {
                $add($g->image_path, $tour);
            }
        }
        foreach ($tours as $tour) {
            $add($tour->featured_image, $tour);
        }

        return array_slice($items, 0, 150);
    }

    /** Ready-to-render photos for the public page (cached). */
    public static function forPage(): array
    {
        return Cache::remember(self::CACHE, 600, function () {
            $items = self::items();
            $tours = Tour::active()->whereIn('id', array_filter(array_column($items, 'tour_id')))->get(['id', 'title', 'slug'])->keyBy('id');
            $out = [];
            foreach ($items as $item) {
                $path = ltrim((string) ($item['path'] ?? ''), '/');
                $file = storage_path('app/public/'.$path);
                if ($path === '' || ! is_file($file)) {
                    continue;
                }
                $size = @getimagesize($file) ?: [4, 3];
                $tour = $tours[$item['tour_id'] ?? 0] ?? null;
                $caption = trim((string) ($item['caption'] ?? ''));
                $out[] = [
                    'url' => asset('storage/'.$path),
                    'w' => (int) ($size[0] ?: 4),
                    'h' => (int) ($size[1] ?: 3),
                    'caption' => $caption !== '' ? $caption : ($tour->title ?? 'Sansibar'),
                    'tour' => $tour?->title,
                    'slug' => $tour?->slug,
                    'tour_id' => $tour?->id,
                ];
            }

            return $out;
        });
    }
}
