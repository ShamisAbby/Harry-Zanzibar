<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * One address per page for search engines: "www." requests are sent to the
 * same page on the main domain with a permanent (301) redirect, so Google
 * does not see two copies of the site.
 */
class CanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        if (stripos($host, 'www.') === 0 && in_array($request->method(), ['GET', 'HEAD'], true)) {
            return redirect()->to('https://'.substr($host, 4).$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
