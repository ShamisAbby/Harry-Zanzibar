<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Brand colours of the public website, edited under Settings → Colors.
 *
 * The admin picks three base colours; every shade the design needs (hover
 * tones, soft tints, rgb triplets for translucent overlays) is derived here,
 * so a new palette always stays consistent.
 */
class ThemeColors
{
    /** Default palette = the current "Letsgo" design. */
    public const DEFAULTS = [
        'theme_primary' => '#0d3a48',     // headings, header, dark sections, buttons
        'theme_highlight' => '#d5e880',   // call-to-action buttons, accents
        'theme_background' => '#dcf7ff',  // soft section backgrounds
    ];

    public const PRESETS = [
        'Ocean (default)' => ['#0d3a48', '#d5e880', '#dcf7ff'],
        'Safari' => ['#1f3d2b', '#e8b84b', '#f3ecdc'],
        'Spice Island' => ['#4a2621', '#f4a259', '#fdeee2'],
        'Indian Ocean' => ['#123a7a', '#ffd166', '#e3eeff'],
        'Lagoon' => ['#0b4f4a', '#9be3c8', '#e2f7f2'],
        'Midnight' => ['#1c1f2e', '#f2c14e', '#eef0f7'],
    ];

    /** @return array{theme_primary:string,theme_highlight:string,theme_background:string} */
    public static function current(): array
    {
        $out = [];
        foreach (self::DEFAULTS as $key => $default) {
            $value = (string) Setting::get($key, $default);
            $out[$key] = preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? strtolower($value) : $default;
        }

        return $out;
    }

    /** CSS custom properties for the frontend :root block. */
    public static function cssVariables(): array
    {
        $c = self::current();
        $p = $c['theme_primary'];
        $h = $c['theme_highlight'];
        $b = $c['theme_background'];

        return [
            '--lg-teal' => $p,
            '--lg-teal-2' => self::mix($p, '#ffffff', 0.12),
            '--lg-teal-rgb' => self::rgb($p),
            '--lg-lime' => $h,
            '--lg-lime-d' => self::mix($h, '#000000', 0.09),
            '--lg-lime-soft' => self::mix($h, '#ffffff', 0.4),
            '--lg-lime-rgb' => self::rgb($h),
            '--lg-sky' => $b,
            '--lg-sky-2' => self::mix($b, '#ffffff', 0.45),
        ];
    }

    /** Blend $hex towards $target by $amount (0–1). */
    public static function mix(string $hex, string $target, float $amount): string
    {
        [$r1, $g1, $b1] = self::parts($hex);
        [$r2, $g2, $b2] = self::parts($target);
        $f = fn ($a, $b) => (int) round($a + ($b - $a) * $amount);

        return sprintf('#%02x%02x%02x', $f($r1, $r2), $f($g1, $g2), $f($b1, $b2));
    }

    public static function rgb(string $hex): string
    {
        return implode(',', self::parts($hex));
    }

    private static function parts(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }
}
