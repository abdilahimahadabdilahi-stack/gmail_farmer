<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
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
            $mailer = (string) config('mail.default');
            $mailerConfig = (array) config('mail.mailers.'.$mailer, []);
            $message = $exception->getMessage();
            $hint = null;

            if (str_contains($message, '535') || str_contains($message, '5.7.8') || str_contains($message, 'BadCredentials')) {
                $hint = 'Gmail rejected the SMTP credentials. Set MAIL_USERNAME to the full Gmail address and MAIL_PASSWORD to a 16-character Google App Password, then run php artisan config:clear.';
            }

            Log::error('Password reset verification email could not be sent.', [
                'email' => $user->email,
                'mailer' => $mailer,
                'host' => $mailerConfig['host'] ?? null,
                'port' => $mailerConfig['port'] ?? null,
                'encryption' => $mailerConfig['scheme'] ?? null,
                'hint' => $hint,
                'exception' => $exception,
            ]);

            throw ValidationException::withMessages([
                'email' => 'We could not send the verification code right now. Please try again shortly or contact support if the problem continues.',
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
