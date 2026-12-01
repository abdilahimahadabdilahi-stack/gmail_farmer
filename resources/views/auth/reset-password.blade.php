@extends('layouts.app')
@section('title', 'Reset password')
@section('content')
<div class="mx-auto max-w-md rounded-lg border border-white/10 bg-slate-900/60 p-6">
    <h1 class="text-2xl font-bold">Verify code and reset password</h1>
    <p class="mt-2 text-sm text-slate-400">
        Enter the 6-digit code sent to your Gmail address, then choose a new password. Codes expire after 30 minutes.
    </p>

    @if (session('status'))
        <div class="mt-4 rounded-md border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-300">
            {{ session('status') }}
        </div>
    @endif

    <form class="mt-6 space-y-4" method="POST" action="{{ route('password.verify') }}">
        @csrf

        <label class="block text-sm">
            Email address
            <input type="email" name="email" value="{{ old('email', $email) }}" required
                class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('email')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </label>

        <label class="block text-sm">
            Verification code
            <input type="text" name="code" value="{{ old('code') }}" required inputmode="numeric" pattern="[0-9]{6}"
                maxlength="6" placeholder="123456"
                class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-center text-lg tracking-[0.5em]">
            @error('code')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </label>

        <label class="block text-sm">
            New password
            <input type="password" name="password" required minlength="8"
                class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('password')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </label>

        <label class="block text-sm">
            Confirm new password
            <input type="password" name="password_confirmation" required minlength="8"
                class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <button class="w-full rounded-md bg-emerald-400 py-3 font-bold text-slate-950 transition hover:bg-emerald-300">
            Reset password
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-slate-400">
        <a href="{{ route('password.request') }}" class="text-emerald-400 hover:underline">Request a new code</a>
    </p>
</div>
@endsection
