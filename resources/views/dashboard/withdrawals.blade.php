@extends('layouts.app')

@section('title', 'Withdrawals')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[320px_1fr]">
        <form method="POST" action="{{ route('withdrawals.store') }}"
            class="h-fit rounded-lg border border-white/10 bg-slate-900/60 p-5">
            @csrf

            <h1 class="text-xl font-bold">Request withdrawal</h1>
            <p class="mt-2 text-sm text-slate-400">
                Balance: ${{ number_format(auth()->user()->active_balance, 2) }}
            </p>

            @if ($errors->any())
                <div class="mt-4 rounded-md border border-red-500/30 bg-red-500/10 p-3 text-sm text-red-300">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <label for="amount" class="mt-5 block text-sm">
                Amount
                <input id="amount" type="number" step="0.01" min="0.30" name="amount"
                    value="{{ old('amount') }}" required
                    class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
            </label>

            <label for="payment_method" class="mt-4 block text-sm">
                Payment method
                <select id="payment_method" name="payment_method"
                    class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
                    <option value="Zaad" @selected(old('payment_method') === 'Zaad')>Zaad</option>
                    <option value="Edahab" @selected(old('payment_method') === 'Edahab')>Edahab</option>
                    <option value="EVC Plus" @selected(old('payment_method') === 'EVC Plus')>EVC Plus</option>
                </select>
            </label>

            <label for="phone_number" class="mt-4 block text-sm">
                Phone number
                <input id="phone_number" type="text" name="phone_number" value="{{ old('phone_number') }}"
                    required pattern="[0-9]{9,12}" placeholder="063..."
                    class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
            </label>

            <button type="submit"
                class="mt-4 w-full rounded-md bg-emerald-400 py-2.5 font-bold text-slate-950 transition hover:bg-emerald-300">
                Submit request
            </button>
        </form>

        <div>
            <h2 class="mb-4 text-xl font-bold">Withdrawal history</h2>

            <div class="overflow-x-auto rounded-lg border border-white/10">
                <table class="w-full text-left text-sm">
                    <thead class="bg-white/5 text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Amount</th>
                            <th class="px-4 py-3">Method</th>
                            <th class="px-4 py-3">Phone</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($withdrawals as $withdrawal)
                            <tr class="border-t border-white/10">
                                <td class="px-4 py-4">${{ number_format($withdrawal->amount, 2) }}</td>
                                <td class="px-4 py-4">{{ $withdrawal->payment_method }}</td>
                                <td class="px-4 py-4">{{ $withdrawal->phone_number }}</td>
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
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-400">
                                    No withdrawal requests yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $withdrawals->links() }}</div>
        </div>
    </div>
@endsection