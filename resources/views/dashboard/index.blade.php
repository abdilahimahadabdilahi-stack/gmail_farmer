@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-white/10 pb-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Welcome back</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-white">{{ auth()->user()->name }}</h1>
            <p class="mt-1 text-xs text-slate-400">
                Account Role:
                <span class="ml-1 inline-flex rounded-full bg-emerald-400/15 px-2.5 py-0.5 text-xs font-medium text-emerald-300">
                    {{ strtoupper(auth()->user()->role ?? 'user') }}
                </span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('withdrawals.index') }}" class="inline-flex items-center rounded-lg border border-white/15 bg-slate-900/80 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:border-white/30 hover:bg-slate-800">
                Withdrawals
            </a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Active balance</p>
            <p class="mt-3 text-3xl font-bold text-emerald-400">${{ number_format(auth()->user()->active_balance, 2) }}</p>
        </div>

        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">On hold</p>
            <p class="mt-3 text-3xl font-bold text-amber-300">${{ number_format($holdBalance, 2) }}</p>
        </div>

        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Tasks submitted</p>
            <p class="mt-3 text-3xl font-bold text-white">{{ auth()->user()->tasks()->count() }}</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Recent tasks</h2>
                <a href="{{ route('tasks.index') }}" class="text-xs font-medium text-emerald-400 hover:underline">View all</a>
            </div>

            @forelse($recentTasks as $task)
                <div data-search-item class="mb-2.5 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-white/10 bg-slate-950/60 px-4 py-3 last:mb-0">
                    <div class="min-w-0">
                        <span class="block max-w-full truncate text-sm text-slate-300">{{ $task->platform ? $task->platform.' · ' : '' }}{{ $task->proof_url ?: $task->account_code }}</span>
                        <span class="mt-1 block text-xs font-semibold text-emerald-300">Reward ${{ number_format($task->reward_amount, 2) }}{{ $task->status === 'pending' ? ' · on hold' : '' }}</span>
                        <span class="mt-1 block text-xs text-slate-500" title="{{ $task->created_at?->format('M d, Y h:i A') }}">Submitted {{ $task->created_at?->format('M d, Y') }} at {{ $task->created_at?->format('h:i A') }}</span>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $task->status === 'approved' ? 'bg-emerald-400/15 text-emerald-300' : ($task->status === 'rejected' ? 'bg-red-400/15 text-red-300' : 'bg-amber-400/15 text-amber-300') }}">
                        {{ $task->status }}
                    </span>
                </div>
            @empty
                <div class="rounded-lg border border-dashed border-white/10 p-6 text-center text-sm text-slate-400">
                    No tasks submitted yet.
                </div>
            @endforelse

            <a href="{{ route('tasks.index') }}" class="mb-2.5 flex flex-wrap items-center gap-3 rounded-lg border border-white/10 bg-slate-950/60 px-4 py-3 transition hover:border-emerald-400/30 hover:bg-slate-900/40">
                <span class="rounded-full bg-emerald-400/15 px-2.5 py-1 text-xs font-medium text-emerald-300">Active</span>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-red-400/15 text-red-300">
                    <svg viewBox="0 0 24 24" fill="currentColor" class="h-[18px] w-[18px]" aria-hidden="true">
                        <path d="M24 5.457v13.909c0 .904-.732 1.636-1.636 1.636h-3.819V11.73L12 16.64l-6.545-4.91v9.273H1.636A1.636 1.636 0 0 1 0 19.366V5.457c0-2.023 2.309-3.178 3.927-1.964L5.455 4.64 12 9.548l6.545-4.91 1.528-1.145C21.69 2.28 24 3.434 24 5.457Z"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <span class="block text-sm text-slate-300">Create Gmail</span>
                    <span class="mt-1 block text-xs text-slate-500">Gmail account setup.</span>
                </div>
            </a>

            <div class="mb-2.5 flex flex-wrap items-center gap-3 rounded-lg border border-white/10 bg-slate-950/60 px-4 py-3">
                <span class="rounded-full bg-slate-400/15 px-2.5 py-1 text-xs font-medium text-slate-300">Unactivated</span>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-sky-400/15 text-sky-300">
                    <svg viewBox="0 0 24 24" fill="currentColor" class="h-[18px] w-[18px]" aria-hidden="true">
                        <path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5H16V4.9c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.9V11H7.7v3h2.4v7h3.4Z"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <span class="block text-sm text-slate-300">Create Facebook</span>
                    <span class="mt-1 block text-xs text-slate-500">Facebook account setup.</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 rounded-lg border border-white/10 bg-slate-950/60 px-4 py-3">
                <span class="rounded-full bg-slate-400/15 px-2.5 py-1 text-xs font-medium text-slate-300">Unactivated</span>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-fuchsia-400/15 text-fuchsia-300">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-[18px] w-[18px]" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                        <circle cx="12" cy="12" r="4"></circle>
                        <circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"></circle>
                    </svg>
                </span>
                <div class="min-w-0">
                    <span class="block text-sm text-slate-300">Create Instagram</span>
                    <span class="mt-1 block text-xs text-slate-500">Instagram account setup.</span>
                </div>
            </div>
        </section>

        <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Recent withdrawals</h2>
                <a href="{{ route('withdrawals.index') }}" class="text-xs font-medium text-emerald-400 hover:underline">View all</a>
            </div>

            @forelse($recentWithdrawals as $withdrawal)
                <div data-search-item class="mb-2.5 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-white/10 bg-slate-950/60 px-4 py-3 last:mb-0">
                    <div class="min-w-0">
                        <span class="text-sm font-medium text-slate-200">${{ number_format($withdrawal->amount, 2) }} · {{ $withdrawal->payment_method }}</span>
                        <span class="mt-1 block text-xs text-slate-500">Requested {{ $withdrawal->created_at?->format('M d, Y') }} at {{ $withdrawal->created_at?->format('h:i A') }}</span>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $withdrawal->status === 'paid' ? 'bg-emerald-400/15 text-emerald-300' : ($withdrawal->status === 'rejected' ? 'bg-red-400/15 text-red-300' : 'bg-amber-400/15 text-amber-300') }}">
                        {{ $withdrawal->status }}
                    </span>
                </div>
            @empty
                <div class="rounded-lg border border-dashed border-white/10 p-6 text-center text-sm text-slate-400">
                    No withdrawals requested yet.
                </div>
            @endforelse
        </section>
    </div>

</div>
@endsection
