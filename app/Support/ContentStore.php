<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Admin-editable content stored as one JSON setting, described by a schema.
 * Subclasses (HomeContent, LayoutContent) give the setting name and schema;
 * this base merges saved values over the defaults and resolves images.
 *
 * Field types: text, textarea, image (single value); group (fixed number of
 * items); repeater (items can be added / removed / reordered).
 */
abstract class ContentStore
{
    public const SETTING = '';

    abstract public static function schema(): array;

    /** Saved values merged over the defaults, section by section. */
    public static function get(): array
    {
        $saved = json_decode((string) Setting::get(static::SETTING, ''), true) ?: [];
        $out = [];

        foreach (static::schema() as $sKey => $section) {
            foreach ($section['fields'] as $fKey => $field) {
                $value = $saved[$sKey][$fKey] ?? null;
                $out[$sKey][$fKey] = match ($field['type']) {
                    'group' => static::mergeGroup($field, $value),
                    'repeater' => is_array($value) ? array_values($value) : $field['default'],
                    default => (is_string($value) && $value !== '') ? $value : ($field['default'] ?? ''),
                };
            }
        }

        return $out;
    }

    /** Fixed-length group: item i, field k → saved, else default. */
    protected static function mergeGroup(array $field, $saved): array
    {
        $items = [];
        foreach ($field['default'] as $i => $def) {
            foreach ($field['fields'] as $k => $sub) {
                $v = $saved[$i][$k] ?? null;
                $items[$i][$k] = (is_string($v) && $v !== '') ? $v : ($def[$k] ?? '');
            }
        }

        return $items;
    }

    /** Public URL for a stored image path (storage file, public asset or full URL). */
    public static function url(?string $path, string $fallback = 'images/harry-mit-gaesten.jpg'): string
    {
        $path = trim((string) $path) ?: $fallback;
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        $path = ltrim($path, '/');

        return is_file(storage_path('app/public/'.$path)) || is_file(public_path('storage/'.$path))
            ? asset('storage/'.$path)
            : asset($path);
    }

    /** Form field name used for an image so the media picker works (no brackets). */
    public static function imageInput(string $section, string $field, ?int $index = null, ?string $sub = null): string
    {
        return 'img__'.$section.'__'.$field.($index !== null ? '__'.$index.'__'.$sub : '');
    }

    /** Paths of every image this store currently uses, with a label for each. */
    public static function imageUsages(): array
    {
        $out = [];
        $content = static::get();
        foreach (static::schema() as $sKey => $section) {
            foreach ($section['fields'] as $fKey => $field) {
                if ($field['type'] === 'image') {
                    $out[] = [$content[$sKey][$fKey] ?? null, $section['title'].' – '.$field['label'], $sKey];
                } elseif ($field['type'] === 'group' && isset($field['fields']['image'])) {
                    foreach ($content[$sKey][$fKey] as $i => $item) {
                        $out[] = [$item['image'] ?? null, $section['title'].' – '.$field['item'].' '.($i + 1), $sKey];
                    }
                }
            }
        }

        return $out;
    }
}
