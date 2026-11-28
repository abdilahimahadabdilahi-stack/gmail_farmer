@extends('layouts.app')
@section('title', 'Users')
@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Administration</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-white">Users</h1>
        </div>
        <span class="rounded-lg border border-white/10 bg-slate-900/70 px-3.5 py-2 text-xs font-medium text-slate-300">
            Total shown: <strong class="text-white">{{ $users->total() }}</strong>
        </span>
    </div>

    <div class="overflow-x-auto rounded-xl border border-white/10 bg-slate-900/60">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 bg-white/5 text-xs uppercase tracking-wider text-slate-400">
                <tr>
                    <th class="px-4 py-3.5">User</th>
                    <th class="px-4 py-3.5">Username</th>
                    <th class="px-4 py-3.5">Role</th>
                    <th class="px-4 py-3.5">Balance</th>
                    <th class="px-4 py-3.5">Referral code</th>
                    <th class="px-4 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach($users as $user)
                    <tr class="transition hover:bg-white/[0.03]">
                        <td class="px-4 py-4">
                            <div class="font-bold text-white">{{ $user->name }}</div>
                            <div class="text-xs text-slate-400">{{ $user->email }}</div>
                        </td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-300">{{ $user->username }}</td>
                        <td class="px-4 py-4">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $user->role === 'admin' ? 'bg-sky-400/15 text-sky-300' : ($user->role === 'worker' ? 'bg-emerald-400/15 text-emerald-300' : ($user->role === 'client' ? 'bg-amber-400/15 text-amber-300' : 'bg-white/10 text-slate-300')) }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-semibold text-emerald-300">${{ number_format($user->active_balance, 2) }}</td>
                        <td class="px-4 py-4 font-mono text-xs text-slate-300">{{ $user->referral_code }}</td>
                        <td class="px-4 py-4 text-right">
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-xs font-semibold text-sky-300 hover:text-sky-200 hover:underline">
                                    Edit
                                </a>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user and all associated records?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-300 hover:text-red-200 hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-5">
        {{ $users->links() }}
    </div>
</div>
@endsection