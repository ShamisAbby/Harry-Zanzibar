<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Roles allowed into the admin CMS. Kept in one place so the login
     * screen (AdminAuthController) and this gate never drift apart.
     */
    public const ALLOWED_ROLES = [
        'super_admin',
        'admin',
        'editor',
        'content_manager',
        'seo_manager',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        if (! auth()->user()->hasAnyRole(self::ALLOWED_ROLES)) {
            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}
