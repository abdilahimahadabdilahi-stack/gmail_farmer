@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="mx-auto max-w-md border border-white/10 bg-slate-900/60 p-6">
    <h1 class="text-2xl font-bold">Create account</h1>

    <form class="mt-6 space-y-4" method="POST" action="{{ route('register') }}">
        @csrf

        <label class="block text-sm">
            Name
            <input name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('name')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </label>

        <label class="block text-sm">
            Username
            <input name="username" value="{{ old('username') }}" required class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('username')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </label>

        <label class="block text-sm">
            Email
            <input type="email" name="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('email')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </label>

        <label class="block text-sm">
            Phone number (optional)
            <input type="text" name="phone" value="{{ old('phone') }}" pattern="[0-9]{9,12}" placeholder="0612345678" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('phone')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </label>

        <label class="block text-sm">
            Role
            <select name="role" required class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
                <option value="user" {{ old('role', 'user') === 'user' ? 'selected' : '' }}>User</option>
                <option value="worker" {{ old('role') === 'worker' ? 'selected' : '' }}>Worker</option>
                <option value="client" {{ old('role') === 'client' ? 'selected' : '' }}>Client</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            @error('role')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </label>

        <label class="block text-sm">
            Password
            <input type="password" name="password" required class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('password')
                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </label>

        <label class="block text-sm">
            Confirm password
            <input type="password" name="password_confirmation" required class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <button class="w-full rounded-md bg-emerald-400 py-3 font-bold text-slate-950">Create account</button>
    </form>

    <p class="mt-4 text-center text-xs text-slate-400">
        New accounts are marked <span class="font-semibold text-amber-300">pending</span> until an admin reviews and approves them.
    </p>
</div>
@endsection