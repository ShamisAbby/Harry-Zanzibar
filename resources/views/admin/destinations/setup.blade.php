@extends('layouts.admin')

@section('title', 'Destinations')
@section('page-title', 'Destinations')

@section('content')
<div class="mx-auto max-w-2xl rounded-2xl bg-white p-8 text-center shadow-sm">
    <div class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-2xl bg-amber-50 text-2xl text-amber-500"><i class="fa-solid fa-database"></i></div>
    <h2 class="text-lg font-bold text-slate-800">One step left: create the destinations tables</h2>
    <p class="mt-2 text-sm text-slate-500">The new Destinations feature needs its database tables. Run these commands one at a time in the server terminal (SSH). It also brings over the four places from the home page.</p>
    <pre class="mt-5 overflow-x-auto rounded-xl bg-slate-900 p-4 text-left text-xs leading-relaxed text-slate-100">ssh -p 65002 u713307449@77.37.37.66
cd ~/domains/harrydeutscherreiseleiter.com/public_html
/opt/alt/php84/usr/bin/php artisan migrate --force</pre>
    <p class="mt-4 text-xs text-slate-400">Then reload this page.</p>
</div>
@endsection
