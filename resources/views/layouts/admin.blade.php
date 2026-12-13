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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css'])

    {{-- Admin UI palette ("Travelie" style: airy light blue). The public site
         keeps its own brand colours from Settings → Colors section; the admin uses this
         fixed palette so every admin view (which reads these variables) shares
         one modern look. --}}
    <style>
        :root {
            --zw-blue: #3b9df3;
            --zw-blue-dark: #1f7fd6;
            --zw-blue-soft: #eaf4fe;
            --zw-blue-mid: #bfe0fd;
            --zw-bg: #f1f6fc;
            --zw-line: #e6eef7;
            --zw-ink: #0f172a;
            --zw-muted: #8a97a8;

            --zw-primary-base: var(--zw-blue);
            --zanzibar-primary: var(--zw-blue);
            --zanzibar-secondary: #5fb3ff;
            --zanzibar-accent: #0f172a;
        }
        [data-theme="dark"] {
            --zw-blue-soft: #14263f;
            --zw-blue-mid: #1d4f80;
            --zw-bg: #0b1220;
            --zw-line: #1f2c43;
            --zw-ink: #f1f5f9;
            --zw-muted: #8796ab;
        }

        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; background: var(--zw-bg) !important; color: #1e293b; }
        .font-admin-heading { font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -.01em; }

        /* ── Sidebar ─────────────────────────────────────────────────── */
        .zw-side { background: #fff; border-right: 1px solid var(--zw-line); }
        .zw-brand { display: flex; align-items: center; gap: .65rem; padding: 1.4rem 1.5rem 1rem; text-decoration: none; }
        .zw-brand-mark { display: flex; align-items: center; justify-content: center; width: 2.1rem; height: 2.1rem;
                         border-radius: .7rem; background: var(--zw-blue); color: #fff; font-size: .95rem; }
        .zw-brand-name { font-size: 1.15rem; font-weight: 800; color: var(--zw-ink); line-height: 1.1; }
        .zw-brand-sub  { font-size: .66rem; font-weight: 600; color: var(--zw-muted); letter-spacing: .08em; text-transform: uppercase; }
        .zw-side-scroll { scrollbar-width: thin; scrollbar-color: #d5e0ec transparent; }
        .zw-side-scroll::-webkit-scrollbar { width: 6px; }
        .zw-side-scroll::-webkit-scrollbar-thumb { background: #d5e0ec; border-radius: 9999px; }
        .zw-side-foot { border-top: 1px solid var(--zw-line); }
        .zw-side-foot .zw-nav-label { margin-top: .75rem; }
        .zw-nav-label { margin: .9rem .9rem .3rem; font-size: .65rem; font-weight: 700; letter-spacing: .12em;
                        text-transform: uppercase; color: #b3bfcd; }
        .zw-nav-link { display: flex; align-items: center; gap: .8rem; margin: .1rem 0; padding: .58rem .95rem;
                       border-radius: .7rem; font-size: .9rem; font-weight: 500; color: #64748b; text-decoration: none;
                       transition: background-color .15s ease, color .15s ease; }
        .zw-nav-link i { width: 1.1rem; text-align: center; font-size: .95rem; color: #94a3b8; transition: color .15s ease; }
        .zw-nav-link:hover { background: var(--zw-blue-soft); color: var(--zw-blue-dark); }
        .zw-nav-link:hover i { color: var(--zw-blue); }
        .zw-nav-link.is-active { background: var(--zw-blue); color: #fff; font-weight: 600;
                                 box-shadow: 0 6px 16px -6px rgba(59,157,243,.65); }
        .zw-nav-link.is-active i { color: #fff; }
        .zw-nav-badge { min-width: 1.35rem; height: 1.35rem; padding: 0 .35rem; border-radius: .4rem; background: var(--zw-blue);
                        color: #fff; font-size: .68rem; font-weight: 700; line-height: 1.35rem; text-align: center; }
        .zw-nav-link.is-active .zw-nav-badge { background: #fff; color: var(--zw-blue); }

        /* ── Topbar ──────────────────────────────────────────────────── */
        .zw-top { background: #fff; border-bottom: 1px solid var(--zw-line); box-shadow: 0 1px 2px rgba(15,23,42,.03); }
        .zw-top .zw-search { background: #f6f9fd; }
        .zw-top .zw-search:focus-within { background: #fff; }
        .zw-top .zw-icon-btn { background: #f6f9fd; }
        .zw-top .zw-icon-btn:hover { background: var(--zw-blue-soft); color: var(--zw-blue-dark); border-color: transparent; }
        .zw-top .zw-user:hover { background: #f6f9fd; }
        .zw-page-title { font-size: 1.55rem; font-weight: 800; color: var(--zw-ink); letter-spacing: -.02em; }
        .zw-search { display: flex; align-items: center; gap: .6rem; width: 17rem; height: 2.75rem; padding: 0 1rem;
                     border-radius: .8rem; background: #fff; border: 1px solid var(--zw-line); color: var(--zw-muted); }
        .zw-search input { flex: 1; min-width: 0; border: 0 !important; outline: 0; background: transparent !important;
                           font-size: .85rem; color: var(--zw-ink); box-shadow: none !important; padding: 0; }
        .zw-search input::placeholder { color: #a3afbf; }
        .zw-search:focus-within { border-color: var(--zw-blue); box-shadow: 0 0 0 3px rgba(59,157,243,.15); }
        /* Responsive visibility for custom-display elements (utility classes
           like `hidden`/`lg:hidden` lose to the display set above). */
        @media (max-width: 767px)  { .zw-search { display: none !important; } }
        @media (min-width: 1024px) { #sidebar-toggle { display: none !important; } }
        .zw-user { display: flex; align-items: center; gap: .7rem; padding: .3rem .5rem .3rem .3rem; border-radius: .9rem; cursor: pointer; }
        .zw-user:hover { background: #fff; }
        .zw-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .zw-menu { overflow: hidden; border-radius: 1rem; border: 1px solid var(--zw-line); background: #fff; box-shadow: 0 20px 40px -16px rgba(15,23,42,.3); cursor: default; }
        .zw-menu-head { display: flex; align-items: center; gap: .75rem; padding: .9rem 1rem; border-bottom: 1px solid var(--zw-line); background: #f8fbff; }
        .zw-menu-foot { border-top: 1px solid var(--zw-line); }
        .zw-menu-item { display: flex; width: 100%; align-items: center; gap: .7rem; padding: .6rem .75rem; border-radius: .65rem; font-size: .86rem; font-weight: 500;
                        color: #475569; text-align: left; text-decoration: none; transition: background-color .15s ease, color .15s ease; }
        .zw-menu-item i { width: 1rem; text-align: center; font-size: .85rem; color: #94a3b8; }
        .zw-menu-item:hover, .zw-menu-item.is-active { background: var(--zw-blue-soft); color: var(--zw-blue-dark); }
        .zw-menu-item:hover i, .zw-menu-item.is-active i { color: var(--zw-blue); }
        .zw-menu-item.is-danger { color: #dc2626; }
        .zw-menu-item.is-danger i { color: #ef4444; }
        .zw-menu-item.is-danger:hover { background: #fef2f2; color: #b91c1c; }
        [data-theme="dark"] .zw-menu { background: #131c2e; border-color: #1f2c43; }
        [data-theme="dark"] .zw-menu-head { background: #0f1828; border-color: #1f2c43; }
        [data-theme="dark"] .zw-menu-foot { border-color: #1f2c43; }
        [data-theme="dark"] .zw-menu-item { color: #cbd5e1; }
        [data-theme="dark"] .zw-menu-item:hover, [data-theme="dark"] .zw-menu-item.is-active { background: #14263f; color: #9fd2ff; }
        [data-theme="dark"] .zw-menu-item.is-danger { color: #f87171; }
        [data-theme="dark"] .zw-menu-item.is-danger:hover { background: #3a1820; }
        .zw-avatar { display: flex; overflow: hidden; align-items: center; justify-content: center; width: 2.6rem; height: 2.6rem;
                     border-radius: .8rem; background: linear-gradient(135deg, var(--zw-blue), #7cc4ff); color: #fff; font-weight: 700; }

        /* ── Generic panels used across every admin view ─────────────── */
        .rounded-xl.bg-white, .rounded-2xl.bg-white, .zw-card {
            border-radius: 1.1rem !important; border: 1px solid var(--zw-line); box-shadow: 0 1px 2px rgba(15,23,42,.03) !important;
        }
        .zw-card { background: #fff; }
        table thead tr { background: #f7fafe; }
        table thead th { font-size: .7rem; letter-spacing: .06em; text-transform: uppercase; color: #8a97a8; font-weight: 600; }
        input:focus, select:focus, textarea:focus { border-color: var(--zw-blue) !important; box-shadow: 0 0 0 3px rgba(59,157,243,.14); outline: none; }
        .rounded-lg.bg-\[var\(--zanzibar-primary\)\] { border-radius: .7rem; box-shadow: 0 6px 14px -8px rgba(59,157,243,.8); }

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
                       width: 2.75rem; height: 2.75rem; flex: none; border-radius: .8rem;
                       border: 1px solid var(--zw-line); background: #fff;
                       color: rgb(100 116 139); cursor: pointer; font-size: 15px;
                       transition: background-color .2s ease, color .2s ease, border-color .2s ease; }
        .zw-icon-btn:hover { background: rgb(248 250 252); color: rgb(30 41 59); }
        .zw-bell-badge { position: absolute; top: -7px; right: -7px; z-index: 1;
                         display: inline-flex; align-items: center; justify-content: center;
                         box-sizing: border-box; min-width: 1.35rem; height: 1.35rem; padding: 0 .38rem;
                         border-radius: 9999px; border: 2px solid #fff;
                         background: linear-gradient(135deg, #ff5a5f, #e5383b); color: #fff;
                         font-size: .66rem; font-weight: 800; line-height: 1; letter-spacing: .01em;
                         font-variant-numeric: tabular-nums; box-shadow: 0 3px 8px -2px rgba(229,56,59,.55); }
        /* soft ping so new items get noticed, without being noisy */
        .zw-bell-badge::after { content: ''; position: absolute; inset: -2px; z-index: -1; border-radius: inherit;
                                background: rgba(229,56,59,.45); animation: zw-ping 2.4s cubic-bezier(0,0,.2,1) infinite; }
        @keyframes zw-ping { 0% { transform: scale(1); opacity: .7; } 70%, 100% { transform: scale(1.8); opacity: 0; } }
        @media (prefers-reduced-motion: reduce) { .zw-bell-badge::after { animation: none; display: none; } }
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
        [data-theme="dark"] .zw-icon-btn { border-color: #26324a; color: #94a3b8; background: #131c2e; }
        [data-theme="dark"] .zw-icon-btn:hover { background: #182236; color: #f1f5f9; }
        [data-theme="dark"] .zw-bell-badge { border-color: #0f1828; }
        [data-theme="dark"] .zw-top { background: #0f1828; border-color: #1f2c43; box-shadow: none; }
        [data-theme="dark"] .zw-top .zw-search, [data-theme="dark"] .zw-top .zw-icon-btn { background: #162133; }
        [data-theme="dark"] .zw-top .zw-user:hover { background: #162133; }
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

        /* ══════════════════════════════════════════════════════════════
           SHARED POLISH for every admin page. Written against the markup
           patterns the views already use, so no view needs rewriting.
           ══════════════════════════════════════════════════════════════ */
        main { --zw-ctl-h: 2.65rem; }

        /* Filter / search bars (GET forms above lists) become a soft toolbar */
        main form[method="GET"].flex { align-items: center; padding: .6rem; border-radius: 1rem;
                                       background: #fff; border: 1px solid var(--zw-line); }
        main form[method="GET"].flex input[type="text"], main form[method="GET"].flex input[type="search"],
        main form[method="GET"].flex select { height: var(--zw-ctl-h); border-radius: .7rem !important;
                                       border-color: var(--zw-line) !important; background-color: #f7fafe; min-width: 11rem; }
        main form[method="GET"].flex input[type="text"] { min-width: 15rem; }

        /* Form controls everywhere */
        main input[type="text"], main input[type="email"], main input[type="url"], main input[type="number"],
        main input[type="password"], main input[type="tel"], main input[type="date"], main input[type="datetime-local"],
        main select, main textarea { border-color: #dbe5f0 !important; border-radius: .7rem !important; }
        main input[type="text"], main input[type="email"], main input[type="url"], main input[type="number"],
        main input[type="password"], main input[type="tel"], main input[type="date"], main input[type="datetime-local"],
        main select { min-height: var(--zw-ctl-h); }
        main input[type="file"] { border-radius: .7rem; }
        main input[type="file"]::file-selector-button { margin-right: .75rem; padding: .45rem .9rem; border: 0; border-radius: .55rem;
                                                        background: var(--zw-blue-soft); color: var(--zw-blue-dark); font-weight: 600; cursor: pointer; }
        main input[type="checkbox"] { accent-color: var(--zw-blue); width: 1rem; height: 1rem; }
        main label { color: #475569; }

        /* Buttons: primary gets a hover lift, grey "Filter/Search" become soft blue */
        main button.bg-slate-200, main a.bg-slate-200 { background: var(--zw-blue-soft) !important; color: var(--zw-blue-dark) !important;
                                                         height: var(--zw-ctl-h); border-radius: .7rem !important; font-weight: 600; }
        main button.bg-slate-200:hover, main a.bg-slate-200:hover { background: var(--zw-blue-mid) !important; }
        main .bg-\[var\(--zanzibar-primary\)\] { transition: background-color .15s ease, transform .15s ease, box-shadow .15s ease; }
        main a.bg-\[var\(--zanzibar-primary\)\]:hover, main button.bg-\[var\(--zanzibar-primary\)\]:hover { background: var(--zw-blue-dark) !important; opacity: 1 !important; transform: translateY(-1px); }
        main .bg-slate-800 { background: var(--zw-ink) !important; border-radius: .7rem !important; }
        main a.border.border-slate-300, main button.border.border-slate-300 { border-color: #dbe5f0 !important; border-radius: .7rem !important; }

        /* Small stat boxes (Bookings / Enquiries / Newsletter) match the dashboard */
        main .grid > .rounded-xl.bg-white.p-4:has(> .text-xs + .text-xl) { background: #fff !important; border-color: var(--zw-line) !important;
                                                                              padding: 1rem 1.25rem !important; }
        main .grid > .rounded-xl.bg-white.p-4 > .text-xs { font-size: .78rem; color: #64748b; }
        main .grid > .rounded-xl.bg-white.p-4 > .text-xl { font-size: 1.6rem; font-weight: 800; letter-spacing: -.02em; margin-top: .15rem; }

        /* Tables */
        main table { border-collapse: separate; border-spacing: 0; }
        main table thead tr { border-bottom: 1px solid var(--zw-line) !important; }
        main table thead th { padding-top: .85rem !important; padding-bottom: .85rem !important; }
        main table tbody tr { transition: background-color .12s ease; }
        main table tbody tr:hover { background: #f8fbff; }
        main tr[class*="bg-slate-50/60"] { background: #f5f9ff; }
        main table tbody td { border-top: 1px solid var(--zw-line); }
        main table tbody tr:first-child td { border-top: 0; }
        main table tbody tr[class*="border-b"] { border-bottom: 0 !important; }
        main td img { overflow: hidden; background: var(--zw-blue-soft); border-radius: .6rem; color: transparent; font-size: 0; object-fit: cover; }
        main td.py-8, main td.py-10, main .col-span-full.text-center { padding-top: 2.5rem !important; padding-bottom: 2.5rem !important; }
        main td.py-8::before, main .col-span-full.text-center::before { content: '\f07c'; display: block; margin-bottom: .5rem;
                                       font: var(--fa-font-regular); font-size: 1.6rem; color: #c7d6e6; }

        /* Row action icons (edit / view / delete / pdf) become small square buttons */
        main td a:has(> i.fa-pen), main td a:has(> i.fa-eye), main td a:has(> i.fa-file-pdf),
        main td button:has(> i.fa-trash), main td button:has(> i.fa-pen) {
            display: inline-flex; align-items: center; justify-content: center; width: 2rem; height: 2rem; margin-left: .25rem;
            border-radius: .55rem; background: var(--zw-blue-soft); color: var(--zw-blue-dark) !important; font-size: .78rem;
            text-decoration: none !important; transition: background-color .15s ease, color .15s ease; vertical-align: middle; }
        main td a:has(> i.fa-pen):hover, main td a:has(> i.fa-eye):hover, main td a:has(> i.fa-file-pdf):hover,
        main td button:has(> i.fa-pen):hover { background: var(--zw-blue); color: #fff !important; }
        main td button:has(> i.fa-trash) { background: #fdeeee; color: #e14848 !important; }
        main td button:has(> i.fa-trash):hover { background: #e14848; color: #fff !important; }
        main td a:has(> i.fa-pen).mr-2 { margin-right: 0; }
        main td form.inline { display: inline-flex; }

        /* Pagination */
        main nav[role="navigation"] span[aria-current="page"] > span { background: var(--zw-blue) !important; color: #fff !important; border-color: var(--zw-blue) !important; }
        main nav[role="navigation"] a, main nav[role="navigation"] span > span { border-color: var(--zw-line) !important; }

        /* Cards with an inner heading row */
        main .rounded-xl.bg-white > h2:first-child, main .rounded-xl.bg-white > h3:first-child { font-size: .95rem; color: var(--zw-ink); }

        /* Clickable table rows (see the row-link script at the bottom) */
        main tr.zw-row-link { cursor: pointer; }
        main tr.zw-row-link:focus-visible { outline: 2px solid var(--zw-blue); outline-offset: -2px; }
        main tr.zw-row-link:hover td:first-child { box-shadow: inset 3px 0 0 var(--zw-blue); }

        /* ══════════════════════════════════════════════════════════════
           MOBILE (≤ 767px)
           ══════════════════════════════════════════════════════════════ */
        html { overflow-x: clip; }
        @media (max-width: 767px) {
            .zw-page-title { font-size: 1.15rem; }
            .zw-top { gap: .5rem; padding-top: .7rem !important; padding-bottom: .7rem !important; margin-bottom: 1rem !important; }
            .zw-top .zw-icon-btn { width: 2.4rem; height: 2.4rem; }
            .zw-avatar { width: 2.35rem; height: 2.35rem; }
            .zw-user { padding: .15rem; }
            main { padding-bottom: 6rem !important; }

            /* Filter bars: search on its own line, the rest share the row */
            main form[method="GET"].flex { width: 100%; }
            main form[method="GET"].flex > input, main form[method="GET"].flex > div:has(> input) { flex: 1 1 100%; min-width: 0 !important; }
            main form[method="GET"].flex > select { flex: 1 1 calc(50% - .5rem); min-width: 0 !important; }
            main form[method="GET"].flex > button, main form[method="GET"].flex > a { flex: 1 1 auto; justify-content: center; }
            main form[method="GET"].flex input[type="text"], main form[method="GET"].flex input[type="search"] { min-width: 0 !important; }
            /* Toolbar rows (filters + "New …" button) stack */
            main > .flex.justify-between, main > div > .flex.justify-between { flex-wrap: wrap; }
            main .mb-4.flex.flex-wrap.items-center.justify-between > *, main .mb-4.flex.items-center.justify-between > * { max-width: 100%; }

            /* Forms: two-column grids collapse, fields use the full width */
            main form .grid { grid-template-columns: minmax(0, 1fr) !important; }
            main input, main select, main textarea { max-width: 100%; }
            main .max-w-2xl, main .max-w-xl, main .max-w-3xl { max-width: 100%; }
            main .p-5, main .p-6 { padding: 1rem; }
            main pre, main code { white-space: pre-wrap; word-break: break-word; }
            main p, main dd, main td, main a { overflow-wrap: anywhere; }

            /* iOS zooms into inputs under 16px on focus: keep fields at 16px */
            main input:not([type=checkbox]):not([type=radio]), main select, main textarea, .zw-modal input, .zw-modal select { font-size: 16px !important; }
            /* stat strips with 3+ small cards: allow wrapping */
            main .grid.grid-cols-3 { grid-template-columns: repeat(auto-fit, minmax(6.5rem, 1fr)) !important; }
            /* ── Tables become cards (classes set by the table script) ── */
            main .zw-cards-wrap { background: transparent !important; border: 0 !important; box-shadow: none !important; overflow: visible !important; }
            main table.zw-cards, main table.zw-cards tbody, main table.zw-cards tr, main table.zw-cards td { display: block; width: 100%; }
            main table.zw-cards thead { display: none; }
            main table.zw-cards tbody tr { position: relative; margin: 0 0 .75rem; padding: .85rem 1rem .6rem; border: 1px solid var(--zw-line) !important;
                                           border-radius: 1rem; background: #fff; box-shadow: 0 1px 2px rgba(15,23,42,.04); }
            main table.zw-cards tbody tr:hover { background: #fff; }
            main table.zw-cards tbody tr.zw-row-link:hover td:first-child { box-shadow: none; }
            main table.zw-cards tbody td { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem;
                                           padding: .32rem 0 !important; border: 0 !important; text-align: right; font-size: .85rem; }
            main table.zw-cards tbody td::before { content: attr(data-label); flex: none; max-width: 45%; text-align: left;
                                                   font-size: .68rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #94a3b8; }
            main table.zw-cards tbody td[data-label=""]::before { display: none; }
            main table.zw-cards tbody td > * { min-width: 0; }
            /* first text column reads as the card title */
            main table.zw-cards tbody td.zw-td-title { display: block; text-align: left; padding: 0 2.5rem .45rem 0 !important; margin-bottom: .3rem;
                                                       border-bottom: 1px solid var(--zw-line) !important; font-size: .95rem; }
            main table.zw-cards tbody td.zw-td-title::before { display: none; }
            /* photo column: full-width image on top */
            main table.zw-cards tbody td.zw-td-media { display: block; padding: 0 0 .6rem !important; }
            main table.zw-cards tbody td.zw-td-media::before { display: none; }
            main table.zw-cards tbody td.zw-td-media img { width: 100% !important; height: 9.5rem !important; border-radius: .75rem; object-fit: cover; }
            /* selection checkbox: top-right corner */
            main table.zw-cards tbody td.zw-td-check { position: absolute; top: .8rem; right: .85rem; width: auto; padding: 0 !important; z-index: 2; }
            main table.zw-cards tbody td.zw-td-check::before { display: none; }
            main table.zw-cards tbody td.zw-td-check input { width: 1.15rem; height: 1.15rem; }
            /* actions: footer row */
            main table.zw-cards tbody td.zw-td-actions { justify-content: flex-end; gap: .4rem; margin-top: .45rem; padding-top: .6rem !important;
                                                         border-top: 1px solid var(--zw-line) !important; }
            main table.zw-cards tbody td.zw-td-actions::before { display: none; }
            main table.zw-cards tbody td.zw-td-actions a:has(> i), main table.zw-cards tbody td.zw-td-actions button:has(> i) { width: 2.4rem !important; height: 2.4rem !important; font-size: .9rem !important; }
            /* empty state row */
            main table.zw-cards tbody tr.zw-empty-row { border-style: dashed !important; text-align: center; }
            main table.zw-cards tbody tr.zw-empty-row td { display: block; text-align: center; }
            main table.zw-cards tbody tr.zw-empty-row td::before { display: none; }
            [data-theme="dark"] main table.zw-cards tbody tr { background: #131c2e !important; }

            /* small tables that stay tables: scroll inside their card */
            main .zw-table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }

            /* pagination: compact */
            main nav[role="navigation"] { overflow-x: auto; }
        }
        /* Dark theme for the polish layer */
        [data-theme="dark"] main form[method="GET"].flex { background: #131c2e; }
        [data-theme="dark"] main form[method="GET"].flex input, [data-theme="dark"] main form[method="GET"].flex select { background-color: #182236 !important; }
        [data-theme="dark"] main table tbody tr:hover { background: #172238 !important; }
        [data-theme="dark"] main tr[class*="bg-slate-50/60"] { background: #121d31 !important; }
        [data-theme="dark"] main td button:has(> i.fa-trash) { background: #3a1820; color: #fca5a5 !important; }
        [data-theme="dark"] main td a:has(> i.fa-pen), [data-theme="dark"] main td a:has(> i.fa-eye),
        [data-theme="dark"] main td a:has(> i.fa-file-pdf) { color: #9fd2ff !important; }
        [data-theme="dark"] main .grid > .rounded-xl.bg-white.p-4:has(> .text-xs + .text-xl) { background: #131c2e !important; }
        [data-theme="dark"] main input, [data-theme="dark"] main select, [data-theme="dark"] main textarea { border-color: #2a3954 !important; }

        /* New shell in dark mode */
        [data-theme="dark"] .zw-side { background: #0f1828; border-color: var(--zw-line); }
        [data-theme="dark"] .zw-nav-link { color: #94a3b8; }
        [data-theme="dark"] .zw-nav-link:hover { color: #e2e8f0; }
        [data-theme="dark"] .zw-nav-link.is-active { color: #fff; box-shadow: none; }
        [data-theme="dark"] .zw-nav-label { color: #4b5b73; }
        [data-theme="dark"] .zw-search, [data-theme="dark"] .zw-card, [data-theme="dark"] .zw-user:hover { background: #131c2e; }
        [data-theme="dark"] table thead tr { background: #182236 !important; }
        [data-theme="dark"] body { color: #e2e8f0; }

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
<body class="text-slate-800 antialiased">

@php
    $pendingBookings = \App\Models\Booking::where('status', 'pending')->count();
    $pendingEnquiries = \App\Models\Enquiry::where('status', 'pending')->count();
    $unreadMessages = \App\Models\ContactMessage::where('is_read', false)->count();
    $pendingReviews = \App\Models\TourReview::where('is_approved', false)->count();

    $navSections = [
        [
            'label' => null,
            'items' => [
                ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'fa-solid fa-table-cells-large', 'text' => 'Dashboard'],
                ['route' => 'admin.analytics', 'pattern' => 'admin.analytics', 'icon' => 'fa-solid fa-chart-line', 'text' => 'Analytics'],
            ],
        ],
        [
            'label' => 'Tours',
            'items' => [
                ['route' => 'admin.tours.index', 'pattern' => 'admin.tours.*', 'icon' => 'fa-solid fa-umbrella-beach', 'text' => 'Tours'],
                ['route' => 'admin.destinations.index', 'pattern' => 'admin.destinations.*', 'icon' => 'fa-solid fa-map-location-dot', 'text' => 'Destinations'],
                ['route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'icon' => 'fa-solid fa-tags', 'text' => 'Categories'],
            ],
        ],
        [
            'label' => 'Bookings & Contact',
            'items' => [
                ['route' => 'admin.bookings.index', 'pattern' => 'admin.bookings.*', 'icon' => 'fa-regular fa-calendar-check', 'text' => 'Bookings', 'badge' => $pendingBookings],
                ['route' => 'admin.enquiries.index', 'pattern' => 'admin.enquiries.*', 'icon' => 'fa-regular fa-envelope-open', 'text' => 'Enquiries', 'badge' => $pendingEnquiries],
                ['route' => 'admin.reviews.index', 'pattern' => 'admin.reviews.*', 'icon' => 'fa-regular fa-star', 'text' => 'Reviews', 'badge' => $pendingReviews],
            ],
        ],
        [
            'label' => 'Blog',
            'items' => [
                ['route' => 'admin.blog.index', 'pattern' => 'admin.blog.*', 'icon' => 'fa-regular fa-newspaper', 'text' => 'Blog Posts'],
                ['route' => 'admin.blog-categories.index', 'pattern' => 'admin.blog-categories.*', 'icon' => 'fa-regular fa-folder-open', 'text' => 'Blog Categories'],
            ],
        ],
        [
            'label' => 'Site Content',
            'items' => [
                ['route' => 'admin.hero-slides.index', 'pattern' => 'admin.hero-slides.*', 'icon' => 'fa-solid fa-sliders', 'text' => 'Hero Slider'],
                ['route' => 'admin.content.home', 'pattern' => 'admin.content.home*', 'icon' => 'fa-solid fa-house', 'text' => 'Home Page'],
                ['route' => 'admin.content.layout', 'pattern' => 'admin.content.layout*', 'icon' => 'fa-solid fa-table-columns', 'text' => 'Header & Footer'],
                ['route' => 'admin.gallery.index', 'pattern' => 'admin.gallery.*', 'icon' => 'fa-regular fa-images', 'text' => 'Gallery'],
                ['route' => 'admin.content.about', 'pattern' => 'admin.content.about*', 'icon' => 'fa-solid fa-circle-info', 'text' => 'About Page'],
                ['route' => 'admin.media.index', 'pattern' => 'admin.media.*', 'icon' => 'fa-solid fa-photo-film', 'text' => 'Media Library'],
            ],
        ],
        [
            'label' => 'Administration',
            'items' => [
                ['route' => 'admin.newsletter.index', 'pattern' => 'admin.newsletter.*', 'icon' => 'fa-regular fa-paper-plane', 'text' => 'Newsletter'],
                ['route' => 'admin.messages.index', 'pattern' => 'admin.messages.*', 'icon' => 'fa-regular fa-comment-dots', 'text' => 'Messages', 'badge' => $unreadMessages],
                ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'fa-solid fa-users', 'text' => 'Users'],
                ['route' => 'admin.settings.index', 'pattern' => 'admin.settings.*', 'icon' => 'fa-solid fa-gear', 'text' => 'Settings'],
            ],
        ],
    ];
@endphp

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside id="admin-sidebar" class="zw-side fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-hidden transition-transform duration-200 lg:translate-x-0">
        {{-- Brand stays pinned at the top; only the menu between it and the
             "View Website" footer scrolls. --}}
        <a href="{{ route('admin.dashboard') }}" class="zw-brand shrink-0">
            <span class="zw-brand-mark"><i class="fa-solid fa-location-dot"></i></span>
            <span>
                <span class="zw-brand-name block">Harry Zanzibar</span>
                <span class="zw-brand-sub block">Admin Panel</span>
            </span>
        </a>

        <nav class="zw-side-scroll min-h-0 flex-1 overflow-y-auto px-4 pb-4">
            @foreach ($navSections as $section)
                @if ($section['label'])
                    <div class="zw-nav-label">{{ $section['label'] }}</div>
                @endif
                @foreach ($section['items'] as $item)
                    <a href="{{ route($item['route']) }}" class="zw-nav-link {{ request()->routeIs($item['pattern']) ? 'is-active' : '' }}">
                        <i class="{{ $item['icon'] }}"></i>
                        <span class="flex-1">{{ $item['text'] }}</span>
                        @if (!empty($item['badge']))
                            <span class="zw-nav-badge">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            @endforeach
        </nav>

        <div class="zw-side-foot shrink-0 px-4 pb-4 pt-1">
            <div class="zw-nav-label">Website</div>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="zw-nav-link">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span class="flex-1">View Website</span>
            </a>
        </div>
    </aside>

    {{-- Mobile backdrop --}}
    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-slate-900/30 lg:hidden"></div>

    {{-- Main --}}
    <div class="flex min-h-screen min-w-0 w-full flex-1 flex-col lg:pl-64">
        <header class="zw-top sticky top-0 z-30 mb-6 flex items-center justify-between gap-4 px-4 py-3.5 sm:px-8 lg:py-4">
            <div class="flex min-w-0 items-center gap-3">
                <button id="sidebar-toggle" class="zw-icon-btn lg:hidden" aria-label="Open menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h1 class="zw-page-title font-admin-heading truncate">@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <form action="{{ route('admin.bookings.index') }}" method="GET" class="zw-search hidden md:flex" role="search">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    <input type="search" name="search" value="{{ request()->routeIs('admin.bookings.index') ? request('search') : '' }}" placeholder="Search bookings…" aria-label="Search bookings">
                </form>

                {{-- Theme toggle --}}
                <button type="button" id="zw-theme-toggle" class="zw-icon-btn" aria-label="Switch theme" title="Toggle light / dark">
                    <i class="fa-regular fa-moon zw-theme-moon"></i>
                    <i class="fa-regular fa-sun zw-theme-sun"></i>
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
                        <i class="fa-regular fa-bell"></i>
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

                @php $me = auth()->user(); @endphp
                <div class="zw-user relative" id="user-menu-trigger" role="button" tabindex="0" aria-haspopup="true" aria-expanded="false" aria-label="Account menu">
                    <div class="zw-avatar">
                        @if ($me->avatar_url)<img src="{{ $me->avatar_url }}" alt="">@else{{ $me->initials }}@endif
                    </div>
                    <div class="hidden leading-tight sm:block">
                        <div class="text-sm font-bold text-slate-800">{{ $me->name }}</div>
                        <div class="text-xs text-slate-400">{{ \Illuminate\Support\Str::headline($me->roles->first()?->name ?? 'Admin') }}</div>
                    </div>
                    <i class="fa-solid fa-chevron-down hidden text-[10px] text-slate-400 sm:inline"></i>
                    <div id="user-dropdown" class="zw-menu absolute right-0 top-full z-50 mt-2 hidden w-64" role="menu">
                        <div class="zw-menu-head">
                            <div class="zw-avatar" style="width:2.5rem;height:2.5rem;font-size:.85rem;">
                                @if ($me->avatar_url)<img src="{{ $me->avatar_url }}" alt="">@else{{ $me->initials }}@endif
                            </div>
                            <div class="min-w-0">
                                <div class="truncate text-sm font-bold text-slate-800">{{ $me->name }}</div>
                                <div class="truncate text-xs text-slate-400">{{ $me->email }}</div>
                            </div>
                        </div>
                        <div class="p-1.5">
                            <a href="{{ route('admin.profile.edit') }}" class="zw-menu-item {{ request()->routeIs('admin.profile.*') ? 'is-active' : '' }}" role="menuitem">
                                <i class="fa-regular fa-user"></i> My Profile
                            </a>
                            <a href="{{ route('admin.profile.edit') }}#password" class="zw-menu-item" role="menuitem">
                                <i class="fa-solid fa-key"></i> Change Password
                            </a>
                            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="zw-menu-item" role="menuitem">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Website
                            </a>
                        </div>
                        <div class="zw-menu-foot p-1.5">
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="zw-menu-item is-danger" role="menuitem">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="min-w-0 flex-1 px-4 pb-10 sm:px-8">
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

(function () {
    const side = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-sidebar-backdrop');
    const toggle = (open) => {
        side.classList.toggle('-translate-x-full', !open);
        backdrop?.classList.toggle('hidden', !open);
    };
    document.getElementById('sidebar-toggle')?.addEventListener('click', () => toggle(side.classList.contains('-translate-x-full')));
    backdrop?.addEventListener('click', () => toggle(false));
})();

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

(function () {
    const trigger = document.getElementById('user-menu-trigger');
    const menu = document.getElementById('user-dropdown');
    if (!trigger || !menu) return;
    const toggle = (force) => {
        const open = force ?? menu.classList.contains('hidden');
        menu.classList.toggle('hidden', !open);
        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    trigger.addEventListener('click', (e) => { if (!e.target.closest('#user-dropdown')) toggle(); });
    trigger.addEventListener('keydown', (e) => {
        if ((e.key === 'Enter' || e.key === ' ') && e.target === trigger) { e.preventDefault(); toggle(); }
        if (e.key === 'Escape') toggle(false);
    });
})();
document.addEventListener('click', (e) => {
    const trigger = document.getElementById('user-menu-trigger');
    const dropdown = document.getElementById('user-dropdown');
    if (trigger && dropdown && !trigger.contains(e.target)) {
        dropdown.classList.add('hidden');
    }
});
</script>

@include('admin.partials.confirm-dialog')

<script>
/*
 * Mobile tables → cards. Copies each column header into its cells
 * (data-label) and tags the special columns, so the CSS above can lay a row
 * out as a card on small screens. Desktop is untouched. Tables with ≤ 3
 * columns stay tables (scrolling inside their card if needed).
 */
(function () {
    document.querySelectorAll('main table').forEach(table => {
        const heads = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.replace(/\s+/g, ' ').trim());
        const wrap = table.closest('.rounded-xl, .rounded-2xl, .db-card, .zw-card') || table.parentElement;
        if (heads.length <= 3) { table.parentElement.classList.add('zw-table-scroll'); return; }
        table.classList.add('zw-cards');
        wrap?.classList.add('zw-cards-wrap');
        if (table.parentElement !== wrap) table.parentElement.classList.add('zw-table-scroll');

        table.querySelectorAll('tbody tr').forEach(tr => {
            const cells = Array.from(tr.children).filter(c => c.tagName === 'TD');
            if (cells.length === 1 && cells[0].colSpan > 1) { tr.classList.add('zw-empty-row'); return; }
            let titled = false;
            cells.forEach((td, i) => {
                const label = heads[i] || '';
                td.dataset.label = label;
                const hasCheck = td.querySelector('input[type="checkbox"]') && td.textContent.trim() === '';
                const hasImg = td.querySelector('img') && td.textContent.trim() === '';
                const isActions = /^(actions?|aktionen)$/i.test(label) || (i === cells.length - 1 && td.querySelector('button, a') && td.textContent.trim().length < 3);
                if (hasCheck) { td.classList.add('zw-td-check'); td.dataset.label = ''; }
                else if (hasImg) { td.classList.add('zw-td-media'); td.dataset.label = ''; }
                else if (isActions) { td.classList.add('zw-td-actions'); td.dataset.label = ''; }
                else if (!titled && td.textContent.trim() !== '') { td.classList.add('zw-td-title'); titled = true; }
            });
        });
    });
})();
</script>

<script>
/*
 * Whole-row navigation for admin tables: clicking anywhere on a row opens the
 * item, exactly like its "view" (eye) or "edit" (pencil) button. Buttons,
 * links, checkboxes, selects and forms inside the row keep their own
 * behaviour. Ctrl/⌘-click or middle-click opens a new tab; Enter works too.
 * A row can name its target explicitly with data-row-href.
 */
(function () {
    const INTERACTIVE = 'a, button, input, select, textarea, label, form, summary, [data-no-row-click]';
    const targetFor = row => row.dataset.rowHref
        || row.querySelector('a[href]:has(> i.fa-eye)')?.href
        || row.querySelector('a[href]:has(> i.fa-pen)')?.href
        || row.querySelector('a[href]:not([target="_blank"]):not([href^="mailto:"]):not([href^="tel:"]):not([href^="#"])')?.href;

    document.querySelectorAll('main table tbody tr').forEach(row => {
        const href = targetFor(row);
        if (!href) return;
        row.classList.add('zw-row-link');
        row.tabIndex = 0;
        row.dataset.rowHref = href;

        const go = (e, newTab) => {
            if (e.target.closest(INTERACTIVE)) return;
            if (window.getSelection()?.toString()) return;   // let people copy text from the row
            if (newTab) window.open(href, '_blank'); else window.location.href = href;
        };
        row.addEventListener('click', e => go(e, e.ctrlKey || e.metaKey || e.shiftKey));
        row.addEventListener('auxclick', e => { if (e.button === 1) go(e, true); });
        row.addEventListener('keydown', e => { if (e.key === 'Enter' && e.target === row) go(e, false); });
    });
})();
</script>

@include('admin.partials.media-picker')

@stack('scripts')
</body>
</html>
