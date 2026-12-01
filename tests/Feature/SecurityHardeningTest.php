<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_responses_include_security_headers(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_registration_cannot_mass_assign_privileged_fields(): void
    {
        $this->post('/register', [
            'name' => 'Security Test',
            'username' => 'securitytest',
            'email' => 'securitytest@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
            'status' => 'approved',
            'active_balance' => 9999,
            'hold_balance' => 9999,
            'referral_code' => 'HACKED',
            'referred_by' => 1,
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'securitytest@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertSame('pending', $user->status);
        $this->assertEquals(0, (float) $user->active_balance);
        $this->assertEquals(0, (float) $user->hold_balance);
        $this->assertNotSame('HACKED', $user->referral_code);
        $this->assertNull($user->referred_by);
    }

    public function test_withdrawal_form_includes_a_csrf_token(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/withdrawals')
            ->assertOk()
            ->assertSee('name="_token"', false);
    }

    public function test_withdrawal_status_and_owner_cannot_be_mass_assigned(): void
    {
        $user = User::factory()->create(['active_balance' => 5]);
        $other = User::factory()->create();

        $this->actingAs($user)
            ->post('/withdrawals', [
                'amount' => 1,
                'payment_method' => 'Zaad',
                'phone_number' => '0631234567',
                'status' => 'paid',
                'user_id' => $other->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('withdrawals', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }

    public function test_task_status_reward_and_owner_cannot_be_mass_assigned(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)
            ->post('/tasks', [
                'account_email' => 'example@gmail.com',
                'account_password' => 'ValidPass123!',
                'status' => 'approved',
                'reward_amount' => 999,
                'hold_credited' => false,
                'user_id' => $other->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'status' => 'pending',
            'reward_amount' => 0.25,
            'hold_credited' => true,
        ]);
    }

    public function test_task_proof_urls_must_use_http_or_https(): void
    {
        $user = User::factory()->create();
        $task = $user->tasks()->create([
            'account_email' => $user->email,
            'account_code' => 'Proof update test',
            'reward_amount' => 0.25,
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->put('/tasks/'.$task->id, [
                'proof_url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('proof_url');
    }

    public function test_social_link_urls_must_use_http_or_https(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/social-links', [
                'platform' => 'UnsafeTest',
                'url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('url');
    }
}
