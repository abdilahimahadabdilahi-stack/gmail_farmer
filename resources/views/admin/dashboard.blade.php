@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="space-y-8">
    {{-- Header --}}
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
            <a href="{{ route('admin.report') }}"
               class="inline-flex items-center rounded-lg bg-emerald-400 px-4 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-emerald-300">
                Summary report
            </a>
            <a href="{{ route('admin.users.index', ['status' => 'pending']) }}"
               class="inline-flex items-center rounded-lg border border-white/15 bg-slate-900/80 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:border-white/30 hover:bg-slate-800">
                Pending users ({{ $stats['pending_users'] }})
            </a>
        </div>
    </div>

    {{-- 4 Stats Cards (Sida Admin Overview oo kale) --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Total users</p>
            <p class="mt-3 text-3xl font-bold text-white">{{ $stats['total_users'] }}</p>
        </div>

        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Pending approvals</p>
            <p class="mt-3 text-3xl font-bold text-amber-300">{{ $stats['pending_users'] }}</p>
        </div>

        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Tasks completed</p>
            <p class="mt-3 text-3xl font-bold text-emerald-400">{{ $stats['completed_tasks'] }}</p>
        </div>

        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Earnings generated</p>
            <p class="mt-3 text-3xl font-bold text-emerald-400">${{ number_format($stats['total_earnings'], 2) }}</p>
        </div>
    </div>

    {{-- Recent Tasks & Recent Withdrawals --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
        <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Recent tasks</h2>
                <a href="{{ route('tasks.index') }}" class="text-xs font-medium text-emerald-400 hover:underline">View all</a>
            </div>

            @forelse(auth()->user()->tasks()->latest()->take(5)->get() as $task)
                <div data-search-item class="mb-2.5 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-white/10 bg-slate-950/60 px-4 py-3 last:mb-0">
                    <div class="min-w-0">
                        <span class="block max-w-full truncate text-sm text-slate-300">{{ $task->proof_url }}</span>
                        <span class="mt-1 block text-xs text-slate-500" title="{{ $task->created_at?->format('M d, Y h:i A') }}">Submitted {{ $task->created_at?->format('M d, Y') }}</span>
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
        </section>

        <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Recent withdrawals</h2>
                <a href="{{ route('withdrawals.index') }}" class="text-xs font-medium text-emerald-400 hover:underline">View all</a>
            </div>

            @forelse(auth()->user()->withdrawals()->latest()->take(5)->get() as $withdrawal)
                <div data-search-item class="mb-2.5 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-white/10 bg-slate-950/60 px-4 py-3 last:mb-0">
                    <span class="text-sm font-medium text-slate-200">${{ number_format($withdrawal->amount, 2) }} · {{ $withdrawal->payment_method }}</span>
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

    <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-white">User social media links</h2>
                <p class="mt-1 text-sm text-slate-400">Read-only review of personal links submitted by members.</p>
            </div>
            <a href="{{ route('admin.social-links.index') }}" class="rounded-lg border border-white/15 bg-slate-900/80 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800">Review links ({{ $socialLinkCount }})</a>
        </div>

        <div class="mt-4 space-y-2">
            @forelse ($socialLinkUsers as $socialLinkUser)
                <div data-search-item class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-white/10 bg-slate-950/60 px-4 py-3">
                    <div class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-200">{{ $socialLinkUser->name }}</span>
                        <span class="block text-xs text-slate-500">{{ $socialLinkUser->email }}</span>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($socialLinkUser->socialLinks() as $socialLink)
                            <a href="{{ $socialLink->url }}" target="_blank" rel="noopener noreferrer"
                                class="rounded-full bg-sky-400/15 px-2.5 py-1 text-xs font-semibold text-sky-300 hover:underline">
                                {{ $socialLink->platform }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="rounded-lg border border-dashed border-white/10 p-6 text-center text-sm text-slate-400">No members have saved social media links yet.</p>
            @endforelse
        </div>
    </section>

    @include('partials.fake-activity')
</div>
@endsection