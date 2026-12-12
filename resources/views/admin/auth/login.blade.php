<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in | {{ \App\Models\Setting::get('site_name', 'Harry Zanzibar') }} Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css'])
    <style>
        :root { --blue: #3b9df3; --blue-dark: #1f7fd6; --soft: #eaf4fe; --line: #dbe5f0; --ink: #0f172a; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; background: #f1f6fc; color: var(--ink); }
        .wrap { display: grid; min-height: 100vh; grid-template-columns: 1fr; }
        @media (min-width: 1024px) { .wrap { grid-template-columns: 1.05fr 1fr; } }

        .hero { display: none; position: relative; overflow: hidden; margin: 1rem; border-radius: 1.75rem; padding: 3rem;
                color: #fff; background: linear-gradient(150deg, #2b8fe8 0%, #3b9df3 45%, #7cc4ff 100%); }
        @media (min-width: 1024px) { .hero { display: flex; flex-direction: column; justify-content: space-between; } }
        .hero::before, .hero::after { content: ''; position: absolute; border-radius: 9999px; background: rgba(255,255,255,.12); }
        .hero::before { width: 28rem; height: 28rem; right: -9rem; top: -9rem; }
        .hero::after  { width: 20rem; height: 20rem; left: -6rem; bottom: -7rem; background: rgba(255,255,255,.08); }
        .hero > * { position: relative; z-index: 1; }
        .mark { display: inline-flex; align-items: center; justify-content: center; width: 2.6rem; height: 2.6rem; border-radius: .85rem; background: #fff; color: var(--blue); font-size: 1.1rem; }
        .hero h2 { margin: 0; font-size: 2.4rem; line-height: 1.12; font-weight: 800; letter-spacing: -.03em; max-width: 26rem; }
        .hero p { margin: 1rem 0 0; max-width: 24rem; font-size: .98rem; line-height: 1.6; color: rgba(255,255,255,.85); }
        .chips { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 2rem; }
        .chip { display: inline-flex; align-items: center; gap: .5rem; padding: .55rem .9rem; border-radius: .8rem; background: rgba(255,255,255,.16); backdrop-filter: blur(6px); font-size: .82rem; font-weight: 600; }

        .side { display: flex; align-items: center; justify-content: center; padding: 2rem 1.25rem; }
        .card { width: 100%; max-width: 25rem; }
        .brand-sm { display: flex; align-items: center; gap: .65rem; margin-bottom: 2.25rem; }
        .brand-sm .mark { background: var(--blue); color: #fff; }
        @media (min-width: 1024px) { .brand-sm { display: none; } }
        .brand-sm div b { display: block; font-size: 1.1rem; font-weight: 800; }
        .brand-sm div span { display: block; font-size: .68rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: #8a97a8; }
        h1 { margin: 0; font-size: 1.85rem; font-weight: 800; letter-spacing: -.02em; }
        .lead { margin: .4rem 0 1.75rem; color: #64748b; font-size: .92rem; }
        label.f { display: block; margin-bottom: .4rem; font-size: .85rem; font-weight: 600; color: #334155; }
        .field { position: relative; margin-bottom: 1.1rem; }
        .field > i { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: .9rem; pointer-events: none; }
        .field input { width: 100%; height: 3.1rem; padding: 0 1rem 0 2.75rem; border-radius: .85rem; border: 1px solid var(--line); background: #fff;
                       font: inherit; font-size: .92rem; color: var(--ink); outline: none; transition: border-color .15s ease, box-shadow .15s ease; }
        .field input:focus { border-color: var(--blue); box-shadow: 0 0 0 4px rgba(59,157,243,.15); }
        .eye { position: absolute; right: .35rem; top: 50%; transform: translateY(-50%); width: 2.5rem; height: 2.5rem; border: 0; border-radius: .6rem;
               background: transparent; color: #94a3b8; cursor: pointer; }
        .eye:hover { background: var(--soft); color: var(--blue-dark); }
        .row { display: flex; align-items: center; justify-content: space-between; margin: .25rem 0 1.5rem; }
        .remember { display: flex; align-items: center; gap: .5rem; font-size: .85rem; color: #475569; cursor: pointer; }
        .remember input { width: 1rem; height: 1rem; accent-color: var(--blue); }
        .btn { width: 100%; height: 3.1rem; border: 0; border-radius: .85rem; background: var(--blue); color: #fff; font: inherit; font-size: .95rem; font-weight: 700;
               cursor: pointer; box-shadow: 0 10px 22px -10px rgba(59,157,243,.9); transition: background-color .15s ease, transform .15s ease; }
        .btn:hover { background: var(--blue-dark); transform: translateY(-1px); }
        .alert { display: flex; gap: .6rem; align-items: flex-start; margin-bottom: 1.25rem; padding: .8rem 1rem; border-radius: .85rem; background: #fdeeee; color: #c53030; font-size: .86rem; }
        .foot { margin-top: 2rem; text-align: center; font-size: .78rem; color: #94a3b8; }
        .foot a { color: var(--blue-dark); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
@php $siteName = \App\Models\Setting::get('site_name', 'Harry Zanzibar'); @endphp
<div class="wrap">
    <section class="hero" aria-hidden="true">
        <div style="display:flex; align-items:center; gap:.7rem;">
            <span class="mark"><i class="fa-solid fa-location-dot"></i></span>
            <span style="font-weight:800; font-size:1.1rem;">Harry Zanzibar</span>
        </div>
        <div>
            <h2>Manage tours, bookings and guests in one place.</h2>
            <p>Your admin panel for German-speaking private tours on Zanzibar — content, enquiries and analytics at a glance.</p>
            <div class="chips">
                <span class="chip"><i class="fa-regular fa-calendar-check"></i> Bookings</span>
                <span class="chip"><i class="fa-solid fa-umbrella-beach"></i> Tours</span>
                <span class="chip"><i class="fa-solid fa-chart-line"></i> Analytics</span>
            </div>
        </div>
        <div style="font-size:.8rem; color:rgba(255,255,255,.7);">&copy; {{ date('Y') }} {{ $siteName }}</div>
    </section>

    <section class="side">
        <div class="card">
            <div class="brand-sm">
                <span class="mark"><i class="fa-solid fa-location-dot"></i></span>
                <div><b>Harry Zanzibar</b><span>Admin Panel</span></div>
            </div>

            <h1>Welcome back</h1>
            <p class="lead">Sign in to continue to your dashboard.</p>

            @if ($errors->any())
                <div class="alert" role="alert"><i class="fa-solid fa-circle-exclamation" style="margin-top:.15rem;"></i><span>{{ $errors->first() }}</span></div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <label class="f" for="email">Email address</label>
                <div class="field">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com">
                </div>

                <label class="f" for="password">Password</label>
                <div class="field">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" required id="password" autocomplete="current-password" placeholder="••••••••" style="padding-right:3rem;">
                    <button type="button" id="toggle-password" class="eye" aria-label="Show password">
                        <i class="fa-regular fa-eye" id="toggle-password-icon"></i>
                    </button>
                </div>

                <div class="row">
                    <label class="remember"><input type="checkbox" name="remember"> Remember me</label>
                </div>

                <button type="submit" class="btn">Sign in</button>
            </form>

            <p class="foot"><a href="{{ route('home') }}"><i class="fa-solid fa-arrow-left" style="font-size:.7rem;"></i> Back to website</a></p>
        </div>
    </section>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('toggle-password');
    const toggleIcon = document.getElementById('toggle-password-icon');

    toggleButton.addEventListener('click', () => {
        const isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        toggleIcon.classList.toggle('fa-eye', !isHidden);
        toggleIcon.classList.toggle('fa-eye-slash', isHidden);
        toggleButton.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
    });
</script>
</body>
</html>
