@extends('layouts.app')

@section('title', 'Edit withdrawal')

@section('content')
    <div class="mx-auto max-w-xl rounded-lg border border-white/10 bg-slate-900/60 p-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Edit withdrawal</h1>
            <a href="{{ route('withdrawals.index') }}" class="text-sm text-slate-400 hover:text-white">
                Back
            </a>
        </div>

        <p class="mt-2 text-sm text-slate-400">
            Active balance: ${{ number_format(auth()->user()->active_balance, 2) }}
        </p>
        <div class="mt-3 rounded-md border border-amber-400/30 bg-amber-400/10 px-3 py-2 text-xs text-amber-200">
            Minimum withdrawal is <strong>$1.00</strong>. You can request $1.00 or more if your balance is sufficient.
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

        <form class="mt-6 space-y-4" method="POST" action="{{ route('withdrawals.update', $withdrawal) }}">
            @csrf
            @method('PUT')

            <label class="block text-sm">
                Amount (min $1.00)
                <input type="number" step="0.01" min="1" name="amount"
                    value="{{ old('amount', $withdrawal->amount) }}" required
                    class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
            </label>

            <label class="block text-sm">
                Payment method
                <select name="payment_method"
                    class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
                    @foreach (['Zaad', 'Edahab', 'EVC Plus'] as $method)
                        <option value="{{ $method }}"
                            @selected(old('payment_method', $withdrawal->payment_method) === $method)>
                            {{ $method }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block text-sm">
                Phone number
                <input type="text" name="phone_number" value="{{ old('phone_number', $withdrawal->phone_number) }}"
                    required pattern="[0-9]{9,12}"
                    class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="rounded-md bg-emerald-400 px-5 py-2.5 font-bold text-slate-950 transition hover:bg-emerald-300">
                    Save changes
                </button>
                <a href="{{ route('withdrawals.index') }}"
                    class="rounded-md border border-white/15 px-4 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/5">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection