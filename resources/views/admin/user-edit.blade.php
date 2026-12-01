@extends('layouts.app')
@section('title', 'Edit user')
@section('content')
<div class="mx-auto max-w-xl rounded-lg border border-white/10 bg-slate-900/60 p-6">
    <h1 class="text-2xl font-bold">Edit user</h1>
    <form class="mt-6 space-y-4" method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <label class="block text-sm">Name
            <input name="name" value="{{ old('name', $user->name) }}" required class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <label class="block text-sm">Username
            <input name="username" value="{{ old('username', ltrim($user->username, '@')) }}" required class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <label class="block text-sm">Email
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <label class="block text-sm">Phone
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" pattern="[0-9]{9,12}" placeholder="0612345678" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <label class="block text-sm">Role
            <select name="role" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
                <option value="user" @selected(old('role', $user->role) === 'user')>User</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select>
        </label>

        <label class="block text-sm">Approval status
            <select name="status" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
                @foreach (['pending', 'approved', 'rejected'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $user->status ?? 'approved') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </label>

        <label class="block text-sm">Active balance
            <input type="number" step="0.01" min="0" name="active_balance" value="{{ old('active_balance', $user->active_balance) }}" required class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <label class="block text-sm">New password <span class="text-slate-400">(optional)</span>
            <input type="password" name="password" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <button class="rounded-md bg-emerald-400 px-5 py-2.5 font-bold text-slate-950">Save changes</button>
    </form>
</div>
@endsection
