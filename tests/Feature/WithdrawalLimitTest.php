<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_withdrawal_minimum_is_one_dollar_and_allows_larger_amounts(): void
    {
        $user = User::factory()->create(['active_balance' => 20]);

        $this->actingAs($user)
            ->post('/withdrawals', [
                'amount' => 0.50,
                'payment_method' => 'Zaad',
                'phone_number' => '0631234567',
            ])
            ->assertSessionHasErrors('amount');

        $this->actingAs($user)
            ->post('/withdrawals', [
                'amount' => 0.99,
                'payment_method' => 'Zaad',
                'phone_number' => '0631234567',
            ])
            ->assertSessionHasErrors('amount');

        $this->actingAs($user)
            ->post('/withdrawals', [
                'amount' => 1.00,
                'payment_method' => 'Zaad',
                'phone_number' => '0631234567',
            ])
            ->assertRedirect();

        $this->actingAs($user)
            ->post('/withdrawals', [
                'amount' => 1.12,
                'payment_method' => 'Zaad',
                'phone_number' => '0631234567',
            ])
            ->assertRedirect();

        $this->actingAs($user)
            ->post('/withdrawals', [
                'amount' => 2.50,
                'payment_method' => 'Zaad',
                'phone_number' => '0631234567',
            ])
            ->assertRedirect();

        $this->actingAs($user)
            ->post('/withdrawals', [
                'amount' => 10.00,
                'payment_method' => 'Zaad',
                'phone_number' => '0631234567',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('withdrawals', ['user_id' => $user->id, 'amount' => 1.00, 'status' => 'pending']);
        $this->assertDatabaseHas('withdrawals', ['user_id' => $user->id, 'amount' => 1.12, 'status' => 'pending']);
        $this->assertDatabaseHas('withdrawals', ['user_id' => $user->id, 'amount' => 2.50, 'status' => 'pending']);
        $this->assertDatabaseHas('withdrawals', ['user_id' => $user->id, 'amount' => 10.00, 'status' => 'pending']);
    }

    public function test_withdrawal_page_states_minimum_one_dollar_rule(): void
    {
        $this->actingAs(User::factory()->create(['active_balance' => 5]))
            ->get('/withdrawals')
            ->assertOk()
            ->assertSee('Minimum withdrawal')
            ->assertSee('$1.00');
    }
}
