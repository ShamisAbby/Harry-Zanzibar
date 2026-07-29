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
        $stats = [
            'total_tours' => Tour::count(),
            'active_tours' => Tour::where('is_active', true)->count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'total_revenue' => Booking::whereIn('status', ['confirmed', 'completed'])->sum('total_price'),
            'pending_enquiries' => Enquiry::where('status', 'pending')->count(),
            'pending_reviews' => TourReview::where('is_approved', false)->count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
            'total_users' => User::count(),
            'categories' => TourCategory::count(),
        ];

        $visitorStats = PageVisit::periodStats();
        $visitTrend = PageVisit::dailyTrend(14);
        $topPagesQuick = PageVisit::topPages(6, 30);

        $recentBookings = Booking::with('tour')->latest()->take(8)->get();
        $recentEnquiries = Enquiry::with('tour')->latest()->take(5)->get();

        $recentReviews = TourReview::with('tour')
            ->where('is_approved', false)
            ->latest()
            ->take(5)
            ->get();

        $revenueByMonth = Booking::whereIn('status', ['confirmed', 'completed'])
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('SUM(total_price) as revenue'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $topTours = Tour::withCount('bookings')
            ->orderByDesc('bookings_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'visitorStats', 'visitTrend', 'topPagesQuick', 'recentBookings',
            'recentEnquiries', 'recentReviews', 'revenueByMonth', 'topTours'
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
