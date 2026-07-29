@extends('layouts.admin')

@section('title', 'Analytics')
@section('page-title', 'Analytics')

@section('content')
<div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Visits (30 days)</div>
        <div class="text-2xl font-bold text-slate-800">{{ number_format($visitorStats['real_visits']) }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Unique Visitors</div>
        <div class="text-2xl font-bold text-slate-800">{{ number_format($visitorStats['real_unique_visits']) }}</div>
    </div>
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">This week vs. last</div>
        <div class="text-2xl font-bold {{ $weeklyChange >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
            {{ $weeklyChange >= 0 ? '+' : '' }}{{ $weeklyChange }}%
        </div>
    </div>
    <div class="rounded-xl bg-white p-4 shadow-sm">
        <div class="text-xs font-medium text-slate-500">Bot hits</div>
        <div class="text-2xl font-bold text-slate-800">{{ number_format($visitorStats['bot_visits']) }}</div>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-sm font-bold text-slate-700">Visits per day (30 days)</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs uppercase text-slate-400"><th class="py-1">Date</th><th>Visits</th><th>Unique</th></tr></thead>
                <tbody>
                @forelse ($dailyTrend30 as $day)
                    <tr class="border-b border-slate-50"><td class="py-1">{{ $day->date }}</td><td>{{ $day->visits }}</td><td>{{ $day->unique_visits }}</td></tr>
                @empty
                    <tr><td colspan="3" class="py-4 text-center text-slate-400">No data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-sm font-bold text-slate-700">Top pages</h2>
        <table class="w-full text-sm">
            <thead><tr class="text-left text-xs uppercase text-slate-400"><th class="py-1">Path</th><th>Visits</th></tr></thead>
            <tbody>
            @forelse ($topPages as $page)
                <tr class="border-b border-slate-50"><td class="max-w-[220px] truncate py-1">{{ $page->path }}</td><td>{{ $page->visits }}</td></tr>
            @empty
                <tr><td colspan="2" class="py-4 text-center text-slate-400">No data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-sm font-bold text-slate-700">Devices</h2>
        <ul class="space-y-2 text-sm">
            <li class="flex justify-between"><span><i class="fa-solid fa-desktop mr-2 text-slate-400"></i>Desktop</span><span class="font-semibold">{{ $deviceBreakdown['desktop'] }}</span></li>
            <li class="flex justify-between"><span><i class="fa-solid fa-mobile-screen mr-2 text-slate-400"></i>Mobile</span><span class="font-semibold">{{ $deviceBreakdown['mobile'] }}</span></li>
            <li class="flex justify-between"><span><i class="fa-solid fa-tablet-screen-button mr-2 text-slate-400"></i>Tablet</span><span class="font-semibold">{{ $deviceBreakdown['tablet'] }}</span></li>
        </ul>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-sm font-bold text-slate-700">Top referrers</h2>
        <ul class="space-y-2 text-sm">
            @forelse ($topReferrers as $ref)
                <li class="flex justify-between"><span class="max-w-[160px] truncate">{{ $ref->referer }}</span><span class="font-semibold">{{ $ref->visits }}</span></li>
            @empty
                <li class="text-slate-400">No data.</li>
            @endforelse
        </ul>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-3 text-sm font-bold text-slate-700">Bookings by status</h2>
        <ul class="space-y-2 text-sm">
            @forelse ($bookingsByStatus as $status => $count)
                <li class="flex justify-between"><span>@include('admin.partials.status-badge', ['status' => $status])</span><span class="font-semibold">{{ $count }}</span></li>
            @empty
                <li class="text-slate-400">No data.</li>
            @endforelse
        </ul>
    </div>
</div>

<div class="mt-6 rounded-xl bg-white p-5 shadow-sm">
    <h2 class="mb-3 text-sm font-bold text-slate-700">Top tours</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400"><th class="py-2">Tour</th><th>Category</th><th>Bookings</th></tr></thead>
            <tbody>
            @foreach ($topTours as $tour)
                <tr class="border-b border-slate-50"><td class="py-2">{{ $tour->title }}</td><td>{{ $tour->category?->name }}</td><td>{{ $tour->bookings_count }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
