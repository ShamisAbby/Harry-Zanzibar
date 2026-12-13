<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Search-engine helpers: one canonical address for every page, page titles
 * that fit in Google, and IndexNow notifications (Bing, Yandex, Seznam, Naver)
 * when content is published or changed.
 */
class Seo
{
    /** Short brand used at the end of page titles. */
    public const BRAND = 'Harry Sansibar';

    /** Google shows roughly 60 characters of a title. */
    public const TITLE_MAX = 62;

    /**
     * The one address the site should be known under: https and without
     * "www.". Local development keeps whatever address it is served from.
     */
    public static function base(): string
    {
        $host = request()->getHost();
        if (self::isLocal($host)) {
            return rtrim(request()->getSchemeAndHttpHost(), '/');
        }

        return 'https://'.preg_replace('/^www\./i', '', $host);
    }

    public static function isLocal(?string $host = null): bool
    {
        $host ??= request()->getHost();

        return in_array($host, ['localhost', '127.0.0.1', '::1'], true)
            || str_ends_with($host, '.test') || str_ends_with($host, '.local');
    }

    /** Canonical URL of the current page (no query string, canonical host). */
    public static function canonical(?string $url = null): string
    {
        $path = parse_url($url ?? url()->current(), PHP_URL_PATH) ?: '/';

        return self::base().($path === '/' ? '/' : rtrim($path, '/'));
    }

    /** Turn any absolute URL of this site into its canonical form. */
    public static function absolute(string $url): string
    {
        if (! preg_match('#^https?://#i', $url)) {
            return self::base().'/'.ltrim($url, '/');
        }
        $host = parse_url($url, PHP_URL_HOST);
        if ($host && preg_replace('/^www\./i', '', $host) === preg_replace('/^www\./i', '', request()->getHost())) {
            $rest = preg_replace('#^https?://[^/]+#i', '', $url);

            return self::base().($rest === '' ? '/' : $rest);
        }

        return $url;
    }

    /**
     * Page title: the brand is added at the end only while the whole title
     * still fits in Google's snippet, and never twice.
     */
    public static function title(?string $title, string $siteName): string
    {
        $title = trim((string) $title);
        if ($title === '') {
            return $siteName;
        }
        if (stripos($title, 'Harry') !== false) {
            // Drop a trailing brand when it pushes the title past what Google shows
            $short = preg_replace('/\s*[|–-]\s*Harry (Sansibar|Zanzibar)\s*$/u', '', $title);
            return (mb_strlen($title) > self::TITLE_MAX && $short !== '' && stripos($short, 'Harry') === false && $short !== $title) ? $short : $title;
        }
        $withBrand = $title.' | '.self::BRAND;

        return mb_strlen($withBrand) <= self::TITLE_MAX ? $withBrand : $title;
    }

    /* ─────────────────────────── IndexNow ─────────────────────────── */

    /** The site's IndexNow key, created on first use and kept in settings. */
    public static function indexNowKey(): string
    {
        $key = Setting::get('indexnow_key');
        if (! $key || ! preg_match('/^[a-f0-9]{32}$/', $key)) {
            $key = bin2hex(random_bytes(16));
            Setting::set('indexnow_key', $key);
        }

        return $key;
    }

    /**
     * Tell IndexNow search engines that these pages changed. Runs after the
     * response is sent, so saving in the admin is never slowed down, and does
     * nothing on local development copies.
     *
     * @param  array<int, string>  $urls
     */
    public static function notify(array $urls): void
    {
        if (app()->runningUnitTests() || app()->runningInConsole() || self::isLocal()) {
            return;
        }
        $urls = array_values(array_unique(array_map([self::class, 'absolute'], array_filter($urls))));
        if (! $urls) {
            return;
        }
        $host = parse_url(self::base(), PHP_URL_HOST);
        $key = self::indexNowKey();

        app()->terminating(function () use ($urls, $host, $key) {
            try {
                $res = Http::timeout(8)->acceptJson()->post('https://api.indexnow.org/indexnow', [
                    'host' => $host,
                    'key' => $key,
                    'keyLocation' => 'https://'.$host.'/'.$key.'.txt',
                    'urlList' => $urls,
                ]);
                Cache::put('seo.indexnow.last', [
                    'at' => now()->toIso8601String(),
                    'status' => $res->status(),
                    'count' => count($urls),
                ], now()->addDays(60));
            } catch (\Throwable $e) {
                Log::info('IndexNow notification failed: '.$e->getMessage());
            }
        });
    }

    /** Short plain-text version of HTML for descriptions. */
    public static function plain(?string $html, int $limit = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        return Str::limit($text, $limit, '…');
    }
}
