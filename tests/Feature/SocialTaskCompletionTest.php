<?php

namespace Tests\Feature;

use App\Models\SocialTask;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SocialTaskCompletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_social_task_closes_after_submission_and_cannot_be_resubmitted(): void
    {
        $user = User::factory()->create();
        $socialTask = SocialTask::query()->firstOrFail();

        $this->actingAs($user)
            ->post('/tasks', ['social_task_id' => $socialTask->id])
            ->assertRedirect();

        $task = $user->tasks()->where('social_task_id', $socialTask->id)->firstOrFail();

        $this->assertNotNull($task->completed_at);
        $this->assertSame($socialTask->platform, $task->platform);
        $this->assertSame(1, $user->tasks()->where('social_task_id', $socialTask->id)->count());

        $this->actingAs($user)
            ->post('/tasks', ['social_task_id' => $socialTask->id])
            ->assertSessionHasErrors('social_task_id');

        $this->assertSame(1, $user->tasks()->where('social_task_id', $socialTask->id)->count());
    }

    public function test_social_task_cards_are_not_rendered_on_the_user_tasks_page(): void
    {
        $user = User::factory()->create();
        $socialTask = SocialTask::query()->firstOrFail();

        $user->tasks()->create([
            'account_email' => $user->email,
            'account_code' => $socialTask->title,
            'platform' => $socialTask->platform,
            'social_task_id' => $socialTask->id,
            'reward_amount' => $socialTask->reward_amount,
            'status' => 'pending',
            'completed_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/tasks')
            ->assertOk()
            ->assertDontSee('Instagram, Facebook &amp; Telegram actions', false)
            ->assertDontSee('Closed / completed')
            ->assertDontSee('name="social_task_id"', false);
    }
}
