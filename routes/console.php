<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Nightly database + media backup (spatie/laravel-backup, configured in
// config/backup.php). Requires the scheduler to actually be running - see
// docs/deployment.md for the cron entry.
Schedule::command('backup:run')->daily()->at('02:00')->onOneServer();

// Keep only recent backups per config/backup.php's cleanup strategy.
Schedule::command('backup:clean')->daily()->at('02:30')->onOneServer();

// Prune activity log entries older than 6 months so the audit trail table
// doesn't grow unbounded.
Schedule::command('activitylog:clean --days=180')->weekly()->onOneServer();

// Trim old failed-job records periodically.
Schedule::command('queue:prune-failed --hours=720')->weekly()->onOneServer();

// Runs automatically after `composer install` (see composer.json "post-install-cmd"),
// which Hostinger triggers on every git deployment of the main branch.
// Does nothing locally or before the server's .env exists.
Artisan::command('deploy:post', function () {
    if (! file_exists(base_path('.env'))) {
        $this->warn('deploy:post skipped: no .env on this server yet.');
        return 0;
    }
    if (! app()->environment('production')) {
        $this->info('deploy:post skipped: APP_ENV is not production.');
        return 0;
    }

    $this->call('migrate', ['--force' => true]);

    if (! file_exists(public_path('storage'))) {
        $this->call('storage:link');
    }

    $this->call('optimize:clear');
    $this->call('optimize');

    $this->info('deploy:post finished.');
    return 0;
})->purpose('Post-deployment tasks for the live server (migrations, storage link, caches)');
