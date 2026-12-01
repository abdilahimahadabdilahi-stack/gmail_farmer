<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'shaqo-yar')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/shaqo-yar-mark.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="fixed inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,.12),transparent_34%),radial-gradient(circle_at_bottom_right,_rgba(14,165,233,.10),transparent_30%)]"></div>
    <nav class="border-b border-white/10 bg-slate-950/80 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold tracking-tight">
                <img src="{{ asset(config('site.logo')) }}" alt="shaqo-yar" class="h-9 w-auto">
            </a>
            @unless(request()->routeIs('login*', 'register*', 'password.*'))
                @include('partials.search')
            @endunless
            @auth
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('dashboard') }}" class="text-slate-300 hover:text-white">Dashboard</a>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.tasks.index') }}" class="text-slate-300 hover:text-white">Tasks</a>
                        <a href="{{ route('admin.withdrawals.index') }}" class="text-slate-300 hover:text-white">Withdrawals</a>
                        <a href="{{ route('admin.users.index') }}" class="text-slate-300 hover:text-white">Users</a>
                        <a href="{{ route('admin.report') }}" class="text-slate-300 hover:text-white">Report</a>
                        <a href="{{ route('admin.social-links.index') }}" class="text-slate-300 hover:text-white">Social Links</a>
                    @else
                        <a href="{{ route('tasks.index') }}" class="text-slate-300 hover:text-white">Tasks</a>
                        <a href="{{ route('social-links.edit') }}" class="text-slate-300 hover:text-white">My Social Links</a>
                        <a href="{{ route('withdrawals.index') }}" class="text-slate-300 hover:text-white">Withdrawals</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-md border border-white/10 px-3 py-1.5 hover:bg-white/5">Log out</button></form>
                </div>
            @else
                <div class="flex gap-2"><a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm">Log in</a><a href="{{ route('register') }}" class="rounded-md bg-emerald-400 px-3 py-2 text-sm font-semibold text-slate-950">Register</a></div>
            @endauth
        </div>
    </nav>
    <main class="mx-auto max-w-7xl px-4 py-8">
        @if(session('success'))<div class="mb-6 rounded-md border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-300">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="mb-6 rounded-md border border-red-400/30 bg-red-400/10 px-4 py-3 text-sm text-red-300"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</body>
</html>