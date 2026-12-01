<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_withdrawal_must_be_exactly_one_dollar(): void
    {
        $user = User::factory()->create(['active_balance' => 5]);

        $this->actingAs($user)
            ->post('/withdrawals', [
                'amount' => 0.50,
                'payment_method' => 'Zaad',
                'phone_number' => '0631234567',
            ])
            ->assertSessionHasErrors('amount');

        $this->actingAs($user)
            ->post('/withdrawals', [
                'amount' => 2,
                'payment_method' => 'Zaad',
                'phone_number' => '0631234567',
            ])
            ->assertSessionHasErrors('amount');

        $this->actingAs($user)
            ->post('/withdrawals', [
                'amount' => 1,
                'payment_method' => 'Zaad',
                'phone_number' => '0631234567',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('withdrawals', [
            'user_id' => $user->id,
            'amount' => 1,
            'payment_method' => 'Zaad',
            'status' => 'pending',
        ]);
    }

    public function test_withdrawal_page_states_the_one_dollar_rule(): void
    {
        $this->actingAs(User::factory()->create(['active_balance' => 5]))
            ->get('/withdrawals')
            ->assertOk()
            ->assertSee('exactly')
            ->assertSee('$1.00');
    }
}
