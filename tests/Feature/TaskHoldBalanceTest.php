<?php

namespace Tests\Feature;

use App\Models\SocialTask;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TaskHoldBalanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_submitting_a_task_holds_the_reward_and_encrypts_the_gmail_password(): void
    {
        $user = User::factory()->create();
        $task = $this->submitTask($user);

        $this->assertSame('example@gmail.com', $task->account_email);
        $this->assertSame('ValidPass123!', $task->account_password);
        $this->assertNotSame('ValidPass123!', DB::table('tasks')->where('id', $task->id)->value('account_password'));
        $this->assertSame('0.25', $task->reward_amount);
        $this->assertTrue($task->hold_credited);
        $this->assertSame('pending', $task->status);

        $user->refresh();
        $this->assertEquals(0.25, (float) $user->hold_balance);
        $this->assertEquals(0.00, (float) $user->active_balance);

        $this->actingAs($user)
            ->get('/tasks')
            ->assertOk()
            ->assertSee('Your Task Submissions')
            ->assertSee('On hold')
            ->assertSee('Reward on hold')
            ->assertSee('$0.25')
            ->assertSee('name="account_password"', false);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('On hold')
            ->assertSee('$0.25');
    }

    public function test_admin_approval_moves_the_reward_from_hold_to_active_balance(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $task = $this->submitTask($user);

        $this->actingAs($admin)
            ->post('/admin/tasks/'.$task->id.'/approve')
            ->assertRedirect();

        $task->refresh();
        $user->refresh();

        $this->assertSame('approved', $task->status);
        $this->assertFalse($task->hold_credited);
        $this->assertEquals(0.00, (float) $user->hold_balance);
        $this->assertEquals(0.25, (float) $user->active_balance);
    }

    public function test_admin_rejection_releases_the_hold_without_crediting_active_balance(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $task = $this->submitTask($user);

        $this->actingAs($admin)
            ->post('/admin/tasks/'.$task->id.'/reject', [
                'rejection_reason' => 'The Gmail password was not valid.',
            ])
            ->assertRedirect();

        $task->refresh();
        $user->refresh();

        $this->assertSame('rejected', $task->status);
        $this->assertFalse($task->hold_credited);
        $this->assertEquals(0.00, (float) $user->hold_balance);
        $this->assertEquals(0.00, (float) $user->active_balance);
    }

    public function test_deleting_a_pending_task_releases_the_hold_without_double_counting(): void
    {
        $user = User::factory()->create();
        $task = $this->submitTask($user);

        $this->actingAs($user)
            ->delete('/tasks/'.$task->id)
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
        $this->assertEquals(0.00, (float) $user->refresh()->hold_balance);
    }

    public function test_approval_uses_the_configured_task_reward_instead_of_a_hardcoded_value(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $socialTask = SocialTask::create([
            'platform' => 'Instagram',
            'title' => 'Follow the shaqo-yar Instagram page',
            'description' => 'Follow the page and submit proof.',
            'action_url' => 'https://www.instagram.com/',
            'reward_amount' => 0.50,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post('/tasks', ['social_task_id' => $socialTask->id])
            ->assertRedirect();

        $task = $user->tasks()->latest('id')->firstOrFail();
        $this->assertSame('0.50', $task->reward_amount);
        $this->assertEquals(0.50, (float) $user->refresh()->hold_balance);

        $this->actingAs($admin)
            ->post('/admin/tasks/'.$task->id.'/approve')
            ->assertRedirect();

        $user->refresh();
        $this->assertEquals(0.00, (float) $user->hold_balance);
        $this->assertEquals(0.50, (float) $user->active_balance);
    }

    private function submitTask(User $user): Task
    {
        $this->actingAs($user)
            ->post('/tasks', [
                'account_email' => 'example@gmail.com',
                'account_password' => 'ValidPass123!',
                'account_code' => 'Created a new Gmail account',
            ])
            ->assertRedirect();

        return $user->tasks()->latest('id')->firstOrFail();
    }
}
