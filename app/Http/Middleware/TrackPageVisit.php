<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageVisit
{
    /** Known bot user-agent fragments. */
    private const BOT_PATTERNS = [
        'bot', 'crawl', 'spider', 'slurp', 'mediapartners',
        'facebookexternalhit', 'whatsapp', 'curl', 'wget',
        'python-requests', 'go-http', 'httpclient', 'lighthouse',
    ];

    /** Path prefixes never worth tracking. */
    private const EXCLUDED_PREFIXES = [
        '/admin', '/_debugbar', '/telescope', '/horizon',
        '/livewire', '/_ignition', '/storage', '/csrf-token',
    ];

    private const EXCLUDED_EXTENSIONS = [
        '.css', '.js', '.png', '.jpg', '.jpeg', '.gif', '.webp',
        '.ico', '.svg', '.woff', '.woff2', '.ttf', '.map',
        '.xml', '.txt', '.pdf',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->method() !== 'GET') {
            return $response;
        }

        $path = '/'.ltrim($request->path(), '/');

        foreach (self::EXCLUDED_PREFIXES as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return $response;
            }
        }

        foreach (self::EXCLUDED_EXTENSIONS as $ext) {
            if (str_ends_with($path, $ext)) {
                return $response;
            }
        }

        if (! in_array($response->getStatusCode(), [200, 301, 302], true)) {
            return $response;
        }

        $userAgent = strtolower($request->userAgent() ?? '');

        $isBot = false;
        foreach (self::BOT_PATTERNS as $pattern) {
            if (str_contains($userAgent, $pattern)) {
                $isBot = true;
                break;
            }
        }

        $sessionKey = 'visited_'.md5($path);
        $isUnique = ! session()->has($sessionKey);
        if ($isUnique && ! $isBot) {
            session()->put($sessionKey, true);
        }

        try {
            PageVisit::create([
                'url' => $request->fullUrl(),
                'path' => $path,
                'session_id' => session()->getId(),
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 500),
                'device_type' => $this->detectDevice($userAgent),
                'browser' => $this->detectBrowser($userAgent),
                'is_bot' => $isBot,
                'is_unique' => $isUnique,
                'referer' => substr($request->headers->get('referer', '') ?? '', 0, 500),
            ]);
        } catch (\Throwable $e) {
            // Never let analytics logging break the actual response.
        }

        return $response;
    }

    private function detectDevice(string $userAgent): string
    {
        if (preg_match('/tablet|ipad|playbook|silk/i', $userAgent)) {
            return 'tablet';
        }

        if (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/i', $userAgent)) {
            return 'mobile';
        }

        return 'desktop';
    }

    private function detectBrowser(string $userAgent): string
    {
        $browsers = [
            'Edge' => '/edg\//i',
            'Chrome' => '/chrome/i',
            'Firefox' => '/firefox/i',
            'Safari' => '/safari/i',
            'Opera' => '/opera|opr/i',
            'IE' => '/msie|trident/i',
        ];

        foreach ($browsers as $name => $pattern) {
            if (preg_match($pattern, $userAgent)) {
                return $name;
            }
        }

        return 'Other';
    }
}
