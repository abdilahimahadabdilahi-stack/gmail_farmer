<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_pending_users_by_phone_name_and_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pending = User::factory()->create([
            'name' => 'Pending Amina',
            'email' => 'pending.amina@gmail.com',
            'phone' => '0619998877',
            'status' => 'pending',
        ]);
        $approved = User::factory()->create([
            'name' => 'Approved Cabdi',
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->get('/admin/users?q=0619998877')
            ->assertOk()
            ->assertSee('Pending Amina')
            ->assertDontSee('Approved Cabdi');

        $this->actingAs($admin)
            ->get('/admin/users?status=pending')
            ->assertOk()
            ->assertSee('Pending Amina')
            ->assertDontSee('Approved Cabdi');

        $this->actingAs($admin)
            ->get('/admin/users?q=pending')
            ->assertOk()
            ->assertSee('Pending Amina');
    }

    public function test_admin_can_approve_a_pending_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $pending = User::factory()->create(['status' => 'pending']);

        $this->actingAs($admin)
            ->post('/admin/users/'.$pending->id.'/approve')
            ->assertRedirect();

        $this->assertSame('approved', $pending->fresh()->status);
    }

    public function test_admin_can_update_user_roles_statuses_and_balances(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();

        $this->actingAs($admin)
            ->put('/admin/users/'.$user->id, [
                'name' => 'Updated Member',
                'username' => 'updatedmember',
                'email' => 'updated.member@example.com',
                'phone' => '0612345678',
                'role' => 'admin',
                'status' => 'approved',
                'active_balance' => 25.50,
            ])
            ->assertRedirect(route('admin.users.index'));

        $user->refresh();

        $this->assertSame('admin', $user->role);
        $this->assertSame('approved', $user->status);
        $this->assertEquals(25.50, (float) $user->active_balance);
    }
}
