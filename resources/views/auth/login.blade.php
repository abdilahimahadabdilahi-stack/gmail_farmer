@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<div class="mx-auto max-w-md border border-white/10 bg-slate-900/60 p-6">
    <h1 class="text-2xl font-bold">Welcome back</h1>
    <p class="mt-2 text-sm text-slate-400">Log in to continue managing your tasks and withdrawals.</p>

    <form class="mt-6 space-y-4" method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="block text-sm">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="email"
                class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('email')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm">Password</label>
            <div class="relative mt-2">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 pr-16">
                <button type="button"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-xs font-semibold uppercase tracking-wide text-emerald-400 transition hover:text-emerald-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400"
                    data-password-toggle="password" aria-controls="password" aria-pressed="false"
                    aria-label="Show password" data-show-label="Show" data-hide-label="Hide">
                    <span data-password-toggle-label>Show</span>
                </button>
            </div>
            @error('password')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between gap-3">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember">Remember me
            </label>
            <a href="{{ route('password.request') }}" class="text-sm text-emerald-400 hover:underline">Forgot password?</a>
        </div>

        <button class="w-full rounded-md bg-emerald-400 py-3 font-bold text-slate-950">Log in</button>
    </form>

    <p class="mt-4 text-center text-xs text-slate-400">Forgot password verification is sent to your registered Gmail address.</p>
</div>
@endsection
