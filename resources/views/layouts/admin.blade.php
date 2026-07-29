<!DOCTYPE html>
<html lang="de">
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
            --zanzibar-primary: {{ \App\Models\Setting::get('color_primary', '#1F4D3A') }};
            --zanzibar-secondary: {{ \App\Models\Setting::get('color_secondary', '#D4A017') }};
            --zanzibar-accent: {{ \App\Models\Setting::get('color_accent', '#1A1A1A') }};
        }

        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        .font-admin-heading { font-family: 'Poppins', sans-serif; }

        @keyframes toast-in { from { opacity: 0; transform: translateX(40px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes toast-out { from { opacity: 1; } to { opacity: 0; transform: translateX(40px); } }
        .toast-anim-in { animation: toast-in .3s ease forwards; }
        .toast-anim-out { animation: toast-out .25s ease forwards; }
    </style>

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
            'label' => 'Touren',
            'items' => [
                ['route' => 'admin.tours.index', 'pattern' => 'admin.tours.*', 'icon' => 'fa-umbrella-beach', 'text' => 'Touren'],
                ['route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'icon' => 'fa-tags', 'text' => 'Kategorien'],
            ],
        ],
        [
            'label' => 'Buchungen & Kontakt',
            'items' => [
                ['route' => 'admin.bookings.index', 'pattern' => 'admin.bookings.*', 'icon' => 'fa-calendar-check', 'text' => 'Buchungen', 'badge' => $pendingBookings],
                ['route' => 'admin.enquiries.index', 'pattern' => 'admin.enquiries.*', 'icon' => 'fa-envelope-open-text', 'text' => 'Anfragen', 'badge' => $pendingEnquiries],
                ['route' => 'admin.reviews.index', 'pattern' => 'admin.reviews.*', 'icon' => 'fa-star', 'text' => 'Bewertungen', 'badge' => $pendingReviews],
            ],
        ],
        [
            'label' => 'Blog',
            'items' => [
                ['route' => 'admin.blog.index', 'pattern' => 'admin.blog.*', 'icon' => 'fa-newspaper', 'text' => 'Blogartikel'],
                ['route' => 'admin.blog-categories.index', 'pattern' => 'admin.blog-categories.*', 'icon' => 'fa-folder-tree', 'text' => 'Blog-Kategorien'],
            ],
        ],
        [
            'label' => 'Website-Inhalte',
            'items' => [
                ['route' => 'admin.hero-slides.index', 'pattern' => 'admin.hero-slides.*', 'icon' => 'fa-sliders', 'text' => 'Hero-Slider'],
                ['route' => 'admin.content.home', 'pattern' => 'admin.content.home*', 'icon' => 'fa-house', 'text' => 'Startseite'],
                ['route' => 'admin.content.about', 'pattern' => 'admin.content.about*', 'icon' => 'fa-circle-info', 'text' => 'Über uns'],
                ['route' => 'admin.content.images', 'pattern' => 'admin.content.images*', 'icon' => 'fa-images', 'text' => 'Bilder'],
                ['route' => 'admin.content.colors', 'pattern' => 'admin.content.colors*', 'icon' => 'fa-palette', 'text' => 'Farben'],
                ['route' => 'admin.media.index', 'pattern' => 'admin.media.*', 'icon' => 'fa-photo-film', 'text' => 'Mediathek'],
            ],
        ],
        [
            'label' => 'Verwaltung',
            'items' => [
                ['route' => 'admin.newsletter.index', 'pattern' => 'admin.newsletter.*', 'icon' => 'fa-paper-plane', 'text' => 'Newsletter'],
                ['route' => 'admin.messages.index', 'pattern' => 'admin.messages.*', 'icon' => 'fa-envelope', 'text' => 'Nachrichten', 'badge' => $unreadMessages],
                ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'fa-users', 'text' => 'Benutzer'],
                ['route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'icon' => 'fa-gear', 'text' => 'Einstellungen'],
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
                       class="mb-0.5 flex items-center gap-3 border-l-[3px] px-3 py-2.5 text-sm font-medium transition
                              {{ request()->routeIs($item['pattern']) ? 'border-[var(--zanzibar-secondary)] bg-[var(--zanzibar-secondary)]/10 text-[var(--zanzibar-secondary)]' : 'border-transparent text-white/65 hover:bg-white/[.06] hover:text-white' }}">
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
                    <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center"></i> Website ansehen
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

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                   class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 transition hover:border-[var(--zanzibar-primary)] hover:text-[var(--zanzibar-primary)]">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                    <span class="hidden sm:inline">Website ansehen</span>
                </a>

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
                                <i class="fa-solid fa-arrow-right-from-bracket"></i> Abmelden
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
