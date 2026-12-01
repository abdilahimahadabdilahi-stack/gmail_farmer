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
            <a href="{{ route('tasks.index') }}" class="inline-flex items-center rounded-lg bg-emerald-400 px-4 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-emerald-300">
                Submit proof
            </a>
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

    <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">My profile</p>
                <h2 class="mt-1 text-base font-bold text-white">My social media links</h2>
                <p class="mt-1 text-sm text-slate-400">Save your personal TikTok, YouTube, Instagram, and Facebook profile links.</p>
            </div>
            <a href="{{ route('social-links.edit') }}" class="rounded-lg border border-white/15 bg-slate-900/80 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-slate-800">Manage my links</a>
        </div>

        @if (auth()->user()->socialLinks()->isNotEmpty())
            @include('partials.social-links', [
                'socialLinks' => auth()->user()->socialLinks(),
                'wrapperClass' => 'mt-4 flex flex-wrap gap-2',
                'linkClass' => 'inline-flex items-center gap-2 rounded-full border border-white/10 bg-slate-950/60 px-3 py-1.5 text-xs font-semibold text-slate-200 hover:border-emerald-400/40 hover:text-emerald-300',
            ])
        @else
            <div class="mt-4 rounded-lg border border-dashed border-white/10 p-6 text-center text-sm text-slate-400">
                No social media links saved yet.
            </div>
        @endif
    </section>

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
