<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\PageVisit;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourReview;
use App\Models\User;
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

    public function analytics()
    {
        $bookingsByStatus = Booking::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $revenueByMonth = Booking::whereIn('status', ['confirmed', 'completed'])
            ->where('created_at', '>=', now()->subYear())
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('SUM(total_price) as revenue'), DB::raw('COUNT(*) as bookings'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $topTours = Tour::withCount('bookings')
            ->with('category')
            ->orderByDesc('bookings_count')
            ->take(10)
            ->get();

        $categoryStats = TourCategory::withCount('tours')->get();

        $visitorStats = PageVisit::stats();
        $topPages = PageVisit::topPages(10);
        $dailyTrend30 = PageVisit::dailyTrend(30);
        $deviceBreakdown = PageVisit::deviceBreakdown();
        $topReferrers = PageVisit::topReferrers(8);
        $hourlyToday = PageVisit::hourlyToday();

        $thisWeekVisits = PageVisit::real()->where('created_at', '>=', now()->startOfWeek())->count();
        $lastWeekVisits = PageVisit::real()
            ->where('created_at', '>=', now()->subWeek()->startOfWeek())
            ->where('created_at', '<', now()->startOfWeek())
            ->count();

        $weeklyChange = $lastWeekVisits > 0
            ? round((($thisWeekVisits - $lastWeekVisits) / $lastWeekVisits) * 100, 1)
            : 0;

        return view('admin.analytics', compact(
            'bookingsByStatus', 'revenueByMonth', 'topTours', 'categoryStats',
            'visitorStats', 'topPages', 'dailyTrend30', 'deviceBreakdown',
            'topReferrers', 'hourlyToday', 'thisWeekVisits', 'lastWeekVisits', 'weeklyChange'
        ));
    }
}
