<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_a_task_without_details_or_proof_image(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/tasks')
            ->assertOk()
            ->assertSee('Submit Task Details')
            ->assertSee('name="account_email"', false)
            ->assertSee('placeholder="example@gmail.com"', false)
            ->assertSee('name="account_password"', false)
            ->assertSee('Submit for review')
            ->assertDontSee('name="account_code"', false)
            ->assertDontSee('name="proof_image"', false)
            ->assertDontSee('Instagram, Facebook &amp; Telegram actions', false);

        $this->actingAs($user)
            ->post('/tasks', [
                'account_email' => 'example@gmail.com',
                'account_password' => 'ValidPass123!',
            ])
            ->assertRedirect();

        $task = Task::query()->where('user_id', $user->id)->firstOrFail();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'account_email' => 'example@gmail.com',
            'account_code' => null,
            'reward_amount' => 0.25,
            'status' => 'pending',
        ]);
        $this->assertEquals(0.25, (float) $user->refresh()->hold_balance);

        $this->actingAs($user)
            ->get('/tasks')
            ->assertOk()
            ->assertSee('example@gmail.com')
            ->assertSee('$0.25')
            ->assertSee('pending');
    }

    public function test_task_email_must_be_valid(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/tasks', [
                'account_email' => 'not-an-email',
            ])
            ->assertSessionHasErrors('account_email');
    }

    public function test_admin_tasks_page_renders_task_details_and_review_actions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $submitter = User::factory()->create();
        $submitter->tasks()->create([
            'account_email' => 'example@gmail.com',
            'account_code' => 'Task completion details',
            'reward_amount' => 0.25,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get('/admin/tasks')
            ->assertOk()
            ->assertSee('example@gmail.com')
            ->assertSee('Task completion details')
            ->assertSee('$0.25')
            ->assertSee('pending')
            ->assertSee('admin/tasks/1/approve')
            ->assertSee('admin/tasks/1/reject')
            ->assertSee('admin/tasks/1/edit')
            ->assertSee('name="rejection_reason"', false)
            ->assertDontSee('user.tasks.store');
    }
}
