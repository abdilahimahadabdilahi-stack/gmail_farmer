<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_report_shows_completed_tasks_and_earnings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $submitter = User::factory()->create();

        Task::create([
            'user_id' => $submitter->id,
            'account_email' => 'one@gmail.com',
            'account_code' => 'Task one',
            'reward_amount' => 0.25,
            'status' => 'approved',
        ]);

        Task::create([
            'user_id' => $submitter->id,
            'account_email' => 'two@gmail.com',
            'account_code' => 'Task two',
            'reward_amount' => 0.25,
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->get('/admin/report')
            ->assertOk()
            ->assertSee('Total tasks completed')
            ->assertSee('Total earnings generated')
            ->assertSee('$0.50');
    }
}
