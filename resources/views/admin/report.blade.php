@extends('layouts.app')
@section('title', 'Admin summary report')
@section('content')
<div class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-white/10 pb-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Admin report</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-white">Summary report</h1>
            <p class="mt-1 text-sm text-slate-400">Completed tasks and earnings generated across the platform.</p>
            <p class="mt-2 text-xs font-medium text-emerald-300">
                Report date: {{ $date ? \Illuminate\Support\Carbon::parse($date)->format('l, M d, Y') : 'All dates' }}
                <span class="text-slate-500">· Generated {{ now()->format('M d, Y h:i A') }}</span>
            </p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-white/15 px-4 py-2.5 text-sm font-semibold text-slate-200 hover:bg-white/5">Back to admin dashboard</a>
    </div>

    <form method="GET" action="{{ route('admin.report') }}" class="flex flex-wrap items-end gap-3 rounded-xl border border-white/10 bg-slate-900/50 p-4">
        <label for="date" class="text-sm text-slate-300">
            Report date
            <input id="date" type="date" name="date" value="{{ $date }}"
                class="mt-2 block rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
        </label>
        <button type="submit" class="rounded-md bg-emerald-400 px-4 py-2 text-sm font-bold text-slate-950 hover:bg-emerald-300">Apply filter</button>
        @if ($date)
            <a href="{{ route('admin.report') }}" class="rounded-md border border-white/15 px-4 py-2 text-sm font-semibold text-slate-200 hover:bg-white/5">Clear</a>
        @endif
        <p class="text-xs text-slate-500">Task counts, earnings, and records are filtered by the selected date. User and withdrawal totals remain all-time.</p>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-emerald-400/25 bg-emerald-400/5 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-emerald-200/80">Total tasks completed</p>
            <p class="mt-3 text-3xl font-bold text-emerald-300">{{ $report['total_tasks_completed'] }}</p>
            <p class="mt-1 text-xs text-slate-400">Approved submissions · {{ $date ? \Illuminate\Support\Carbon::parse($date)->format('M d, Y') : 'All dates' }}</p>
        </div>
        <div class="rounded-xl border border-emerald-400/25 bg-emerald-400/5 p-5">
            <p class="text-xs font-medium uppercase tracking-wider text-emerald-200/80">Total earnings generated</p>
            <p class="mt-3 text-3xl font-bold text-emerald-300">${{ number_format($report['total_earnings_generated'], 2) }}</p>
            <p class="mt-1 text-xs text-slate-400">Rewards credited · {{ $date ? \Illuminate\Support\Carbon::parse($date)->format('M d, Y') : 'All dates' }}</p>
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

    <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-white">Task earnings records</h2>
                <p class="mt-1 text-sm text-slate-400">
                    {{ $date ? 'Approved tasks recorded on '.$date : 'Latest 25 approved tasks across all dates' }}
                </p>
            </div>
            <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-300">{{ $taskRecords->count() }} record{{ $taskRecords->count() === 1 ? '' : 's' }}</span>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="text-slate-400">
                    <tr>
                        <th class="px-3 py-2">Date &amp; time</th>
                        <th class="px-3 py-2">User</th>
                        <th class="px-3 py-2">Platform</th>
                        <th class="px-3 py-2">Task</th>
                        <th class="px-3 py-2">Reward</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($taskRecords as $task)
                        <tr class="border-t border-white/10">
                            <td class="px-3 py-3 text-xs text-slate-400">
                                {{ $task->created_at?->format('M d, Y') }}<br>
                                <span class="font-semibold text-slate-300">{{ $task->created_at?->format('h:i A') }}</span>
                            </td>
                            <td class="px-3 py-3">
                                {{ $task->user?->name ?? 'Unknown user' }}
                                <span class="block text-xs text-slate-500">{{ $task->user?->email }}</span>
                            </td>
                            <td class="px-3 py-3">{{ $task->platform ?? 'Account task' }}</td>
                            <td class="px-3 py-3">
                                {{ $task->account_email }}
                                @if ($task->account_code)
                                    <span class="block text-xs text-slate-500">{{ $task->account_code }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-emerald-300">${{ number_format($task->reward_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-6 text-center text-slate-400">No approved tasks for the selected date.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @include('partials.fake-activity')
</div>
@endsection
