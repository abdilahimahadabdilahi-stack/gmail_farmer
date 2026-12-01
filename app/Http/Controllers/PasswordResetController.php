<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    private const CODE_EXPIRY_MINUTES = 30;

    public function showRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendCode(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'No account was found with that email address.',
            ]);
        }

        $code = (string) random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($code), 'created_at' => now()]
        );

        try {
            Mail::to($user->email)->send(new PasswordResetCode($code, $user->name));
        } catch (\Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'email' => 'We could not send the verification email. Please check the mail configuration and try again.',
            ]);
        }

        return redirect()
            ->route('password.verify.form', ['email' => $user->email])
            ->with('status', 'A 6-digit verification code was sent to '.$user->email.'. It expires in '.self::CODE_EXPIRY_MINUTES.' minutes.');
    }

    public function showVerifyForm(Request $request)
    {
        return view('auth.reset-password', [
            'email' => old('email', $request->query('email')),
        ]);
    }

    public function reset(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->first();

        $isExpired = $record && $record->created_at
            ? Carbon::parse($record->created_at)->lt(now()->subMinutes(self::CODE_EXPIRY_MINUTES))
            : true;

        if (! $record || $isExpired || ! Hash::check($validated['code'], $record->token)) {
            throw ValidationException::withMessages([
                'code' => 'The verification code is invalid or has expired. Please request a new code.',
            ]);
        }

        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'No account was found with that email address.',
            ]);
        }

        $user->update(['password' => Hash::make($validated['password'])]);

        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        return redirect()
            ->route('login')
            ->with('success', 'Your password has been reset. You can now log in with your new password.');
    }
}
