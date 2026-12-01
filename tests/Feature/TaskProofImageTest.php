<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TaskProofImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_a_proof_image_with_a_task_submission(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $path = tempnam(sys_get_temp_dir(), 'proof').'.png';
        file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));

        $file = new UploadedFile($path, 'proof.png', 'image/png', null, true);

        $this->actingAs($user)
            ->post('/tasks', [
                'account_email' => 'example@gmail.com',
                'account_code' => 'Task completion details',
                'proof_image' => $file,
            ])
            ->assertRedirect();

        $task = $user->tasks()->firstOrFail();

        $this->assertNotNull($task->proof_image);
        Storage::disk('public')->assertExists($task->proof_image);
    }

    public function test_invalid_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');

        $this->actingAs(User::factory()->create())
            ->post('/tasks', [
                'account_email' => 'example@gmail.com',
                'account_code' => 'Task completion details',
                'proof_image' => UploadedFile::fake()->create('proof.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('proof_image');
    }
}
