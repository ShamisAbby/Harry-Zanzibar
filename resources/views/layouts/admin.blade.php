{{-- The admin panel is English-only; the public site stays German. Carbon
     dates below use ->locale('en') explicitly rather than switching the
     global APP_LOCALE, which the frontend still needs set to 'de'. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | {{ \App\Models\Setting::get('site_name', 'Harry Zanzibar') }} Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css'])

    {{-- Brand colors sourced server-side from the cached Setting store, exposed
         as CSS custom properties the whole admin panel (and, per the frontend
         engineer's build, the public site) reads from. Matched to the sister
         site "Safari Mit Harry": deep green / gold / near-black. --}}
    <style>
        :root {
            /* -base holds the raw brand value; the themed alias is what views
               consume, so dark mode can lighten it in one place. */
            --zw-primary-base: {{ \App\Models\Setting::get('color_primary', '#1F4D3A') }};
            --zanzibar-primary: var(--zw-primary-base);
            --zanzibar-secondary: {{ \App\Models\Setting::get('color_secondary', '#D4A017') }};
            --zanzibar-accent: {{ \App\Models\Setting::get('color_accent', '#1A1A1A') }};
        }

        /* The brand green is very dark and disappears against a dark surface.
           Lightening the alias fixes every consumer at once — including the
           inline `style="color:var(--zanzibar-primary)"` usages that class
           based overrides cannot reach. The sidebar keeps using --zanzibar-
           accent, so it stays dark in both themes. */
        [data-theme="dark"] {
            --zanzibar-primary: color-mix(in srgb, var(--zw-primary-base) 42%, white);
        }

        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        .font-admin-heading { font-family: 'Poppins', sans-serif; }

        @keyframes toast-in { from { opacity: 0; transform: translateX(40px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes toast-out { from { opacity: 1; } to { opacity: 0; transform: translateX(40px); } }
        .toast-anim-in { animation: toast-in .3s ease forwards; }
        .toast-anim-out { animation: toast-out .25s ease forwards; }

        /* ── Shared surface class so panels theme correctly even where a
              view previously used an inline white background. ───────── */
        .zw-surface { background: #fff; }

        /* ── Visitor stat cards. These live as classes rather than inline
              styles specifically so the dark theme can recolour them —
              an inline `color:` would otherwise win over theme CSS. ─── */
        .zw-stat-card  { position: relative; overflow: hidden; border-radius: 12px;
                         padding: 20px 22px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        .zw-stat-pill  { position: absolute; top: 12px; right: 16px; padding: 3px 10px;
                         border-radius: 50px; font-size: 11px; font-weight: 700; letter-spacing: 1px; }
        .zw-stat-value { font-size: 32px; font-weight: 700; line-height: 1; margin-bottom: 6px; color: #1a1a1a; }
        .zw-stat-label { font-size: 12px; font-weight: 500; color: #64748b; }
        .zw-stat-foot  { display: flex; align-items: center; gap: 6px;
                         margin-top: 10px; padding-top: 10px; border-top: 1px solid #f1f5f9; }
        .zw-stat-sub   { font-size: 12px; color: #64748b; }

        /* ── TOPBAR ICON BUTTONS (bell + theme toggle) ───────────────── */
        .zw-icon-btn { position: relative; display: inline-flex; align-items: center; justify-content: center;
                       width: 2.375rem; height: 2.375rem; flex: none; border-radius: 9999px;
                       border: 1px solid rgb(226 232 240); background: transparent;
                       color: rgb(100 116 139); cursor: pointer; font-size: 15px;
                       transition: background-color .2s ease, color .2s ease, border-color .2s ease; }
        .zw-icon-btn:hover { background: rgb(248 250 252); color: rgb(30 41 59); }
        .zw-bell-badge { position: absolute; top: -3px; right: -3px; min-width: 18px; height: 18px;
                         padding: 0 5px; border-radius: 9999px; background: #ef4444; color: #fff;
                         font-size: 10px; font-weight: 700; line-height: 18px; text-align: center;
                         border: 2px solid #fff; }
        .zw-bell-badge.is-empty { display: none; }
        @keyframes zw-bell-ring {
            0%, 88%, 100% { transform: rotate(0); }
            90% { transform: rotate(12deg); } 93% { transform: rotate(-10deg); }
            96% { transform: rotate(6deg); }  98% { transform: rotate(-4deg); }
        }
        .zw-bell-has-new i { animation: zw-bell-ring 4s ease-in-out infinite; transform-origin: top center; }

        .zw-dropdown { position: absolute; top: calc(100% + .5rem); right: 0; z-index: 60;
                       width: 20rem; max-width: calc(100vw - 2rem); border-radius: .75rem;
                       border: 1px solid rgb(226 232 240); background: #fff;
                       box-shadow: 0 12px 34px rgba(0,0,0,.12); overflow: hidden; }
        .zw-dropdown[hidden] { display: none; }
        .zw-dd-head { display: flex; align-items: center; justify-content: space-between;
                      padding: .75rem 1rem; border-bottom: 1px solid rgb(241 245 249);
                      font-size: .8125rem; font-weight: 600; color: rgb(30 41 59); }
        .zw-dd-item { display: flex; align-items: center; gap: .75rem; padding: .7rem 1rem;
                      border-bottom: 1px solid rgb(248 250 252); text-decoration: none;
                      transition: background-color .2s ease; }
        .zw-dd-item:last-child { border-bottom: 0; }
        .zw-dd-item:hover { background: rgb(248 250 252); }
        .zw-dd-icon { display: flex; align-items: center; justify-content: center; flex: none;
                      width: 2rem; height: 2rem; border-radius: .5rem; font-size: 13px; }
        .zw-dd-title { font-size: .8125rem; font-weight: 600; color: rgb(30 41 59); line-height: 1.2; }
        .zw-dd-sub { font-size: .6875rem; color: rgb(148 163 184); margin-top: 1px; }
        .zw-dd-count { margin-left: auto; font-size: .8125rem; font-weight: 700; color: rgb(30 41 59); }
        .zw-dd-empty { padding: 2rem 1rem; text-align: center; font-size: .8125rem; color: rgb(148 163 184); }

        /* ══════════════════════════════════════════════════════════════
           DARK THEME
           Overrides target the already-compiled utility classes the admin
           views use, so this works without an asset rebuild. !important is
           required to beat inline styles and utility specificity.
           ══════════════════════════════════════════════════════════════ */
        [data-theme="dark"] body,
        body[data-theme="dark"] { background-color: #0b1220 !important; color: #e2e8f0 !important; }

        [data-theme="dark"] .bg-white,
        [data-theme="dark"] .zw-surface        { background-color: #131c2e !important; }
        [data-theme="dark"] .bg-slate-50       { background-color: #182236 !important; }
        [data-theme="dark"] .bg-slate-100      { background-color: #0b1220 !important; }
        [data-theme="dark"] .bg-slate-200      { background-color: #1e293b !important; }
        [data-theme="dark"] .bg-slate-300      { background-color: #334155 !important; }

        [data-theme="dark"] .text-slate-800    { color: #f1f5f9 !important; }
        [data-theme="dark"] .text-slate-700    { color: #e2e8f0 !important; }
        [data-theme="dark"] .text-slate-600    { color: #cbd5e1 !important; }
        [data-theme="dark"] .text-slate-500    { color: #94a3b8 !important; }
        [data-theme="dark"] .text-slate-400    { color: #7c8ba1 !important; }
        [data-theme="dark"] .text-slate-300    { color: #64748b !important; }

        [data-theme="dark"] .border-slate-300  { border-color: #334155 !important; }
        [data-theme="dark"] .border-slate-200  { border-color: #26324a !important; }
        [data-theme="dark"] .border-slate-100  { border-color: #1e293b !important; }
        [data-theme="dark"] .border-slate-50   { border-color: #182236 !important; }

        /* Form controls */
        [data-theme="dark"] input, [data-theme="dark"] select, [data-theme="dark"] textarea {
            background-color: #182236 !important; color: #e2e8f0 !important; border-color: #334155 !important;
        }
        [data-theme="dark"] input::placeholder, [data-theme="dark"] textarea::placeholder { color: #64748b !important; }
        [data-theme="dark"] input[type="date"], [data-theme="dark"] input[type="datetime-local"] { color-scheme: dark; }

        /* Tables */
        [data-theme="dark"] thead tr { background-color: #182236 !important; }
        [data-theme="dark"] tbody tr:hover { background-color: #182236 !important; }

        /* Topbar chrome */
        [data-theme="dark"] .zw-icon-btn { border-color: #26324a; color: #94a3b8; }
        [data-theme="dark"] .zw-icon-btn:hover { background: #182236; color: #f1f5f9; }
        [data-theme="dark"] .zw-bell-badge { border-color: #131c2e; }
        [data-theme="dark"] .zw-dropdown { background: #131c2e; border-color: #26324a;
                                           box-shadow: 0 12px 34px rgba(0,0,0,.5); }
        [data-theme="dark"] .zw-dd-head  { border-color: #1e293b; color: #f1f5f9; }
        [data-theme="dark"] .zw-dd-item  { border-color: #1a2438; }
        [data-theme="dark"] .zw-dd-item:hover { background: #182236; }
        [data-theme="dark"] .zw-dd-title { color: #f1f5f9; }
        [data-theme="dark"] .zw-dd-count { color: #f1f5f9; }

        /* Visitor stat cards */
        [data-theme="dark"] .zw-stat-value { color: #f1f5f9 !important; }
        [data-theme="dark"] .zw-stat-label,
        [data-theme="dark"] .zw-stat-sub   { color: #94a3b8 !important; }
        [data-theme="dark"] .zw-stat-foot  { border-color: #26324a !important; }

        /* Elements with no colour utility of their own inherit from <body>,
           which is recoloured above — so no blanket override is needed here
           (and a blanket one would out-specify the intentional muted greys). */

        /* Toasts + charts */
        [data-theme="dark"] #toast-container > div { background-color: #131c2e !important; }
        [data-theme="dark"] #toast-container .text-slate-700 { color: #e2e8f0 !important; }
        [data-theme="dark"] .shadow-sm, [data-theme="dark"] .shadow-lg {
            box-shadow: 0 1px 3px rgba(0,0,0,.5) !important;
        }

        /* Theme-toggle icon swap */
        .zw-theme-moon { display: inline-block; }
        .zw-theme-sun  { display: none; }
        [data-theme="dark"] .zw-theme-moon { display: none; }
        [data-theme="dark"] .zw-theme-sun  { display: inline-block; }
    </style>

    {{-- Applied before first paint so a dark-theme user never sees a white flash. --}}
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('zw-admin-theme');
                var dark = saved ? saved === 'dark'
                                 : window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (dark) document.documentElement.setAttribute('data-theme', 'dark');
            } catch (e) {}
        })();
    </script>

    @stack('head')
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

@php
    $pendingBookings = \App\Models\Booking::where('status', 'pending')->count();
    $pendingEnquiries = \App\Models\Enquiry::where('status', 'pending')->count();
    $unreadMessages = \App\Models\ContactMessage::where('is_read', false)->count();
    $pendingReviews = \App\Models\TourReview::where('is_approved', false)->count();

    $navSections = [
        [
            'label' => null,
            'items' => [
                ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'fa-gauge-high', 'text' => 'Dashboard'],
                ['route' => 'admin.analytics', 'pattern' => 'admin.analytics', 'icon' => 'fa-chart-line', 'text' => 'Analytics'],
            ],
        ],
        [
            'label' => 'Tours',
            'items' => [
                ['route' => 'admin.tours.index', 'pattern' => 'admin.tours.*', 'icon' => 'fa-umbrella-beach', 'text' => 'Tours'],
                ['route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'icon' => 'fa-tags', 'text' => 'Categories'],
            ],
        ],
        [
            'label' => 'Bookings & Contact',
            'items' => [
                ['route' => 'admin.bookings.index', 'pattern' => 'admin.bookings.*', 'icon' => 'fa-calendar-check', 'text' => 'Bookings', 'badge' => $pendingBookings],
                ['route' => 'admin.enquiries.index', 'pattern' => 'admin.enquiries.*', 'icon' => 'fa-envelope-open-text', 'text' => 'Enquiries', 'badge' => $pendingEnquiries],
                ['route' => 'admin.reviews.index', 'pattern' => 'admin.reviews.*', 'icon' => 'fa-star', 'text' => 'Reviews', 'badge' => $pendingReviews],
            ],
        ],
        [
            'label' => 'Blog',
            'items' => [
                ['route' => 'admin.blog.index', 'pattern' => 'admin.blog.*', 'icon' => 'fa-newspaper', 'text' => 'Blog Posts'],
                ['route' => 'admin.blog-categories.index', 'pattern' => 'admin.blog-categories.*', 'icon' => 'fa-folder-tree', 'text' => 'Blog Categories'],
            ],
        ],
        [
            'label' => 'Site Content',
            'items' => [
                ['route' => 'admin.hero-slides.index', 'pattern' => 'admin.hero-slides.*', 'icon' => 'fa-sliders', 'text' => 'Hero Slider'],
                ['route' => 'admin.content.home', 'pattern' => 'admin.content.home*', 'icon' => 'fa-house', 'text' => 'Home Page'],
                ['route' => 'admin.content.about', 'pattern' => 'admin.content.about*', 'icon' => 'fa-circle-info', 'text' => 'About Page'],
                ['route' => 'admin.content.images', 'pattern' => 'admin.content.images*', 'icon' => 'fa-images', 'text' => 'Images'],
                ['route' => 'admin.content.colors', 'pattern' => 'admin.content.colors*', 'icon' => 'fa-palette', 'text' => 'Colors'],
                ['route' => 'admin.media.index', 'pattern' => 'admin.media.*', 'icon' => 'fa-photo-film', 'text' => 'Media Library'],
            ],
        ],
        [
            'label' => 'Administration',
            'items' => [
                ['route' => 'admin.newsletter.index', 'pattern' => 'admin.newsletter.*', 'icon' => 'fa-paper-plane', 'text' => 'Newsletter'],
                ['route' => 'admin.messages.index', 'pattern' => 'admin.messages.*', 'icon' => 'fa-envelope', 'text' => 'Messages', 'badge' => $unreadMessages],
                ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'fa-users', 'text' => 'Users'],
                ['route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'icon' => 'fa-gear', 'text' => 'Settings'],
            ],
        ],
    ];
@endphp

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full overflow-y-auto bg-[var(--zanzibar-accent)] transition-transform duration-200 lg:translate-x-0">
        <div class="border-b border-white/10 px-5 py-5">
            <a href="{{ route('admin.dashboard') }}" class="font-admin-heading flex items-center gap-2 text-lg font-bold text-white">
                <i class="fa-solid fa-water text-[var(--zanzibar-secondary)]"></i>
                Harry <span class="text-[var(--zanzibar-secondary)]">Zanzibar</span>
            </a>
            <p class="mt-1 text-[11px] uppercase tracking-wider text-white/40">Content Management System</p>
        </div>

        <nav class="px-2 py-4">
            @foreach ($navSections as $section)
                @if ($section['label'])
                    <div class="mt-4 px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-white/30">{{ $section['label'] }}</div>
                @endif
                @foreach ($section['items'] as $item)
                    <a href="{{ route($item['route']) }}"
                       class="mb-0.5 flex items-center gap-3 border-l-4 px-3 py-2.5 text-sm font-medium transition
                              {{ request()->routeIs($item['pattern']) ? 'border-[var(--zanzibar-secondary)] text-[var(--zanzibar-secondary)]' : 'border-transparent text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <i class="fa-solid {{ $item['icon'] }} w-4 text-center"></i>
                        <span class="flex-1">{{ $item['text'] }}</span>
                        @if (!empty($item['badge']))
                            <span class="rounded-full bg-red-500 px-2 py-0.5 text-[10px] font-bold text-white">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            @endforeach

            <div class="mt-4 border-t border-white/10 px-3 pt-4">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-white/70 hover:bg-white/10 hover:text-white">
                    <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center"></i> View Website
                </a>
            </div>
        </nav>
    </aside>

    {{-- Main --}}
    <div class="flex min-h-screen flex-1 flex-col lg:pl-64">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-6">
            <div class="flex items-center gap-3">
                <button id="sidebar-toggle" class="text-slate-500 hover:text-slate-800 lg:hidden">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <h1 class="font-admin-heading text-lg font-semibold text-slate-800">@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                   class="hidden items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 transition hover:border-[var(--zanzibar-primary)] hover:text-[var(--zanzibar-primary)] sm:flex">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                    <span class="hidden sm:inline">View Website</span>
                </a>

                {{-- Theme toggle --}}
                <button type="button" id="zw-theme-toggle" class="zw-icon-btn" aria-label="Switch theme" title="Toggle light / dark">
                    <i class="fa-solid fa-moon zw-theme-moon"></i>
                    <i class="fa-solid fa-sun zw-theme-sun"></i>
                </button>

                {{-- Notification bell --}}
                @php
                    $notifItems = array_values(array_filter([
                        $pendingBookings ? ['label' => 'Pending Bookings', 'sub' => 'Awaiting confirmation', 'count' => $pendingBookings, 'icon' => 'fa-calendar-check', 'color' => '#3b82f6', 'route' => route('admin.bookings.index')] : null,
                        $pendingEnquiries ? ['label' => 'Open Enquiries', 'sub' => 'Not yet handled', 'count' => $pendingEnquiries, 'icon' => 'fa-envelope-open-text', 'color' => '#D4A017', 'route' => route('admin.enquiries.index')] : null,
                        $unreadMessages ? ['label' => 'Unread Messages', 'sub' => 'From the contact form', 'count' => $unreadMessages, 'icon' => 'fa-envelope', 'color' => '#ef4444', 'route' => route('admin.messages.index')] : null,
                        $pendingReviews ? ['label' => 'Pending Reviews', 'sub' => 'Awaiting approval', 'count' => $pendingReviews, 'icon' => 'fa-star', 'color' => '#10b981', 'route' => route('admin.reviews.index')] : null,
                    ]));
                    $notifTotal = $pendingBookings + $pendingEnquiries + $unreadMessages + $pendingReviews;
                @endphp
                <div class="relative" id="zw-notif">
                    <button type="button" id="zw-notif-trigger"
                            class="zw-icon-btn {{ $notifTotal > 0 ? 'zw-bell-has-new' : '' }}"
                            aria-label="Notifications ({{ $notifTotal }})" aria-expanded="false" aria-haspopup="true">
                        <i class="fa-solid fa-bell"></i>
                        <span class="zw-bell-badge {{ $notifTotal === 0 ? 'is-empty' : '' }}">{{ $notifTotal > 99 ? '99+' : $notifTotal }}</span>
                    </button>

                    <div id="zw-notif-dropdown" class="zw-dropdown" hidden role="menu" aria-label="Notifications">
                        <div class="zw-dd-head">
                            <span>Notifications</span>
                            <span class="text-xs font-normal text-slate-400">{{ $notifTotal }} pending</span>
                        </div>
                        @forelse ($notifItems as $n)
                            <a href="{{ $n['route'] }}" class="zw-dd-item" role="menuitem">
                                <span class="zw-dd-icon" style="background-color:color-mix(in srgb, {{ $n['color'] }} 16%, transparent); color:{{ $n['color'] }};">
                                    <i class="fa-solid {{ $n['icon'] }}"></i>
                                </span>
                                <span>
                                    <span class="zw-dd-title block">{{ $n['label'] }}</span>
                                    <span class="zw-dd-sub block">{{ $n['sub'] }}</span>
                                </span>
                                <span class="zw-dd-count">{{ $n['count'] }}</span>
                            </a>
                        @empty
                            <div class="zw-dd-empty">
                                <i class="fa-solid fa-circle-check mb-2 block text-xl text-emerald-500"></i>
                                All caught up &mdash; nothing to do.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="relative flex items-center gap-3" id="user-menu-trigger">
                    <div class="hidden text-right sm:block">
                        <div class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-400">{{ auth()->user()->roles->first()?->name ?? 'Admin' }}</div>
                    </div>
                    <div class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[var(--zanzibar-primary)] font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div id="user-dropdown" class="absolute right-0 top-full z-50 mt-2 hidden w-44 rounded-lg border border-slate-200 bg-white p-1.5 shadow-lg">
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6">
            @yield('content')
        </main>
    </div>
</div>

{{-- Toast container, driven by session flash messages --}}
<div id="toast-container" class="pointer-events-none fixed right-6 top-6 z-[9999] flex flex-col gap-2"></div>

<script>
function showToast(message, type = 'success') {
    const colors = {
        success: 'border-emerald-500 text-emerald-600',
        error: 'border-red-500 text-red-600',
        warning: 'border-amber-500 text-amber-600',
    };
    const icons = { success: 'fa-circle-check', error: 'fa-circle-xmark', warning: 'fa-triangle-exclamation' };
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast-anim-in pointer-events-auto flex min-w-[280px] max-w-sm items-start gap-3 rounded-lg border-l-4 bg-white p-4 shadow-lg ${colors[type] || colors.success}`;
    toast.innerHTML = `
        <i class="fa-solid ${icons[type] || icons.success} mt-0.5"></i>
        <div class="flex-1 text-sm text-slate-700">${message}</div>
        <button class="text-slate-400 hover:text-slate-600" onclick="dismissToast(this.closest('div.pointer-events-auto'))">&times;</button>
    `;
    container.appendChild(toast);
    setTimeout(() => dismissToast(toast), 4500);
}
function dismissToast(toast) {
    if (!toast) return;
    toast.classList.remove('toast-anim-in');
    toast.classList.add('toast-anim-out');
    setTimeout(() => toast.remove(), 250);
}

@if (session('success'))
document.addEventListener('DOMContentLoaded', () => showToast(@json(session('success')), 'success'));
@endif
@if (session('error'))
document.addEventListener('DOMContentLoaded', () => showToast(@json(session('error')), 'error'));
@endif
@if (session('warning'))
document.addEventListener('DOMContentLoaded', () => showToast(@json(session('warning')), 'warning'));
@endif
@if ($errors->any())
document.addEventListener('DOMContentLoaded', () => {
    @json($errors->all()).forEach(m => showToast(m, 'error'));
});
@endif

document.getElementById('sidebar-toggle')?.addEventListener('click', () => {
    document.getElementById('admin-sidebar').classList.toggle('-translate-x-full');
});

/* ── Theme toggle (persisted in localStorage) ───────────────────────── */
(function () {
    const btn = document.getElementById('zw-theme-toggle');
    if (!btn) return;
    btn.addEventListener('click', () => {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        if (isDark) {
            document.documentElement.removeAttribute('data-theme');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
        try { localStorage.setItem('zw-admin-theme', isDark ? 'light' : 'dark'); } catch (e) {}
    });
})();

/* ── Notification dropdown ──────────────────────────────────────────── */
(function () {
    const trigger = document.getElementById('zw-notif-trigger');
    const dropdown = document.getElementById('zw-notif-dropdown');
    if (!trigger || !dropdown) return;

    function close() {
        dropdown.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
    }

    trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        const open = dropdown.hidden;
        dropdown.hidden = !open;
        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        // Close the user menu if it happens to be open
        document.getElementById('user-dropdown')?.classList.add('hidden');
    });

    dropdown.addEventListener('click', (e) => e.stopPropagation());
    document.addEventListener('click', close);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
})();

document.getElementById('user-menu-trigger')?.addEventListener('click', (e) => {
    document.getElementById('user-dropdown').classList.toggle('hidden');
});
document.addEventListener('click', (e) => {
    const trigger = document.getElementById('user-menu-trigger');
    const dropdown = document.getElementById('user-dropdown');
    if (trigger && dropdown && !trigger.contains(e.target)) {
        dropdown.classList.add('hidden');
    }
});
</script>

@stack('scripts')
</body>
</html>
