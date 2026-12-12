<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');

        // Public forms (contact, newsletter, booking, enquiry, review):
        // at most 3 submissions per minute and 10 per day from one IP.
        RateLimiter::for('public-forms', function (Request $request) {
            $tooMany = fn () => back()->withInput()->withErrors([
                'message' => 'Zu viele Anfragen. Bitte versuchen Sie es später erneut oder schreiben Sie uns per WhatsApp.',
            ]);

            return [
                Limit::perMinute(3)->by('min:'.$request->ip())->response($tooMany),
                Limit::perDay(10)->by('day:'.$request->ip())->response($tooMany),
            ];
        });
    }
}
