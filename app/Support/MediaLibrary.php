<?php

namespace App\Support;

use App\Models\BlogPost;
use App\Models\HeroSlide;
use App\Models\MediaFile;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\TourGallery;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * One place for everything the admin does with images:
 *  - every upload (from the library or from any form) is registered as a
 *    MediaFile, so the Media Library shows all images on the site;
 *  - a form field can be filled from the library ("{field}_media" input);
 *  - usage lookup, so an image that is still shown somewhere can't be
 *    deleted by accident.
 *
 * Files are never deleted automatically when an image is replaced: with a
 * shared library the old image may still be used elsewhere. Unused files can
 * be removed from the Media Library, which checks usage first.
 */
class MediaLibrary
{
    public const IMAGE_EXT = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'avif'];

    /** Directories on the public disk that hold site images. */
    public const SCAN_DIRS = ['media', 'tours', 'blog', 'hero-slides', 'site'];

    /** Store an uploaded file on the public disk and register it in the library. */
    public static function store(UploadedFile $file, string $dir = 'media'): string
    {
        $path = $file->store($dir, 'public');

        self::register($path, $file->getClientOriginalName(), $file->getMimeType(), $file->getSize());

        return $path;
    }

    /** Make sure a file on the public disk has a library record. */
    public static function register(string $path, ?string $name = null, ?string $mime = null, ?int $size = null): ?MediaFile
    {
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            return null;
        }

        return MediaFile::firstOrCreate(
            ['file_path' => $path],
            [
                'name' => $name ?: basename($path),
                'mime_type' => $mime ?: ($disk->mimeType($path) ?: 'application/octet-stream'),
                'size' => $size ?? (int) $disk->size($path),
                'disk' => 'public',
            ]
        );
    }

    /**
     * The value for an image field: an uploaded file wins, then an image
     * picked from the library ("{field}_media" = MediaFile id). Returns null
     * when neither was given, so callers keep the current value.
     */
    public static function fromRequest(Request $request, string $field, string $dir): ?string
    {
        if ($request->hasFile($field)) {
            return self::store($request->file($field), $dir);
        }

        return self::pathForId($request->input($field.'_media'));
    }

    /** Library ids → stored paths (images only, unknown ids ignored). */
    public static function pathForId(mixed $id): ?string
    {
        if (! is_numeric($id)) {
            return null;
        }

        $media = MediaFile::find((int) $id);

        return $media && $media->is_image ? $media->file_path : null;
    }

    /** @return string[] */
    public static function pathsForIds(array $ids): array
    {
        $ids = array_values(array_filter($ids, 'is_numeric'));
        if (! $ids) {
            return [];
        }

        $media = MediaFile::whereIn('id', $ids)->get()->filter->is_image->keyBy('id');

        // Keep the order the admin picked them in.
        return collect($ids)->map(fn ($id) => $media[(int) $id]->file_path ?? null)->filter()->values()->all();
    }

    /**
     * Where every image is used: [path => [['label' => …, 'url' => …], …]].
     * Built with a handful of queries so a full library page stays fast.
     */
    public static function usageMap(): array
    {
        $map = [];
        $add = function (?string $path, string $label, ?string $url) use (&$map) {
            if ($path) {
                $map[$path][] = ['label' => $label, 'url' => $url];
            }
        };

        foreach (Tour::get(['id', 'title', 'featured_image']) as $t) {
            $add($t->featured_image, 'Tour: '.$t->title.' (featured image)', route('admin.tours.edit', $t));
        }
        foreach (TourGallery::with('tour:id,title')->get(['id', 'tour_id', 'image_path']) as $g) {
            $add($g->image_path, 'Tour: '.($g->tour->title ?? '—').' (gallery)', $g->tour ? route('admin.tours.edit', $g->tour) : null);
        }
        foreach (BlogPost::get(['id', 'title', 'featured_image']) as $p) {
            $add($p->featured_image, 'Blog post: '.$p->title, route('admin.blog.edit', $p));
        }
        foreach (HeroSlide::get(['id', 'title', 'image_path']) as $s) {
            $add($s->image_path, 'Hero slide: '.($s->title ?: '#'.$s->id), route('admin.hero-slides.edit', $s));
        }
        foreach (User::whereNotNull('avatar')->get(['id', 'name', 'avatar']) as $u) {
            $add($u->avatar, 'Profile picture: '.$u->name, null);
        }
        // Older site images: still the starting photos of some home page
        // sections until a new image is chosen in Site Content → Home Page.
        $labels = [
            'hero_image_1' => 'Home page (original photo): Hero 1', 'hero_image_2' => 'Home page (original photo): Hero 2', 'hero_image_3' => 'Home page (original photo): Hero 3',
            'about_image' => 'Home page (original photo): About', 'cta_image' => 'Home page (original photo): Call to action',
        ];
        foreach (Setting::whereIn('key', array_keys($labels))->get(['key', 'value']) as $s) {
            $add($s->value, $labels[$s->key], route('admin.content.home'));
        }
        foreach (\App\Models\Destination::ready() ? \App\Models\Destination::get(['id', 'name', 'image', 'slug']) : [] as $d) {
            $add($d->image, 'Destination: '.$d->name, route('admin.destinations.edit', $d));
        }
        if (GalleryContent::isCustom()) {
            foreach (GalleryContent::saved() as $i => $g) {
                $add($g['path'] ?? null, 'Gallery photo '.($i + 1), route('admin.gallery.index'));
            }
        }
        // Images chosen in Site Content → Home Page / Header & Footer
        foreach ([[HomeContent::class, 'Home page', 'admin.content.home'], [LayoutContent::class, 'Header & footer', 'admin.content.layout']] as [$store, $name, $route]) {
            foreach ($store::imageUsages() as [$path, $label, $section]) {
                $add($path, $name.': '.$label, route($route).'#'.$section);
            }
        }

        return $map;
    }

    public static function usages(string $path): array
    {
        return self::usageMap()[$path] ?? [];
    }

    /** Register images that already sit on the public disk but aren't in the library yet. */
    public static function importExisting(): int
    {
        $disk = Storage::disk('public');
        $known = MediaFile::pluck('file_path')->flip();
        $count = 0;

        foreach (self::SCAN_DIRS as $dir) {
            if (! $disk->exists($dir)) {
                continue;
            }
            foreach ($disk->allFiles($dir) as $path) {
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                if (isset($known[$path]) || ! in_array($ext, self::IMAGE_EXT, true)) {
                    continue;
                }
                if (self::register($path)) {
                    $count++;
                }
            }
        }

        return $count;
    }
}
