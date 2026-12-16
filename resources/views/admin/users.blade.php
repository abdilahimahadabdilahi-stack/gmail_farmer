@extends('layouts.app')
@section('title', 'Users')
@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-white/10 pb-5">
        <div>
            <h1 class="text-3xl font-bold">Users</h1>
            <p class="mt-1 text-sm text-slate-400">
                Search all accounts by name, email, phone, role, or status. Pending/unapproved users are highlighted.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.users.create') }}"
                class="rounded-lg bg-emerald-400 px-4 py-2 text-sm font-bold text-slate-950 hover:bg-emerald-300">
                Create user
            </a>
            <a href="{{ route('admin.users.index', ['status' => 'pending']) }}"
                class="rounded-lg border border-amber-400/30 bg-amber-400/10 px-4 py-2 text-sm font-semibold text-amber-300 hover:bg-amber-400/20">
                Pending users: {{ $pendingUsers }}
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-end gap-3 rounded-lg border border-white/10 bg-slate-900/60 p-4">
        <label class="min-w-56 flex-1 text-sm">
            <span class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-400">Search</span>
            <input type="search" name="q" value="{{ $search }}" placeholder="Name, email, phone, role, or status"
                class="w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>
        <label class="text-sm">
            <span class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-400">Status</span>
            <select name="status" class="rounded-md border border-white/10 bg-slate-950 px-3 py-2">
                <option value="">All statuses</option>
                @foreach (['pending', 'approved', 'rejected'] as $option)
                    <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst($option) }}</option>
                @endforeach
            </select>
        </label>
        <button class="rounded-md bg-emerald-400 px-4 py-2 text-sm font-bold text-slate-950 hover:bg-emerald-300">Filter</button>
        @if ($search !== '' || $status !== '')
            <a href="{{ route('admin.users.index') }}" class="rounded-md border border-white/15 px-4 py-2 text-sm text-slate-300 hover:bg-white/5">Clear</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-lg border border-white/10">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 text-slate-400">
                <tr>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Username</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Balance</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr data-search-item class="border-t border-white/10">
                        <td class="px-4 py-4">
                            <span class="font-bold">{{ $user->name }}</span><br>
                            <span class="text-slate-400">{{ $user->email }}</span>
                        </td>
                        <td class="px-4 py-4">{{ $user->username }}</td>
                        <td class="px-4 py-4">{{ $user->phone ?? '—' }}</td>
                        <td class="px-4 py-4">
                            <span class="rounded-full px-2 py-1 {{ $user->role === 'admin' ? 'bg-sky-400/15 text-sky-300' : 'bg-white/5 text-slate-300' }}">{{ $user->role }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $user->status === 'approved' ? 'bg-emerald-400/15 text-emerald-300' : ($user->status === 'rejected' ? 'bg-red-400/15 text-red-300' : 'bg-amber-400/15 text-amber-300') }}">
                                {{ $user->status ?? 'approved' }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-emerald-300">${{ number_format($user->active_balance, 2) }}</td>
                        <td class="px-4 py-4">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-sm text-sky-300">Edit</a>
                                @if (($user->status ?? 'approved') === 'pending')
                                    <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                        @csrf
                                        <button class="text-sm text-emerald-300">Approve</button>
                                    </form>
                                @endif
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user and all associated records?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-sm text-red-300">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-slate-400">No users match your search.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $users->links() }}</div>
</div>
@endsection
