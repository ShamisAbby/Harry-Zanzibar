@extends('layouts.admin')

@section('title', 'My Profile')
@section('page-title', 'My Profile')

@push('head')
<style>
    .pf-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; align-items: start; }
    @media (min-width: 1024px) { .pf-grid { grid-template-columns: 20rem minmax(0, 1fr); } }
    .pf-card { background: #fff; border: 1px solid var(--zw-line); border-radius: 1.1rem; padding: 1.5rem; }
    .pf-cover { height: 5.5rem; margin: -1.5rem -1.5rem 0; border-radius: 1.1rem 1.1rem 0 0; background: linear-gradient(135deg, #3b9df3, #7cc4ff); }
    .pf-ava { width: 6.5rem; height: 6.5rem; margin: -3.25rem auto 0; border-radius: 1.6rem; border: 4px solid #fff; overflow: hidden;
              display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--zw-blue), #7cc4ff);
              color: #fff; font-size: 2rem; font-weight: 800; box-shadow: 0 10px 24px -12px rgba(59,157,243,.7); }
    .pf-ava img { width: 100%; height: 100%; object-fit: cover; }
    .pf-row { display: flex; align-items: center; gap: .75rem; padding: .7rem 0; border-top: 1px solid var(--zw-line); font-size: .85rem; color: #475569; }
    .pf-row i { width: 1.1rem; text-align: center; color: var(--zw-blue); }
    .pf-h { font-size: 1rem; font-weight: 700; color: var(--zw-ink); }
    .pf-sub { font-size: .8rem; color: #94a3b8; margin-top: .15rem; }
    .pf-field label { display: block; margin-bottom: .35rem; font-size: .85rem; font-weight: 500; color: #475569; }
    .pf-field input { width: 100%; border: 1px solid #dbe5f0; border-radius: .7rem; padding: .6rem .85rem; font-size: .9rem; }
    .pf-err { margin-top: .3rem; font-size: .78rem; color: #dc2626; }
    [data-theme="dark"] .pf-card { background: #131c2e; }
    [data-theme="dark"] .pf-ava { border-color: #131c2e; }
</style>
@endpush

@section('content')
<div class="pf-grid">
    {{-- Summary card --}}
    <div class="pf-card text-center">
        <div class="pf-cover"></div>
        <div class="pf-ava">
            @if ($user->avatar_url)
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}">
            @else
                {{ $user->initials }}
            @endif
        </div>
        <h2 class="mt-3 text-lg font-extrabold text-slate-800">{{ $user->name }}</h2>
        <p class="text-sm text-slate-400">{{ \Illuminate\Support\Str::headline($user->roles->first()?->name ?? 'Admin') }}</p>
        <div class="mt-5 text-left">
            <div class="pf-row"><i class="fa-regular fa-envelope"></i><span class="truncate">{{ $user->email }}</span></div>
            <div class="pf-row"><i class="fa-solid fa-phone"></i><span>{{ $user->phone ?: 'No phone number added' }}</span></div>
            <div class="pf-row"><i class="fa-regular fa-calendar"></i><span>Member since {{ $user->created_at?->locale('en')->isoFormat('MMMM YYYY') }}</span></div>
        </div>
    </div>

    <div class="space-y-6">
        {{-- Personal details --}}
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="pf-card">
            @csrf @method('PUT')
            <h3 class="pf-h">Personal details</h3>
            <p class="pf-sub">Your name and picture are shown in the admin panel.</p>

            <div class="mt-5">
                <x-admin.media-field name="avatar" label="Profile picture" :value="$user->avatar" help="Square photos look best (at least 256 × 256 px, max 4 MB)." />
                @error('avatar')<p class="pf-err">{{ $message }}</p>@enderror
                @if ($user->avatar)
                    <label class="mt-3 inline-flex items-center gap-2 text-sm text-slate-500">
                        <input type="checkbox" name="remove_avatar" value="1"> Remove my profile picture
                    </label>
                @endif
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="pf-field">
                    <label for="pf-name">Full name</label>
                    <input type="text" id="pf-name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                    @error('name')<p class="pf-err">{{ $message }}</p>@enderror
                </div>
                <div class="pf-field">
                    <label for="pf-email">Email address</label>
                    <input type="email" id="pf-email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                    <p class="mt-1 text-xs text-slate-400">You sign in with this email.</p>
                    @error('email')<p class="pf-err">{{ $message }}</p>@enderror
                </div>
                <div class="pf-field">
                    <label for="pf-phone">Phone number <span class="text-slate-400">(optional)</span></label>
                    <input type="tel" id="pf-phone" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" placeholder="+255 …">
                    @error('phone')<p class="pf-err">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">Save changes</button>
            </div>
        </form>

        {{-- Password --}}
        <form method="POST" action="{{ route('admin.profile.password') }}" class="pf-card scroll-mt-28" id="password">
            @csrf @method('PUT')
            <h3 class="pf-h">Change password</h3>
            <p class="pf-sub">At least 8 characters, with letters and numbers.</p>

            <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="pf-field">
                    <label for="pf-current">Current password</label>
                    <input type="password" id="pf-current" name="current_password" required autocomplete="current-password">
                    @error('current_password')<p class="pf-err">{{ $message }}</p>@enderror
                </div>
                <div class="pf-field">
                    <label for="pf-new">New password</label>
                    <input type="password" id="pf-new" name="password" required autocomplete="new-password">
                    @error('password')<p class="pf-err">{{ $message }}</p>@enderror
                </div>
                <div class="pf-field">
                    <label for="pf-confirm">Confirm new password</label>
                    <input type="password" id="pf-confirm" name="password_confirmation" required autocomplete="new-password">
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="rounded-lg bg-slate-800 px-6 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">Update password</button>
            </div>
        </form>
    </div>
</div>
@endsection
