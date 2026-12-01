<?php

namespace Tests\Feature;

use App\Mail\PasswordResetCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_sends_a_verification_code_to_the_user_email(): void
    {
        Mail::fake();

        $user = User::factory()->create(['email' => 'member@gmail.com']);

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect(route('password.verify.form', ['email' => $user->email]));

        Mail::assertSent(PasswordResetCode::class, function (PasswordResetCode $mail) use ($user) {
            return $mail->hasTo($user->email) && strlen($mail->code) === 6;
        });

        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_user_can_reset_password_with_a_valid_code(): void
    {
        $user = User::factory()->create(['email' => 'member@gmail.com']);

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make('123456'),
            'created_at' => now(),
        ]);

        $this->post('/forgot-password/verify', [
            'email' => $user->email,
            'code' => '123456',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_expired_or_invalid_code_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'member@gmail.com']);

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make('123456'),
            'created_at' => now()->subMinutes(31),
        ]);

        $this->post('/forgot-password/verify', [
            'email' => $user->email,
            'code' => '123456',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHasErrors('code');

        $this->assertFalse(Hash::check('newpassword123', $user->fresh()->password));
    }

    public function test_mismatched_code_is_rejected_without_changing_the_password(): void
    {
        $user = User::factory()->create(['email' => 'member@gmail.com']);

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make('123456'),
            'created_at' => now(),
        ]);

        $this->post('/forgot-password/verify', [
            'email' => $user->email,
            'code' => '654321',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHasErrors('code');

        $this->assertFalse(Hash::check('newpassword123', $user->fresh()->password));
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_verification_code_is_not_sent_for_an_unknown_email(): void
    {
        Mail::fake();

        $this->post('/forgot-password', ['email' => 'missing@gmail.com'])
            ->assertSessionHasErrors('email');

        Mail::assertNothingSent();
    }
}
