@extends('layouts.app')
@section('title', 'Pending withdrawals')
@section('content')
<h1 class="text-3xl font-bold">Pending withdrawals</h1>
<p class="mt-1 text-sm text-slate-400">Withdrawal requests are grouped by day, with exact request time. Each request is limited to exactly $1.00.</p>

<div class="mt-6 overflow-x-auto rounded-lg border border-white/10">
    <table class="w-full text-left text-sm">
        <thead class="bg-white/5 text-slate-400">
            <tr>
                <th class="px-4 py-3">User</th>
                <th class="px-4 py-3">Amount</th>
                <th class="px-4 py-3">Method</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Date &amp; time</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @php($withdrawalGroups = $withdrawals->getCollection()->groupBy(fn ($withdrawal) => $withdrawal->created_at?->format('Y-m-d') ?? 'unknown'))
            @forelse($withdrawalGroups as $day => $dayWithdrawals)
                <tr class="border-t border-white/10 bg-slate-900/70">
                    <td colspan="6" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-emerald-300">
                        {{ $day === 'unknown' ? 'Unknown date' : \Illuminate\Support\Carbon::parse($day)->format('l, M d, Y') }}
                    </td>
                </tr>
                @foreach($dayWithdrawals as $withdrawal)
                    <tr data-search-item class="border-t border-white/10">
                        <td class="px-4 py-4">{{ $withdrawal->user->name }}</td>
                        <td class="px-4 py-4 font-bold text-emerald-300">${{ number_format($withdrawal->amount, 2) }}</td>
                        <td class="px-4 py-4">{{ $withdrawal->payment_method }}</td>
                        <td class="px-4 py-4">{{ $withdrawal->phone_number }}</td>
                        <td class="px-4 py-4 text-xs text-slate-400">
                            {{ $withdrawal->created_at?->format('M d, Y') }}<br>
                            <span class="font-semibold text-slate-300">{{ $withdrawal->created_at?->format('h:i A') }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('admin.withdrawals.paid', $withdrawal) }}">
                                    @csrf
                                    <button class="rounded-md bg-emerald-400 px-3 py-2 text-xs font-bold text-slate-950">Mark paid</button>
                                </form>
                                <a href="{{ route('admin.withdrawals.edit', $withdrawal) }}" class="rounded-md border border-white/10 px-3 py-2 text-xs text-sky-300">Edit</a>
                                <form method="POST" action="{{ route('admin.withdrawals.destroy', $withdrawal) }}" onsubmit="return confirm('Delete this pending withdrawal and restore the balance?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md border border-red-400/20 px-3 py-2 text-xs text-red-300">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-slate-400">No pending withdrawals.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $withdrawals->links() }}</div>
@endsection
