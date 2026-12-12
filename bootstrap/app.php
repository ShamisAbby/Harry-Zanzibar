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

        $middleware->append(SecurityHeaders::class);
        $middleware->appendToGroup('web', TrackPageVisit::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
