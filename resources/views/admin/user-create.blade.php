@extends('layouts.app')
@section('title', 'Create user')
@section('content')
<div class="mx-auto max-w-xl rounded-lg border border-white/10 bg-slate-900/60 p-6">
    <h1 class="text-2xl font-bold">Create user</h1>
    <p class="mt-1 text-sm text-slate-400">Create a new account and assign its role directly from the admin panel.</p>

    <form class="mt-6 space-y-4" method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <label class="block text-sm">Name
            <input name="name" value="{{ old('name') }}" required maxlength="100" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('name')<span class="mt-1 block text-xs text-red-300">{{ $message }}</span>@enderror
        </label>

        <label class="block text-sm">Username
            <input name="username" value="{{ old('username') }}" required maxlength="30" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('username')<span class="mt-1 block text-xs text-red-300">{{ $message }}</span>@enderror
        </label>

        <label class="block text-sm">Email
            <input type="email" name="email" value="{{ old('email') }}" required maxlength="255" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('email')<span class="mt-1 block text-xs text-red-300">{{ $message }}</span>@enderror
        </label>

        <label class="block text-sm">Phone
            <input type="text" name="phone" value="{{ old('phone') }}" pattern="[0-9]{9,12}" placeholder="0612345678" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('phone')<span class="mt-1 block text-xs text-red-300">{{ $message }}</span>@enderror
        </label>

        <label class="block text-sm">Role
            <select name="role" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
                <option value="user" @selected(old('role') === 'user')>User</option>
                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
            </select>
            @error('role')<span class="mt-1 block text-xs text-red-300">{{ $message }}</span>@enderror
        </label>

        <label class="block text-sm">Approval status
            <select name="status" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
                @foreach (['pending', 'approved', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(old('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            @error('status')<span class="mt-1 block text-xs text-red-300">{{ $message }}</span>@enderror
        </label>

        <label class="block text-sm">Password
            <input type="password" name="password" required minlength="8" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            @error('password')<span class="mt-1 block text-xs text-red-300">{{ $message }}</span>@enderror
        </label>

        <label class="block text-sm">Confirm password
            <input type="password" name="password_confirmation" required minlength="8" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <div class="flex flex-wrap items-center gap-3">
            <button class="rounded-md bg-emerald-400 px-5 py-2.5 font-bold text-slate-950">Create user</button>
            <a href="{{ route('admin.users.index') }}" class="rounded-md border border-white/10 px-5 py-2.5 text-sm text-slate-300 hover:bg-white/5">Cancel</a>
        </div>
    </form>
</div>
@endsection
