<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\BlockSpam;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\TrackPageVisit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'antispam' => BlockSpam::class,
        ]);

        $middleware->prepend(\App\Http\Middleware\CanonicalHost::class);
        $middleware->append(SecurityHeaders::class);
        $middleware->appendToGroup('web', TrackPageVisit::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Expired form token (419): instead of the bare "Page Expired" screen,
        // go back to the form with the input kept and a short explanation.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() !== 419 || $request->expectsJson()) {
                return null;
            }
            $admin = $request->is('admin', 'admin/*');
            $message = $admin
                ? 'Your session expired. Please try again.'
                : 'Die Seite war zu lange geöffnet. Bitte senden Sie das Formular noch einmal ab.';

            return redirect()->back(302, [], $admin ? route('admin.login') : route('home'))
                ->withInput($request->except(['_token', 'password', 'password_confirmation', 'current_password']))
                ->withErrors(['_token' => $message])
                ->with('error', $message)
                ->with('csrf_expired', $message);
        });
    })->create();
