@extends('layouts.app')

@section('title', 'Withdrawals')

@section('content')
    @php($withdrawalAmount = \App\Http\Controllers\WithdrawalController::WITHDRAWAL_AMOUNT)
    <div class="space-y-8">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-white/10 pb-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Payouts</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-white">Withdrawals</h1>
                <p class="mt-1 max-w-xl text-sm text-slate-400">
                    Request your payout and track every withdrawal in one place. Every request is a fixed $1.00 payout.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <div class="rounded-xl border border-white/10 bg-slate-900/70 px-4 py-3">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Available balance</p>
                    <p class="mt-1 text-2xl font-bold text-white">${{ number_format(auth()->user()->active_balance, 2) }}</p>
                </div>
                <div class="rounded-xl border border-emerald-400/25 bg-emerald-400/5 px-4 py-3">
                    <p class="text-xs font-medium uppercase tracking-wider text-emerald-200/80">Payout amount</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-300">${{ number_format($withdrawalAmount, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[380px_1fr]">
            <form method="POST" action="{{ route('withdrawals.store') }}"
                class="h-fit overflow-hidden rounded-2xl border border-white/10 bg-slate-900/60 shadow-xl shadow-emerald-950/20">
                @csrf
                <div class="border-b border-white/10 bg-gradient-to-br from-emerald-400/10 via-slate-900/40 to-sky-400/10 p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-bold text-white">Request payout</h2>
                            <p class="mt-1 text-sm text-slate-400">Fixed $1.00 cash-out per request.</p>
                        </div>
                        <span class="rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                            Exactly $1.00
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="rounded-md border border-amber-400/30 bg-amber-400/10 px-3 py-2 text-xs text-amber-200">
                        Withdrawal rule: each request must be exactly <strong>${{ number_format($withdrawalAmount, 2) }}</strong>.
                        Amounts below or above ${{ number_format($withdrawalAmount, 2) }} are rejected.
                    </div>

                    @if ($errors->any())
                        <div class="mt-4 rounded-md border border-red-500/30 bg-red-500/10 p-3 text-sm text-red-300">
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <label for="amount" class="mt-5 block text-sm text-slate-300">
                        Amount
                        <div class="mt-2 flex items-center rounded-md border border-white/10 bg-slate-950 px-3">
                            <span class="text-slate-400">$</span>
                            <input id="amount" type="number" step="0.01" min="{{ $withdrawalAmount }}" max="{{ $withdrawalAmount }}"
                                name="amount" value="{{ old('amount', number_format($withdrawalAmount, 2)) }}" required
                                readonly
                                class="w-full border-0 bg-transparent px-2 py-2 text-lg font-bold text-white focus:ring-0">
                        </div>
                        <span class="mt-1 block text-xs text-slate-500">The amount is fixed by the payout rule.</span>
                    </label>

                    <label for="payment_method" class="mt-5 block text-sm text-slate-300">
                        Payment method
                        <select id="payment_method" name="payment_method"
                            class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
                            <option value="Zaad" @selected(old('payment_method') === 'Zaad')>Zaad</option>
                            <option value="Edahab" @selected(old('payment_method') === 'Edahab')>Edahab</option>
                            <option value="EVC Plus" @selected(old('payment_method') === 'EVC Plus')>EVC Plus</option>
                        </select>
                    </label>

                    <label for="phone_number" class="mt-5 block text-sm text-slate-300">
                        Phone number
                        <input id="phone_number" type="text" name="phone_number" value="{{ old('phone_number') }}"
                            required pattern="[0-9]{9,12}" placeholder="063..."
                            class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
                        <span class="mt-1 block text-xs text-slate-500">Use the mobile money number that should receive the payout.</span>
                    </label>

                    <button type="submit"
                        class="mt-6 w-full rounded-md bg-emerald-400 py-3 font-bold text-slate-950 transition hover:bg-emerald-300">
                        Submit ${{ number_format($withdrawalAmount, 2) }} request
                    </button>

                    <div class="mt-4 grid grid-cols-3 gap-2 text-center text-[11px] font-medium text-slate-400">
                        <span class="rounded-md border border-white/10 bg-slate-950/60 px-2 py-1.5">Zaad</span>
                        <span class="rounded-md border border-white/10 bg-slate-950/60 px-2 py-1.5">Edahab</span>
                        <span class="rounded-md border border-white/10 bg-slate-950/60 px-2 py-1.5">EVC Plus</span>
                    </div>
                </div>
            </form>

            <div class="rounded-2xl border border-white/10 bg-slate-900/40 p-5">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">History</p>
                        <h2 class="mt-1 text-xl font-bold text-white">Withdrawal history</h2>
                    </div>
                    <p class="text-sm text-slate-400">{{ $withdrawals->total() }} request{{ $withdrawals->total() === 1 ? '' : 's' }}</p>
                </div>

                <div class="mt-4 overflow-x-auto rounded-lg border border-white/10">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-white/5 text-slate-400">
                            <tr>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3">Method</th>
                                <th class="px-4 py-3">Phone</th>
                                <th class="px-4 py-3">Date &amp; time</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php($withdrawalGroups = $withdrawals->getCollection()->groupBy(fn ($withdrawal) => $withdrawal->created_at?->format('Y-m-d') ?? 'unknown'))
                            @forelse ($withdrawalGroups as $day => $dayWithdrawals)
                                <tr class="border-t border-white/10 bg-slate-900/70">
                                    <td colspan="6" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-emerald-300">
                                        {{ $day === 'unknown' ? 'Unknown date' : \Illuminate\Support\Carbon::parse($day)->format('l, M d, Y') }}
                                        <span class="ml-2 font-medium normal-case tracking-normal text-slate-500">{{ $dayWithdrawals->count() }} request{{ $dayWithdrawals->count() === 1 ? '' : 's' }}</span>
                                    </td>
                                </tr>
                                @foreach ($dayWithdrawals as $withdrawal)
                                    <tr data-search-item class="border-t border-white/10">
                                        <td class="px-4 py-4 font-semibold text-white">${{ number_format($withdrawal->amount, 2) }}</td>
                                        <td class="px-4 py-4">
                                            <span class="rounded-full bg-sky-400/15 px-2 py-1 text-xs font-semibold text-sky-300">{{ $withdrawal->payment_method }}</span>
                                        </td>
                                        <td class="px-4 py-4">{{ $withdrawal->phone_number }}</td>
                                        <td class="px-4 py-4 text-xs text-slate-400">
                                            {{ $withdrawal->created_at?->format('M d, Y') }}<br>
                                            <span class="font-semibold text-slate-300">{{ $withdrawal->created_at?->format('h:i A') }}</span>
                                        </td>
                                        <td class="px-4 py-4">
                                            <span
                                                class="rounded-full px-2 py-1 text-xs font-medium {{ $withdrawal->status === 'paid'
                                                    ? 'bg-emerald-400/15 text-emerald-300'
                                                    : ($withdrawal->status === 'rejected'
                                                        ? 'bg-red-400/15 text-red-300'
                                                        : 'bg-amber-400/15 text-amber-300') }}">
                                                {{ $withdrawal->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4">
                                            @if ($withdrawal->status === 'pending')
                                                <div class="flex gap-2">
                                                    <a href="{{ route('withdrawals.edit', $withdrawal) }}"
                                                        class="text-sm text-sky-300 hover:underline">Edit</a>
                                                    <form method="POST" action="{{ route('withdrawals.destroy', $withdrawal) }}"
                                                        onsubmit="return confirm('Cancel this withdrawal and restore your balance?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-sm text-red-300 hover:underline">Cancel</button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-xs text-slate-500">Locked</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center">
                                        <p class="text-sm font-semibold text-slate-300">No withdrawal requests yet.</p>
                                        <p class="mt-1 text-xs text-slate-500">Your first $1.00 payout request will appear here.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $withdrawals->links() }}</div>
            </div>
        </div>
    </div>
@endsection
