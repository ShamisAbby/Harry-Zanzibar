@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
    /* Dashboard grid — hand-written so it doesn't depend on which Tailwind
       utilities happen to be in the compiled stylesheet. */
    .db-shell { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
    .db-main  { display: grid; gap: 1.5rem; min-width: 0; }
    .db-side  { display: grid; gap: 1.5rem; align-content: start; min-width: 0; }
    .db-stats { display: grid; grid-template-columns: 1fr; gap: 1.25rem; }
    .db-row   { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
    .db-tours { display: grid; grid-template-columns: 1fr; gap: 1rem; }
    @media (min-width: 640px)  { .db-stats { grid-template-columns: repeat(3, 1fr); } .db-tours { grid-template-columns: repeat(3, 1fr); } }
    @media (min-width: 1024px) { .db-row { grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); } .db-row.db-row-b { grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); } }
    .db-row > *, .db-main > *, .db-side > * { min-width: 0; }
    @media (min-width: 1280px) { .db-shell { grid-template-columns: minmax(0, 1fr) 21rem; } }

    .db-card { background: #fff; border: 1px solid var(--zw-line); border-radius: 1.1rem; padding: 1.35rem 1.5rem; }
    .db-card-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; margin-bottom: 1.1rem; }
    .db-card-title { font-size: 1rem; font-weight: 700; color: var(--zw-ink); }
    .db-link { font-size: .78rem; font-weight: 600; color: var(--zw-blue); text-decoration: none; }
    .db-link:hover { text-decoration: underline; }

    /* Stat cards */
    .db-stat { display: flex; align-items: center; gap: 1rem; padding: 1.15rem 1.25rem; border-radius: 1.1rem; background: #fff; border: 1px solid var(--zw-line); box-shadow: 0 1px 2px rgba(15,23,42,.03); }
    .db-stat-icon { display: flex; align-items: center; justify-content: center; flex: none; width: 3.1rem; height: 3.1rem;
                    border-radius: .85rem; background: var(--zw-blue-soft); color: var(--zw-blue); font-size: 1.25rem; }
    .db-stat-label { font-size: .8rem; color: #64748b; margin-bottom: .2rem; }
    .db-stat-value { font-size: 1.65rem; font-weight: 800; color: var(--zw-ink); line-height: 1.05; letter-spacing: -.02em; }
    .db-chip { margin-left: auto; align-self: flex-end; padding: .2rem .5rem; border-radius: .45rem; font-size: .72rem; font-weight: 700; background: #f1f5f9; color: #334155; white-space: nowrap; }
    .db-chip.is-down { background: #fde2e2; color: #dc2626; }
    .db-chip.is-up   { background: #dcfce7; color: #16a34a; }

    /* Segmented / pill toggles */
    .db-pill { display: inline-flex; padding: .2rem; border-radius: .6rem; background: var(--zw-blue-soft); }
    .db-pill button { border: 0; background: transparent; padding: .35rem .75rem; border-radius: .45rem; font-size: .75rem; font-weight: 600; color: #64748b; cursor: pointer; }
    .db-pill button.is-on { background: var(--zw-blue); color: #fff; }

    /* Donut legend */
    .db-legend-row { display: flex; gap: .65rem; padding: .4rem 0; }
    .db-legend-dot { flex: none; width: .7rem; height: .7rem; margin-top: .3rem; border-radius: .2rem; }
    .db-legend-title { font-size: .85rem; font-weight: 600; color: var(--zw-ink); line-height: 1.25; }
    .db-legend-sub { font-size: .72rem; color: var(--zw-muted); }

    /* Booking status bar */
    .db-bar { display: flex; height: .8rem; border-radius: 9999px; overflow: hidden; background: var(--zw-blue-soft); }
    .db-bar span { display: block; height: 100%; }
    .db-key { display: inline-flex; align-items: center; gap: .4rem; font-size: .8rem; color: #64748b; }
    .db-key i { width: .65rem; height: .65rem; border-radius: .2rem; display: inline-block; }
    .db-key b { color: var(--zw-ink); }

    /* Messages */
    .db-msg { display: flex; gap: .75rem; padding: .7rem 0; text-decoration: none; border-bottom: 1px solid var(--zw-line); }
    .db-msg:last-child { border-bottom: 0; }
    .db-msg-ava { display: flex; align-items: center; justify-content: center; flex: none; width: 2.4rem; height: 2.4rem;
                  border-radius: 9999px; background: var(--zw-blue-soft); color: var(--zw-blue); font-weight: 700; font-size: .85rem; }
    .db-msg-name { font-size: .85rem; font-weight: 700; color: var(--zw-ink); }
    .db-msg-time { font-size: .7rem; color: var(--zw-blue); white-space: nowrap; }
    .db-msg-text { font-size: .76rem; color: var(--zw-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .db-new { flex: none; width: .5rem; height: .5rem; border-radius: 9999px; background: var(--zw-blue); margin-top: .35rem; }

    /* Tour cards */
    .db-tour { border: 1px solid var(--zw-line); border-radius: 1rem; overflow: hidden; background: #fff; text-decoration: none; transition: transform .15s ease, box-shadow .15s ease; }
    .db-tour:hover { transform: translateY(-2px); box-shadow: 0 10px 24px -14px rgba(15,23,42,.35); }
    .db-tour img { width: 100%; height: 8.5rem; object-fit: cover; display: block; }
    .db-tag { display: inline-block; padding: .15rem .5rem; border-radius: .4rem; background: var(--zw-blue-soft); color: var(--zw-blue-dark); font-size: .68rem; font-weight: 600; }

    /* Calendar */
    .db-cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); row-gap: .35rem; text-align: center; }
    .db-cal-dow { font-size: .7rem; color: var(--zw-muted); padding-bottom: .35rem; }
    .db-cal-day { position: relative; margin: 0 auto; width: 2.15rem; height: 2.15rem; line-height: 2.15rem; border-radius: .6rem; font-size: .85rem; color: #334155; }
    .db-cal-day.is-out { color: #c3ccd8; }
    .db-cal-day.has-trip { background: var(--zw-blue-soft); color: var(--zw-blue-dark); font-weight: 700; cursor: default; }
    .db-cal-day.is-today { background: var(--zw-blue); color: #fff; font-weight: 700; }
    .db-cal-day.has-trip::after { content: ''; position: absolute; left: 50%; bottom: .2rem; width: .25rem; height: .25rem; margin-left: -.125rem; border-radius: 9999px; background: currentColor; }
    .db-nav-btn { display: inline-flex; align-items: center; justify-content: center; width: 2rem; height: 2rem; border-radius: .55rem; border: 1px solid var(--zw-line); background: #fff; color: #475569; font-size: .75rem; cursor: pointer; }
    .db-nav-btn:hover { border-color: var(--zw-blue); color: var(--zw-blue); }

    /* Upcoming trips */
    .db-trip { display: flex; gap: .85rem; padding: .7rem; border-radius: .95rem; text-decoration: none; transition: background-color .15s ease; }
    .db-trip:hover { background: var(--zw-blue-soft); }
    .db-trip img { flex: none; width: 4.6rem; height: 4.6rem; border-radius: .8rem; object-fit: cover; }
    .db-trip-title { font-size: .92rem; font-weight: 700; color: var(--zw-ink); line-height: 1.25; margin: .25rem 0; }
    .db-trip-meta { display: flex; flex-wrap: wrap; gap: .3rem .75rem; font-size: .72rem; color: var(--zw-muted); }

    .db-add { display: inline-flex; align-items: center; justify-content: center; width: 2.1rem; height: 2.1rem; border-radius: .6rem; background: var(--zw-blue); color: #fff; text-decoration: none; }
    .db-add:hover { background: var(--zw-blue-dark); }
    .db-empty { padding: 1.5rem 0; text-align: center; font-size: .82rem; color: var(--zw-muted); }

    /* Dark theme */
    [data-theme="dark"] .db-card, [data-theme="dark"] .db-tour, [data-theme="dark"] .db-nav-btn { background: #131c2e; }
    [data-theme="dark"] .db-stat { background: #131c2e; }
    [data-theme="dark"] .db-stat-icon, [data-theme="dark"] .db-chip { background: #14263f; color: #cbd5e1; }
    [data-theme="dark"] .db-stat-icon { color: #7cc4ff; }
    [data-theme="dark"] .db-chip.is-down { background: #3b1620; color: #fca5a5; }
    [data-theme="dark"] .db-chip.is-up { background: #10301f; color: #4ade80; }
    [data-theme="dark"] .db-cal-day { color: #cbd5e1; }
    [data-theme="dark"] .db-cal-day.is-out { color: #3b4a60; }
    [data-theme="dark"] .db-cal-day.has-trip { color: #9fd2ff; }
    [data-theme="dark"] .db-cal-day.is-today { color: #fff; }
    [data-theme="dark"] .db-tag { color: #9fd2ff; }
</style>
@endpush

@section('content')
@php
    $money = fn ($v) => '€'.number_format((float) $v, 0, ',', '.');
    $chip = function ($change) {
        if ($change === null) return '';
        $cls = $change < 0 ? 'is-down' : 'is-up';
        return '<span class="db-chip '.$cls.'">'.($change > 0 ? '+' : '').number_format($change, 1).'%</span>';
    };
    $statusColors = ['confirmed' => '#3b9df3', 'completed' => '#1f7fd6', 'pending' => '#9fd2ff', 'cancelled' => '#e2ecf7'];
    $statusTotal = max(array_sum(array_map(fn ($s) => (int) ($statusCounts[$s] ?? 0), array_keys($statusColors))), 1);
    $placeholder = asset('images/placeholder-tour.jpg');
@endphp

<div class="db-shell">
    {{-- ═══════════════ MAIN COLUMN ═══════════════ --}}
    <div class="db-main">

        {{-- Stat cards --}}
        <div class="db-stats">
            <div class="db-stat">
                <div class="db-stat-icon"><i class="fa-regular fa-calendar-check"></i></div>
                <div class="min-w-0">
                    <div class="db-stat-label">Total Bookings</div>
                    <div class="db-stat-value">{{ number_format($cards['bookings']['value'], 0, ',', '.') }}</div>
                </div>
                {!! $chip($cards['bookings']['change']) !!}
            </div>
            <div class="db-stat">
                <div class="db-stat-icon"><i class="fa-regular fa-user"></i></div>
                <div class="min-w-0">
                    <div class="db-stat-label">Visitors (30 days)</div>
                    <div class="db-stat-value">{{ number_format($cards['visitors']['value'], 0, ',', '.') }}</div>
                </div>
                {!! $chip($cards['visitors']['change']) !!}
            </div>
            <div class="db-stat">
                <div class="db-stat-icon"><i class="fa-solid fa-euro-sign"></i></div>
                <div class="min-w-0">
                    <div class="db-stat-label">Total Earnings</div>
                    <div class="db-stat-value">{{ $money($cards['revenue']['value']) }}</div>
                </div>
                {!! $chip($cards['revenue']['change']) !!}
            </div>
        </div>

        {{-- Revenue + Top tours --}}
        <div class="db-row">
            <div class="db-card">
                <div class="db-card-head">
                    <h3 class="db-card-title">Revenue Overview</h3>
                    <div class="db-pill" id="revRange">
                        <button type="button" class="is-on" data-range="weekly">Weekly</button>
                        <button type="button" data-range="monthly">Monthly</button>
                    </div>
                </div>
                <div style="position:relative; height:240px;"><canvas id="revenueChart"></canvas></div>
            </div>

            <div class="db-card">
                <div class="db-card-head">
                    <h3 class="db-card-title">Top Tours</h3>
                    <div class="db-pill" id="topRange">
                        <button type="button" class="is-on" data-range="month">30 days</button>
                        <button type="button" data-range="all">All time</button>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-5">
                    <div style="position:relative; width:150px; height:150px; flex:none; margin:0 auto;">
                        <canvas id="topToursChart"></canvas>
                        <div id="topToursEmpty" class="db-empty" style="position:absolute; inset:0; display:none; align-items:center; justify-content:center;">No bookings</div>
                    </div>
                    <div id="topToursLegend" class="min-w-0 flex-1"></div>
                </div>
            </div>
        </div>

        {{-- Booking status + Messages --}}
        <div class="db-row db-row-b">
            <div class="db-card" style="display:flex; flex-direction:column; justify-content:center;">
                <div class="flex flex-wrap items-center gap-5">
                    <div class="flex items-center gap-3.5">
                        <div class="db-stat-icon" style="background:var(--zw-blue-soft);"><i class="fa-solid fa-plane-departure"></i></div>
                        <div>
                            <div class="db-stat-label">Bookings by status</div>
                            <div class="db-stat-value">{{ number_format(array_sum($statusCounts->all()), 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="min-w-[220px] flex-1">
                        <div class="db-bar mb-3">
                            @foreach ($statusColors as $status => $color)
                                @php $n = (int) ($statusCounts[$status] ?? 0); @endphp
                                @if ($n > 0)<span style="width:{{ $n / $statusTotal * 100 }}%; background:{{ $color }};" title="{{ ucfirst($status) }}: {{ $n }}"></span>@endif
                            @endforeach
                        </div>
                        <div class="flex flex-wrap gap-x-5 gap-y-1.5">
                            @foreach ($statusColors as $status => $color)
                                <a href="{{ route('admin.bookings.index', ['status' => $status]) }}" class="db-key" style="text-decoration:none;">
                                    <i style="background:{{ $color }}; {{ $status === 'cancelled' ? 'border:1px solid #c9d7e6;' : '' }}"></i>{{ ucfirst($status) }} <b>{{ (int) ($statusCounts[$status] ?? 0) }}</b>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="mt-5 grid grid-cols-3 gap-3 border-t pt-4" style="border-color:var(--zw-line);">
                    <a href="{{ route('admin.enquiries.index') }}" class="text-center" style="text-decoration:none;">
                        <div class="text-lg font-extrabold text-slate-800">{{ $stats['pending_enquiries'] }}</div>
                        <div class="text-xs text-slate-400">Open enquiries</div>
                    </a>
                    <a href="{{ route('admin.reviews.index') }}" class="text-center" style="text-decoration:none;">
                        <div class="text-lg font-extrabold text-slate-800">{{ $stats['pending_reviews'] }}</div>
                        <div class="text-xs text-slate-400">Reviews to approve</div>
                    </a>
                    <a href="{{ route('admin.tours.index') }}" class="text-center" style="text-decoration:none;">
                        <div class="text-lg font-extrabold text-slate-800">{{ $stats['active_tours'] }}<span class="text-sm font-semibold text-slate-400">/{{ $stats['total_tours'] }}</span></div>
                        <div class="text-xs text-slate-400">Active tours</div>
                    </a>
                </div>
            </div>

            <div class="db-card">
                <div class="db-card-head" style="margin-bottom:.4rem;">
                    <h3 class="db-card-title">Messages</h3>
                    <a href="{{ route('admin.messages.index') }}" class="db-link">View all</a>
                </div>
                @forelse ($recentMessages as $msg)
                    <a href="{{ route('admin.messages.show', $msg) }}" class="db-msg">
                        <div class="db-msg-ava">{{ strtoupper(mb_substr($msg->name, 0, 1)) }}</div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="db-msg-name truncate">{{ $msg->name }}</span>
                                <span class="db-msg-time">{{ $msg->created_at->locale('en')->diffForHumans(null, true) }}</span>
                            </div>
                            <div class="db-msg-text">{{ $msg->message }}</div>
                        </div>
                        @unless ($msg->is_read)<span class="db-new" title="Unread"></span>@endunless
                    </a>
                @empty
                    <div class="db-empty">No messages yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Top tour packages --}}
        <div class="db-card">
            <div class="db-card-head">
                <h3 class="db-card-title">Most Booked Tours</h3>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.tours.create') }}" class="db-link"><i class="fa-solid fa-plus text-[10px]"></i> Add tour</a>
                    <a href="{{ route('admin.tours.index') }}" class="rounded-lg border px-3 py-1.5 text-xs font-semibold text-slate-600" style="border-color:var(--zw-line); text-decoration:none;">View All</a>
                </div>
            </div>
            <div class="db-tours">
                @forelse ($featuredTours as $tour)
                    <a href="{{ route('admin.tours.edit', $tour) }}" class="db-tour">
                        <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" loading="lazy" onerror="this.src='{{ $placeholder }}'">
                        <div class="p-3.5">
                            @if ($tour->category)<span class="db-tag">{{ $tour->category->name }}</span>@endif
                            <div class="mt-1.5 truncate text-sm font-bold text-slate-800">{{ $tour->title }}</div>
                            <div class="mt-1 flex items-center justify-between text-xs text-slate-400">
                                <span><i class="fa-regular fa-clock mr-1"></i>{{ $tour->duration_label ?: '—' }}</span>
                                <span class="font-semibold" style="color:var(--zw-blue);">{{ $tour->bookings_count }} bookings</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="db-empty">No active tours yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Recent bookings --}}
        <div class="db-card" style="padding:0;">
            <div class="db-card-head" style="padding:1.35rem 1.5rem 0;">
                <h3 class="db-card-title">Recent Bookings</h3>
                <a href="{{ route('admin.bookings.index') }}" class="db-link">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left">
                            <th class="px-6 py-3">Reference</th><th class="px-3 py-3">Customer</th><th class="px-3 py-3">Tour</th><th class="px-3 py-3">Date</th><th class="px-3 py-3 text-right">Amount</th><th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBookings as $booking)
                            <tr class="border-t" style="border-color:var(--zw-line);">
                                <td class="px-6 py-3"><a href="{{ route('admin.bookings.show', $booking) }}" class="font-semibold" style="color:var(--zw-blue);">{{ $booking->reference }}</a></td>
                                <td class="px-3 py-3 text-slate-700">{{ $booking->customer_name }}</td>
                                <td class="max-w-[200px] truncate px-3 py-3 text-slate-500">{{ $booking->tour?->title ?? '—' }}</td>
                                <td class="whitespace-nowrap px-3 py-3 text-slate-500">{{ $booking->preferred_date?->locale('en')->isoFormat('D MMM YYYY') ?? '—' }}</td>
                                <td class="px-3 py-3 text-right font-semibold text-slate-700">{{ $booking->total_price ? $money($booking->total_price) : '—' }}</td>
                                <td class="px-6 py-3">@include('admin.partials.status-badge', ['status' => $booking->status])</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="db-empty">No bookings yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ═══════════════ RIGHT COLUMN ═══════════════ --}}
    <aside class="db-side">
        <div class="db-card">
            <div class="db-card-head">
                <h3 class="db-card-title" id="calTitle"></h3>
                <div class="flex gap-1.5">
                    <button type="button" class="db-nav-btn" id="calPrev" aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></button>
                    <button type="button" class="db-nav-btn" id="calNext" aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>
            <div class="db-cal-grid" id="calGrid"></div>
            <div class="mt-3 flex items-center gap-4 text-[11px] text-slate-400">
                <span class="inline-flex items-center gap-1.5"><span style="width:.65rem;height:.65rem;border-radius:.2rem;background:var(--zw-blue);display:inline-block;"></span>Today</span>
                <span class="inline-flex items-center gap-1.5"><span style="width:.65rem;height:.65rem;border-radius:.2rem;background:var(--zw-blue-soft);border:1px solid var(--zw-blue-mid);display:inline-block;"></span>Tour booked</span>
            </div>
        </div>

        <div class="db-card">
            <div class="db-card-head" style="margin-bottom:.5rem;">
                <h3 class="db-card-title">Upcoming Trips</h3>
                <a href="{{ route('admin.bookings.index') }}" class="db-add" title="All bookings"><i class="fa-solid fa-arrow-right text-xs"></i></a>
            </div>
            @forelse ($upcomingTrips as $trip)
                <a href="{{ route('admin.bookings.show', $trip) }}" class="db-trip">
                    <img src="{{ $trip->tour?->featured_image_url ?? $placeholder }}" alt="" loading="lazy" onerror="this.src='{{ $placeholder }}'">
                    <div class="min-w-0">
                        <span class="db-tag">{{ $trip->tour?->category?->name ?? 'Tour' }}</span>
                        <div class="db-trip-title truncate">{{ $trip->tour?->title ?? 'Tour removed' }}</div>
                        <div class="db-trip-meta">
                            <span><i class="fa-regular fa-user mr-1"></i>{{ $trip->customer_name }}{{ $trip->travelers_count > 1 ? ' +'.($trip->travelers_count - 1) : '' }}</span>
                            <span><i class="fa-regular fa-calendar mr-1"></i>{{ $trip->preferred_date->locale('en')->isoFormat('D MMM') }}</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="db-empty">No upcoming trips scheduled.</div>
            @endforelse
        </div>
    </aside>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const BLUE = '#3b9df3', BLUE_DARK = '#1f7fd6';
    const DONUT = ['#1f7fd6', '#3b9df3', '#7cc4ff', '#bfe0fd', '#e2ecf7'];
    const dark = () => document.documentElement.getAttribute('data-theme') === 'dark';
    const grid = () => (dark() ? 'rgba(148,163,184,.14)' : '#edf2f8');
    const tick = () => (dark() ? '#8796ab' : '#94a3b8');
    const eur = v => '€' + Number(v).toLocaleString('de-DE', { maximumFractionDigits: 0 });
    const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    // ── Revenue line ───────────────────────────────────────────────────
    const revenue = { weekly: @json($weekly), monthly: @json($monthly) };
    const ctx = document.getElementById('revenueChart');
    const fill = (() => {
        const g = ctx.getContext('2d').createLinearGradient(0, 0, 0, 240);
        g.addColorStop(0, 'rgba(59,157,243,.22)'); g.addColorStop(1, 'rgba(59,157,243,0)');
        return g;
    })();
    const revChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: revenue.weekly.map(d => d.label),
            datasets: [{
                data: revenue.weekly.map(d => d.value),
                borderColor: BLUE, backgroundColor: fill, fill: true, tension: .42, borderWidth: 2.5,
                pointRadius: 0, pointHoverRadius: 6, pointHoverBackgroundColor: BLUE, pointHoverBorderColor: '#fff', pointHoverBorderWidth: 3,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#fff', titleColor: '#64748b', bodyColor: '#0f172a', borderColor: '#e6eef7', borderWidth: 1,
                    padding: 10, displayColors: false, bodyFont: { weight: '700', size: 14 },
                    callbacks: {
                        title: items => (revChart.$range === 'monthly' ? revenue.monthly : revenue.weekly)[items[0].dataIndex].full,
                        label: c => eur(c.raw),
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, border: { display: false }, grid: { color: grid() }, ticks: { color: tick(), callback: v => eur(v), maxTicksLimit: 5 } },
                x: { grid: { display: false }, border: { display: false }, ticks: { color: tick() } }
            }
        }
    });
    revChart.$range = 'weekly';

    // ── Top tours donut ────────────────────────────────────────────────
    const topTours = @json($topTours);
    const donut = new Chart(document.getElementById('topToursChart'), {
        type: 'doughnut',
        data: { labels: [], datasets: [{ data: [], backgroundColor: DONUT, borderWidth: 0, hoverOffset: 4 }] },
        options: { cutout: '62%', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false },
            tooltip: { callbacks: { label: c => ' ' + c.label + ': ' + c.raw + ' bookings' } } } }
    });
    function renderTop(range) {
        const rows = topTours[range] || [];
        donut.data.labels = rows.map(r => r.title);
        donut.data.datasets[0].data = rows.map(r => r.bookings);
        donut.update();
        document.getElementById('topToursEmpty').style.display = rows.length ? 'none' : 'flex';
        document.getElementById('topToursLegend').innerHTML = rows.length ? rows.map((r, i) => `
            <div class="db-legend-row">
                <span class="db-legend-dot" style="background:${DONUT[i]};${i === 4 ? 'border:1px solid #c9d7e6;' : ''}"></span>
                <div class="min-w-0">
                    <div class="db-legend-title truncate">${esc(r.title)} (${r.share}%)</div>
                    <div class="db-legend-sub">${r.bookings} bookings · ${r.travelers} travellers</div>
                </div>
            </div>`).join('') : '<div class="db-empty">No bookings in this period.</div>';
    }
    renderTop('month');

    // Pill toggles
    function pills(id, cb) {
        const wrap = document.getElementById(id);
        wrap.addEventListener('click', e => {
            const btn = e.target.closest('button'); if (!btn) return;
            wrap.querySelectorAll('button').forEach(b => b.classList.toggle('is-on', b === btn));
            cb(btn.dataset.range);
        });
    }
    pills('revRange', range => {
        revChart.$range = range;
        revChart.data.labels = revenue[range].map(d => d.label);
        revChart.data.datasets[0].data = revenue[range].map(d => d.value);
        revChart.update();
    });
    pills('topRange', renderTop);

    // ── Calendar ───────────────────────────────────────────────────────
    const tripDays = @json($calendarDays);
    const today = new Date(); today.setHours(0, 0, 0, 0);
    let view = new Date(today.getFullYear(), today.getMonth(), 1);
    const pad = n => String(n).padStart(2, '0');
    const key = d => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;

    function renderCal() {
        document.getElementById('calTitle').textContent = view.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' });
        const first = new Date(view.getFullYear(), view.getMonth(), 1);
        const start = new Date(first); start.setDate(1 - ((first.getDay() + 6) % 7)); // Monday first
        let html = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'].map(d => `<div class="db-cal-dow">${d}</div>`).join('');
        for (let i = 0; i < 42; i++) {
            const d = new Date(start); d.setDate(start.getDate() + i);
            const k = key(d), n = tripDays[k] || 0;
            const cls = ['db-cal-day'];
            if (d.getMonth() !== view.getMonth()) cls.push('is-out');
            if (n) cls.push('has-trip');
            if (d.getTime() === today.getTime()) cls.push('is-today');
            html += `<div><div class="${cls.join(' ')}"${n ? ` title="${n} trip${n > 1 ? 's' : ''} booked"` : ''}>${d.getDate()}</div></div>`;
        }
        document.getElementById('calGrid').innerHTML = html;
    }
    document.getElementById('calPrev').addEventListener('click', () => { view.setMonth(view.getMonth() - 1); renderCal(); });
    document.getElementById('calNext').addEventListener('click', () => { view.setMonth(view.getMonth() + 1); renderCal(); });
    renderCal();

    // Repaint chart axes when the theme flips
    document.getElementById('zw-theme-toggle')?.addEventListener('click', () => setTimeout(() => {
        revChart.options.scales.y.grid.color = grid();
        revChart.options.scales.y.ticks.color = tick();
        revChart.options.scales.x.ticks.color = tick();
        revChart.update('none');
    }, 0));
})();
</script>
@endpush
