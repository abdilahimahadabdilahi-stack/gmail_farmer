@extends('layouts.app')
@section('title', 'Forgot password')
@section('content')
<div class="mx-auto max-w-md rounded-lg border border-white/10 bg-slate-900/60 p-6">
    <h1 class="text-2xl font-bold">Forgot password</h1>
    <p class="mt-2 text-sm text-slate-400">
        Enter the Gmail address registered on your account. We will send a 6-digit verification code to that email.
    </p>

    @if (session('status'))
        <div class="mt-4 rounded-md border border-emerald-400/30 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-300">
            {{ session('status') }}
        </div>
    @endif

    <form class="mt-6 space-y-4" method="POST" action="{{ route('password.email') }}">
        @csrf

        <label class="block text-sm">
            Email address
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                placeholder="you@gmail.com"
                class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('email')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </label>

        <button class="w-full rounded-md bg-emerald-400 py-3 font-bold text-slate-950 transition hover:bg-emerald-300">
            Send verification code
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-slate-400">
        <a href="{{ route('login') }}" class="text-emerald-400 hover:underline">Back to log in</a>
    </p>
</div>
@endsection
