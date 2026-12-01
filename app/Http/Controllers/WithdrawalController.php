<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class WithdrawalController extends Controller
{
    private const PAYMENT_PREFIXES = [
        'Zaad' => '063',
        'Edahab' => '065',
        'EVC Plus' => '061',
    ];

    public const WITHDRAWAL_AMOUNT = 1.00;

    public function index(Request $request)
    {
        $withdrawals = $request->user()
            ->withdrawals()
            ->latest()
            ->paginate(10);

        return view('dashboard.withdrawals', compact('withdrawals'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateWithdrawalRequest($request);
        $this->validatePhonePrefix($validated['payment_method'], $validated['phone_number']);

        DB::transaction(function () use ($request, $validated) {
            /** @var User $user */
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();

            $amount = round((float) $validated['amount'], 2);
            $activeBalance = round((float) $user->active_balance, 2);

            if ($activeBalance < $amount) {
                throw ValidationException::withMessages([
                    'amount' => 'Insufficient active balance.',
                ]);
            }

            $user->decrement('active_balance', $amount);

            $user->withdrawals()->create([
                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'phone_number' => $validated['phone_number'],
                'status' => 'pending',
            ]);
        });

        return back()->with('success', 'Withdrawal request submitted.');
    }

    public function edit(Request $request, Withdrawal $withdrawal)
    {
        abort_unless($withdrawal->user_id === $request->user()->id, 403);
        abort_unless($withdrawal->status === 'pending', 409, 'Only pending withdrawals can be edited.');

        return view('dashboard.withdrawal-edit', compact('withdrawal'));
    }

    public function update(Request $request, Withdrawal $withdrawal)
    {
        abort_unless($withdrawal->user_id === $request->user()->id, 403);
        abort_unless($withdrawal->status === 'pending', 409, 'Only pending withdrawals can be updated.');

        $validated = $this->validateWithdrawalRequest($request);
        $this->validatePhonePrefix($validated['payment_method'], $validated['phone_number']);

        DB::transaction(function () use ($request, $withdrawal, $validated) {
            /** @var User $user */
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();

            $oldAmount = round((float) $withdrawal->amount, 2);
            $newAmount = round((float) $validated['amount'], 2);
            $difference = round($newAmount - $oldAmount, 2);
            $activeBalance = round((float) $user->active_balance, 2);

            if ($difference > 0 && $activeBalance < $difference) {
                throw ValidationException::withMessages([
                    'amount' => 'Insufficient active balance.',
                ]);
            }

            if ($difference > 0) {
                $user->decrement('active_balance', $difference);
            } elseif ($difference < 0) {
                $user->increment('active_balance', abs($difference));
            }

            $withdrawal->update([
                'amount' => $newAmount,
                'payment_method' => $validated['payment_method'],
                'phone_number' => $validated['phone_number'],
            ]);
        });

        return redirect()->route('withdrawals.index')->with('success', 'Withdrawal updated.');
    }

    public function destroy(Request $request, Withdrawal $withdrawal)
    {
        abort_unless($withdrawal->user_id === $request->user()->id, 403);
        abort_unless($withdrawal->status === 'pending', 409, 'Paid or rejected withdrawals cannot be deleted.');

        DB::transaction(function () use ($request, $withdrawal) {
            /** @var User $user */
            $user = User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();

            $amount = round((float) $withdrawal->amount, 2);
            $user->increment('active_balance', $amount);
            $withdrawal->delete();
        });

        return redirect()->route('withdrawals.index')->with('success', 'Pending withdrawal cancelled and balance restored.');
    }

    private function validateWithdrawalRequest(Request $request): array
    {
        return $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:1'],
            'payment_method' => ['required', Rule::in(array_keys(self::PAYMENT_PREFIXES))],
            'phone_number' => ['required', 'string', 'regex:/^\d{9,12}$/'],
        ], [
            'amount.min' => 'Withdrawals are limited to exactly $1.00 per request.',
            'amount.max' => 'Withdrawals are limited to exactly $1.00 per request.',
        ]);
    }

    private function validatePhonePrefix(string $paymentMethod, string $phoneNumber): void
    {
        $requiredPrefix = self::PAYMENT_PREFIXES[$paymentMethod] ?? null;

        if ($requiredPrefix && ! str_starts_with($phoneNumber, $requiredPrefix)) {
            throw ValidationException::withMessages([
                'phone_number' => "{$paymentMethod} requires a phone number starting with {$requiredPrefix}.",
            ]);
        }
    }
}
