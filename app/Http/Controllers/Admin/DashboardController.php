<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use App\Models\PageVisit;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourReview;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $paid = ['confirmed', 'completed'];
        $today = now()->startOfDay();
        $from30 = now()->subDays(29)->startOfDay();
        $from60 = now()->subDays(59)->startOfDay();

        // ── Headline cards (last 30 days vs the 30 before) ───────────────
        $pct = fn ($now, $prev) => $prev > 0 ? round((($now - $prev) / $prev) * 100, 1) : null;

        $bookings30 = Booking::where('created_at', '>=', $from30)->count();
        $bookingsPrev = Booking::whereBetween('created_at', [$from60, $from30])->count();

        $revenue30 = (float) Booking::whereIn('status', $paid)->where('created_at', '>=', $from30)->sum('total_price');
        $revenuePrev = (float) Booking::whereIn('status', $paid)->whereBetween('created_at', [$from60, $from30])->sum('total_price');

        $visitors30 = PageVisit::real()->where('created_at', '>=', $from30)->count();
        $visitorsPrev = PageVisit::real()->whereBetween('created_at', [$from60, $from30])->count();

        $cards = [
            'bookings' => ['value' => Booking::count(), 'change' => $pct($bookings30, $bookingsPrev), 'recent' => $bookings30],
            'visitors' => ['value' => $visitors30, 'change' => $pct($visitors30, $visitorsPrev)],
            'revenue' => ['value' => (float) Booking::whereIn('status', $paid)->sum('total_price'), 'change' => $pct($revenue30, $revenuePrev), 'recent' => $revenue30],
        ];

        $stats = [
            'total_tours' => Tour::count(),
            'active_tours' => Tour::where('is_active', true)->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'pending_enquiries' => Enquiry::where('status', 'pending')->count(),
            'pending_reviews' => TourReview::where('is_approved', false)->count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        // ── Revenue overview: weekly (7 days) and monthly (12 months) ────
        // Grouped in PHP so the query works on MySQL and SQLite alike.
        $paidRecent = Booking::whereIn('status', $paid)
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->get(['total_price', 'created_at']);

        $weekly = collect(range(6, 0))->map(function ($ago) use ($paidRecent) {
            $day = now()->subDays($ago);
            return [
                'label' => $day->locale('en')->isoFormat('ddd'),
                'full' => $day->locale('en')->isoFormat('D MMM'),
                'value' => round((float) $paidRecent->filter(fn ($b) => $b->created_at->isSameDay($day))->sum('total_price'), 2),
            ];
        })->values();

        $monthly = collect(range(11, 0))->map(function ($ago) use ($paidRecent) {
            $month = now()->startOfMonth()->subMonths($ago);
            return [
                'label' => $month->locale('en')->isoFormat('MMM'),
                'full' => $month->locale('en')->isoFormat('MMMM YYYY'),
                'value' => round((float) $paidRecent->filter(fn ($b) => $b->created_at->isSameMonth($month))->sum('total_price'), 2),
            ];
        })->values();

        // ── Top tours (donut): this month vs all time ────────────────────
        $topToursFor = function ($since = null) {
            $q = Booking::query()->where('status', '!=', 'cancelled');
            if ($since) {
                $q->where('created_at', '>=', $since);
            }
            $rows = $q->get(['tour_id', 'travelers_count'])->groupBy('tour_id')
                ->map(fn ($g, $tourId) => ['tour_id' => $tourId, 'bookings' => $g->count(), 'travelers' => (int) $g->sum('travelers_count')])
                ->sortByDesc('bookings')->values();
            $total = max($rows->sum('bookings'), 1);
            $titles = Tour::whereIn('id', $rows->pluck('tour_id'))->pluck('title', 'id');

            $top = $rows->take(4)->map(fn ($r) => [
                'title' => $titles[$r['tour_id']] ?? 'Deleted tour',
                'bookings' => $r['bookings'],
                'travelers' => $r['travelers'],
                'share' => round($r['bookings'] / $total * 100),
            ]);
            $rest = $rows->slice(4);
            if ($rest->isNotEmpty()) {
                $top->push([
                    'title' => 'Other tours',
                    'bookings' => $rest->sum('bookings'),
                    'travelers' => $rest->sum('travelers'),
                    'share' => round($rest->sum('bookings') / $total * 100),
                ]);
            }

            return $top->values();
        };
        $topTours = ['month' => $topToursFor($from30), 'all' => $topToursFor()];

        // ── Booking status breakdown ─────────────────────────────────────
        $statusCounts = Booking::select('status', DB::raw('COUNT(*) as count'))->groupBy('status')->pluck('count', 'status');

        // ── Calendar + upcoming trips ────────────────────────────────────
        $calendarDays = Booking::whereIn('status', ['pending', 'confirmed'])
            ->whereNotNull('preferred_date')
            ->whereBetween('preferred_date', [now()->subMonths(3)->startOfMonth(), now()->addMonths(9)->endOfMonth()])
            ->get(['preferred_date'])
            ->countBy(fn ($b) => $b->preferred_date->format('Y-m-d'));

        $upcomingTrips = Booking::with('tour.category')
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('preferred_date', '>=', $today)
            ->orderBy('preferred_date')
            ->take(4)
            ->get();

        $recentMessages = ContactMessage::latest()->take(4)->get();
        $recentBookings = Booking::with('tour')->latest()->take(6)->get();

        $featuredTours = Tour::with('category')
            ->withCount(['bookings' => fn ($q) => $q->where('status', '!=', 'cancelled')])
            ->where('is_active', true)
            ->orderByDesc('bookings_count')
            ->take(3)
            ->get();

        return view('admin.dashboard', compact(
            'cards', 'stats', 'weekly', 'monthly', 'topTours', 'statusCounts',
            'calendarDays', 'upcomingTrips', 'recentMessages', 'recentBookings', 'featuredTours'
        ));
    }

    public function analytics(Request $request)
    {
        // Whitelisted window so the ?range= param can never reach the query raw.
        $range = (int) $request->query('range', 30);
        $range = in_array($range, [7, 30, 90, 365], true) ? $range : 30;

        $from = now()->subDays($range - 1)->startOfDay();
        $prevFrom = now()->subDays(($range * 2) - 1)->startOfDay();
        $prevTo = $from->copy();

        // ── Traffic ──────────────────────────────────────────────────────
        $visitorStats = PageVisit::stats($range);
        $dailyTrend = PageVisit::dailyTrendPadded($range);
        $topPages = PageVisit::topPages(10, $range);
        $deviceBreakdown = PageVisit::deviceBreakdown($range);
        $browserBreakdown = PageVisit::browserBreakdown(6, $range);
        $topReferrers = PageVisit::topReferrers(8, $range);
        $trafficSources = PageVisit::trafficSources($range);
        $hourlyProfile = PageVisit::hourlyProfile($range);

        $prevVisits = PageVisit::real()->whereBetween('created_at', [$prevFrom, $prevTo])->count();
        $visitsChange = $prevVisits > 0
            ? round((($visitorStats['real_visits'] - $prevVisits) / $prevVisits) * 100, 1)
            : null;

        // ── Demand in the same window ────────────────────────────────────
        $bookingsInRange = Booking::where('created_at', '>=', $from)->count();
        $enquiriesInRange = Enquiry::where('created_at', '>=', $from)->count();
        $revenueInRange = (float) Booking::whereIn('status', ['confirmed', 'completed'])
            ->where('created_at', '>=', $from)
            ->sum('total_price');

        $prevBookings = Booking::whereBetween('created_at', [$prevFrom, $prevTo])->count();
        $bookingsChange = $prevBookings > 0
            ? round((($bookingsInRange - $prevBookings) / $prevBookings) * 100, 1)
            : null;

        $uniqueVisits = max($visitorStats['real_unique_visits'], 0);
        $conversionRate = $uniqueVisits > 0 ? round(($bookingsInRange / $uniqueVisits) * 100, 2) : 0.0;
        $enquiryRate = $uniqueVisits > 0 ? round(($enquiriesInRange / $uniqueVisits) * 100, 2) : 0.0;
        $avgBookingValue = $bookingsInRange > 0 ? round($revenueInRange / $bookingsInRange, 2) : 0.0;

        // ── Breakdowns ───────────────────────────────────────────────────
        $bookingsByStatus = Booking::where('created_at', '>=', $from)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $enquiriesByStatus = Enquiry::where('created_at', '>=', $from)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // Always 12 months so the revenue chart has a stable shape.
        $revenueByMonth = Booking::whereIn('status', ['confirmed', 'completed'])
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('SUM(total_price) as revenue'),
                DB::raw('COUNT(*) as bookings')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $topTours = Tour::withCount(['bookings' => fn ($q) => $q->where('created_at', '>=', $from)])
            ->withSum(
                ['bookings as revenue' => fn ($q) => $q->whereIn('status', ['confirmed', 'completed'])->where('created_at', '>=', $from)],
                'total_price'
            )
            ->with('category')
            ->orderByDesc('bookings_count')
            ->take(10)
            ->get();

        $categoryStats = TourCategory::withCount('tours')->orderByDesc('tours_count')->get();

        $newsletterTotal = NewsletterSubscriber::whereNull('unsubscribed_at')->count();
        $newsletterNew = NewsletterSubscriber::where('created_at', '>=', $from)->count();

        return view('admin.analytics', compact(
            'range', 'visitorStats', 'dailyTrend', 'topPages', 'deviceBreakdown',
            'browserBreakdown', 'topReferrers', 'trafficSources', 'hourlyProfile',
            'visitsChange', 'bookingsInRange', 'enquiriesInRange', 'revenueInRange',
            'bookingsChange', 'conversionRate', 'enquiryRate', 'avgBookingValue',
            'bookingsByStatus', 'enquiriesByStatus', 'revenueByMonth', 'topTours',
            'categoryStats', 'newsletterTotal', 'newsletterNew'
        ));
    }
}
