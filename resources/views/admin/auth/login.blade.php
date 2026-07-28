<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | {{ \App\Models\Setting::get('site_name', 'Harry Zanzibar') }} Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css'])
    <style>
        :root {
            --zanzibar-primary: {{ \App\Models\Setting::get('color_primary', '#0E7490') }};
            --zanzibar-secondary: {{ \App\Models\Setting::get('color_secondary', '#F4B942') }};
            --zanzibar-accent: {{ \App\Models\Setting::get('color_accent', '#0F172A') }};
        }
    </style>
</head>
<body class="flex min-h-screen items-center justify-center bg-[var(--zanzibar-accent)] px-4 font-sans"
      style="background-image: radial-gradient(circle at top, rgba(14,124,134,0.35), transparent 60%);">

    <div class="w-full max-w-sm">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[var(--zanzibar-primary)]">
                <i class="fa-solid fa-water text-2xl text-white"></i>
            </div>
            <h1 class="text-xl font-bold text-white">{{ \App\Models\Setting::get('site_name', 'Harry Zanzibar') }}</h1>
            <p class="text-sm text-white/60">Admin-Anmeldung</p>
        </div>

        <div class="rounded-xl bg-white p-8 shadow-2xl">
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">E-Mail-Adresse</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--zanzibar-primary)]/20">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Passwort</label>
                    <div class="relative">
                        <input type="password" name="password" required id="password"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 pr-10 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none focus:ring-2 focus:ring-[var(--zanzibar-primary)]/20">
                        <button type="button" id="toggle-password" aria-label="Passwort anzeigen"
                                class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-slate-400 hover:text-slate-600">
                            <i class="fa-solid fa-eye" id="toggle-password-icon"></i>
                        </button>
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    Angemeldet bleiben
                </label>
                <button type="submit"
                        class="w-full rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2.5 text-sm font-semibold text-white transition hover:opacity-90">
                    Anmelden
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-white/40">&copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'Harry Zanzibar') }}</p>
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
            toggleButton.setAttribute('aria-label', isHidden ? 'Passwort verbergen' : 'Passwort anzeigen');
        });
    </script>
</body>
</html>
