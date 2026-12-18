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

        $mailer = (string) config('mail.default');
        $mailerConfig = (array) config('mail.mailers.'.$mailer, []);
        $mailUsername = (string) ($mailerConfig['username'] ?? '');
        $mailPassword = (string) ($mailerConfig['password'] ?? '');
        $fromAddress = (string) config('mail.from.address');
        $placeholderValues = [
            'your-real-gmail-address@gmail.com',
            'your-16-character-google-app-password',
            'hello@example.com',
            null,
            '',
        ];

        if ($mailer === 'smtp' && (
            in_array($mailUsername, $placeholderValues, true)
            || in_array($mailPassword, $placeholderValues, true)
            || in_array($fromAddress, $placeholderValues, true)
        )) {
            Log::error('Password reset verification email is not configured.', [
                'email' => $user->email,
                'mailer' => $mailer,
                'host' => $mailerConfig['host'] ?? null,
                'port' => $mailerConfig['port'] ?? null,
                'encryption' => $mailerConfig['scheme'] ?? null,
                'username_configured' => $mailUsername !== '' && ! in_array($mailUsername, $placeholderValues, true),
                'password_configured' => $mailPassword !== '' && ! in_array($mailPassword, $placeholderValues, true),
                'from_configured' => $fromAddress !== '' && ! in_array($fromAddress, $placeholderValues, true),
                'hint' => 'Configure MAIL_HOST/PORT/USERNAME/PASSWORD/ENCRYPTION and MAIL_FROM_ADDRESS with a real Gmail account and Google App Password, then run php artisan config:clear.',
            ]);

            throw ValidationException::withMessages([
                'email' => 'We could not send the verification code right now. Please try again shortly or contact support if the problem continues.',
            ]);
        }

        try {
            Mail::to($user->email)->send(new PasswordResetCode($code, $user->name));
        } catch (\Throwable $exception) {
            $message = $exception->getMessage();
            $hint = null;

            if (str_contains($message, '535') || str_contains($message, '5.7.8') || str_contains($message, 'BadCredentials') || str_contains($message, 'Username and Password not accepted')) {
                $hint = 'Gmail rejected the SMTP credentials. Use the full Gmail address as MAIL_USERNAME/MAIL_FROM_ADDRESS and a 16-character Google App Password (2-Step Verification required) as MAIL_PASSWORD, then run php artisan config:clear.';
            } elseif (str_contains($message, 'Connection could not be established') || str_contains($message, 'Connection refused') || str_contains($message, 'timed out')) {
                $hint = 'The application could not reach the SMTP server. Verify MAIL_HOST/MAIL_PORT/MAIL_ENCRYPTION and outbound SMTP access on the server.';
            }

            Log::error('Password reset verification email could not be sent.', [
                'email' => $user->email,
                'mailer' => $mailer,
                'host' => $mailerConfig['host'] ?? null,
                'port' => $mailerConfig['port'] ?? null,
                'encryption' => $mailerConfig['scheme'] ?? null,
                'username_configured' => $mailUsername !== '',
                'from_address' => $fromAddress,
                'hint' => $hint,
                'exception_message' => $message,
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
