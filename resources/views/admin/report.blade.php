@extends('layouts.app')
@section('title', 'Admin summary report')
@section('content')
<div class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-white/10 pb-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Admin report</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-white">Summary report</h1>
            <p class="mt-1 text-sm text-slate-400">Completed tasks and earnings generated across the platform. Simulated demo activity is excluded.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-white/15 px-4 py-2.5 text-sm font-semibold text-slate-200 hover:bg-white/5">Back to admin dashboard</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-emerald-400/25 bg-emerald-400/5 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-emerald-200/80">Total tasks completed</p>
            <p class="mt-3 text-3xl font-bold text-emerald-300">{{ $report['total_tasks_completed'] }}</p>
            <p class="mt-1 text-xs text-slate-400">Approved submissions</p>
        </div>
        <div class="rounded-xl border border-emerald-400/25 bg-emerald-400/5 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-emerald-200/80">Total earnings generated</p>
            <p class="mt-3 text-3xl font-bold text-emerald-300">${{ number_format($report['total_earnings_generated'], 2) }}</p>
            <p class="mt-1 text-xs text-slate-400">Rewards credited to approved tasks</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Total withdrawn (paid)</p>
            <p class="mt-3 text-3xl font-bold text-white">${{ number_format($report['total_withdrawn'], 2) }}</p>
            <p class="mt-1 text-xs text-slate-400">Pending: ${{ number_format($report['pending_withdrawals'], 2) }}</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Users</p>
            <p class="mt-3 text-3xl font-bold text-white">{{ $report['total_users'] }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ $report['pending_users'] }} pending approval</p>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Pending tasks</p>
            <p class="mt-3 text-2xl font-bold text-amber-300">{{ $report['pending_tasks'] }}</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Rejected tasks</p>
            <p class="mt-3 text-2xl font-bold text-red-300">{{ $report['rejected_tasks'] }}</p>
        </div>
        <div class="rounded-xl border border-white/10 bg-slate-900/70 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Pending users</p>
            <p class="mt-3 text-2xl font-bold text-amber-300">{{ $report['pending_users'] }}</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
            <h2 class="text-base font-bold text-white">Completed tasks by platform</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-400">
                        <tr>
                            <th class="px-3 py-2">Platform</th>
                            <th class="px-3 py-2">Tasks</th>
                            <th class="px-3 py-2">Earnings</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($platformBreakdown as $row)
                            <tr class="border-t border-white/10">
                                <td class="px-3 py-3">{{ $row->platform_name }}</td>
                                <td class="px-3 py-3">{{ $row->total_tasks }}</td>
                                <td class="px-3 py-3 text-emerald-300">${{ number_format((float) $row->total_earnings, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-3 py-6 text-center text-slate-400">No approved tasks yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
            <h2 class="text-base font-bold text-white">Completed tasks by day</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-400">
                        <tr>
                            <th class="px-3 py-2">Day</th>
                            <th class="px-3 py-2">Tasks</th>
                            <th class="px-3 py-2">Earnings</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dailyBreakdown as $row)
                            <tr class="border-t border-white/10">
                                <td class="px-3 py-3">
                                    {{ $row->activity_day ? \Illuminate\Support\Carbon::parse($row->activity_day)->format('M d, Y') : 'Unknown' }}
                                </td>
                                <td class="px-3 py-3">{{ $row->total_tasks }}</td>
                                <td class="px-3 py-3 text-emerald-300">${{ number_format((float) $row->total_earnings, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-3 py-6 text-center text-slate-400">No approved tasks yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    @include('partials.fake-activity')
</div>
@endsection
