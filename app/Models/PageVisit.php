<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class PageVisit extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'url',
        'path',
        'session_id',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'is_bot',
        'is_unique',
        'referer',
    ];

    protected function casts(): array
    {
        return [
            'is_bot' => 'boolean',
            'is_unique' => 'boolean',
        ];
    }

    // ── Scopes ───────────────────────────────────────────────────────────

    public function scopeReal(Builder $query): Builder
    {
        return $query->where('is_bot', false);
    }

    public function scopeLastDays(Builder $query, int $days): Builder
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisWeek(Builder $query): Builder
    {
        return $query->where('created_at', '>=', now()->startOfWeek());
    }

    public function scopeThisMonth(Builder $query): Builder
    {
        return $query->where('created_at', '>=', now()->startOfMonth());
    }

    public function scopeThisYear(Builder $query): Builder
    {
        return $query->where('created_at', '>=', now()->startOfYear());
    }

    // ── Static analytics helpers ─────────────────────────────────────────

    /**
     * Today / week / month / year visit totals (real traffic only) plus
     * unique-visitor counts for each period, for the dashboard's headline
     * stat cards. Distinct from stats(), which returns rolling-window
     * totals used by the Analytics page - kept separate so nothing there
     * breaks.
     */
    public static function periodStats(): array
    {
        $base = static::real();

        return [
            'today' => (clone $base)->today()->count(),
            'today_unique' => (clone $base)->today()->where('is_unique', true)->count(),
            'week' => (clone $base)->thisWeek()->count(),
            'week_unique' => (clone $base)->thisWeek()->where('is_unique', true)->count(),
            'month' => (clone $base)->thisMonth()->count(),
            'month_unique' => (clone $base)->thisMonth()->where('is_unique', true)->count(),
            'year' => (clone $base)->thisYear()->count(),
            'year_unique' => (clone $base)->thisYear()->where('is_unique', true)->count(),
            'total' => (clone $base)->count(),
        ];
    }

    /**
     * Headline totals for the last $days days: overall visits, unique
     * visits, and the same two numbers with bot traffic excluded.
     */
    public static function stats(int $days = 30): array
    {
        $base = static::lastDays($days);

        return [
            'total_visits' => (clone $base)->count(),
            'unique_visits' => (clone $base)->where('is_unique', true)->count(),
            'real_visits' => (clone $base)->real()->count(),
            'real_unique_visits' => (clone $base)->real()->where('is_unique', true)->count(),
            'bot_visits' => (clone $base)->where('is_bot', true)->count(),
        ];
    }

    public static function topPages(int $limit = 10, ?int $days = null): Collection
    {
        $query = static::real();

        if ($days !== null) {
            $query->lastDays($days);
        }

        return $query
            ->selectRaw('path, url, COUNT(*) as visits, SUM(CASE WHEN is_unique = 1 THEN 1 ELSE 0 END) as unique_visits')
            ->groupBy('path', 'url')
            ->orderByDesc('visits')
            ->limit($limit)
            ->get();
    }

    public static function dailyTrend(int $days = 14): Collection
    {
        return static::real()
            ->lastDays($days)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as visits, SUM(CASE WHEN is_unique = 1 THEN 1 ELSE 0 END) as unique_visits')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public static function deviceBreakdown(?int $days = null): array
    {
        $query = static::real();

        if ($days !== null) {
            $query->lastDays($days);
        }

        $rows = $query
            ->selectRaw('device_type, COUNT(*) as count')
            ->groupBy('device_type')
            ->pluck('count', 'device_type')
            ->toArray();

        return [
            'desktop' => $rows['desktop'] ?? 0,
            'mobile' => $rows['mobile'] ?? 0,
            'tablet' => $rows['tablet'] ?? 0,
        ];
    }

    /**
     * Visit counts grouped by browser family, biggest first.
     */
    public static function browserBreakdown(int $limit = 6, ?int $days = null): Collection
    {
        $query = static::real()->whereNotNull('browser')->where('browser', '!=', '');

        if ($days !== null) {
            $query->lastDays($days);
        }

        return $query
            ->selectRaw('browser, COUNT(*) as visits')
            ->groupBy('browser')
            ->orderByDesc('visits')
            ->limit($limit)
            ->get();
    }

    public static function topReferrers(int $limit = 10, ?int $days = null): Collection
    {
        $query = static::real()
            ->whereNotNull('referer')
            ->where('referer', '!=', '');

        if ($days !== null) {
            $query->lastDays($days);
        }

        return $query
            ->selectRaw('referer, COUNT(*) as visits')
            ->groupBy('referer')
            ->orderByDesc('visits')
            ->limit($limit)
            ->get();
    }

    /**
     * Direct (no referer) versus referred traffic.
     */
    public static function trafficSources(?int $days = null): array
    {
        $query = static::real();

        if ($days !== null) {
            $query->lastDays($days);
        }

        $rows = $query
            ->selectRaw("CASE WHEN referer IS NULL OR referer = '' THEN 'direct' ELSE 'referral' END as src, COUNT(*) as total")
            ->groupBy('src')
            ->pluck('total', 'src')
            ->toArray();

        return [
            'direct' => (int) ($rows['direct'] ?? 0),
            'referral' => (int) ($rows['referral'] ?? 0),
        ];
    }

    public static function hourlyToday(): Collection
    {
        return static::real()
            ->whereDate('created_at', today())
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as visits')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->keyBy('hour');
    }

    /**
     * Visits per hour-of-day across a window — far more useful than a single
     * day's numbers, which are usually empty on a low-traffic site.
     * Returns a 0..23 indexed array so the chart always has a full x-axis.
     */
    public static function hourlyProfile(int $days = 30): array
    {
        $rows = static::real()
            ->lastDays($days)
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as visits')
            ->groupBy('hour')
            ->pluck('visits', 'hour')
            ->toArray();

        $out = [];
        for ($h = 0; $h < 24; $h++) {
            $out[$h] = (int) ($rows[$h] ?? 0);
        }

        return $out;
    }

    /**
     * Daily trend padded so every day in the window has a row, including
     * zero-visit days — otherwise line charts show misleading gaps.
     */
    public static function dailyTrendPadded(int $days = 30): Collection
    {
        $rows = static::dailyTrend($days)->keyBy(fn ($r) => (string) $r->date);

        return collect(range($days - 1, 0))->map(function (int $back) use ($rows) {
            $date = now()->subDays($back)->toDateString();
            $row = $rows->get($date);

            return (object) [
                'date' => $date,
                'visits' => (int) ($row->visits ?? 0),
                'unique_visits' => (int) ($row->unique_visits ?? 0),
            ];
        });
    }
}
