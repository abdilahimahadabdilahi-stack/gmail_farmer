<?php

namespace App\Http\Controllers;

use App\Models\SocialTask;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $tasks = $user->tasks()->latest()->paginate(10);
        $socialTasks = SocialTask::where('is_active', true)->orderBy('platform')->get();
        $completedSocialTaskIds = $user->tasks()
            ->whereNotNull('social_task_id')
            ->pluck('social_task_id')
            ->all();

        return view('dashboard.tasks', compact('tasks', 'socialTasks', 'completedSocialTaskIds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_email' => ['nullable', 'required_without:social_task_id', 'email', 'max:255'],
            'account_code' => ['nullable', 'required_without:social_task_id', 'string', 'max:255'],
            'social_task_id' => ['nullable', 'integer', 'exists:social_tasks,id'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();
        $socialTask = null;

        if (! empty($validated['social_task_id'])) {
            $socialTask = SocialTask::where('is_active', true)
                ->whereKey($validated['social_task_id'])
                ->first();

            if (! $socialTask) {
                throw ValidationException::withMessages([
                    'social_task_id' => 'This social micro-task is no longer available.',
                ]);
            }

            if ($user->tasks()->where('social_task_id', $socialTask->id)->exists()) {
                throw ValidationException::withMessages([
                    'social_task_id' => 'This social micro-task is already completed and closed for your account.',
                ]);
            }
        }

        $data = [
            'account_email' => $validated['account_email'] ?? $user->email,
            'account_code' => $validated['account_code'] ?? ($socialTask?->title ?? 'Social micro-task completed'),
            'platform' => $socialTask?->platform,
            'social_task_id' => $socialTask?->id,
            'reward_amount' => $socialTask?->reward_amount ?? 0.25,
            'status' => 'pending',
            'completed_at' => $socialTask ? now() : null,
        ];

        if ($request->hasFile('proof_image')) {
            $data['proof_image'] = $request->file('proof_image')->store('task-proofs', 'public');
        }

        $user->tasks()->create($data);

        return back()->with('success', $socialTask
            ? 'Social micro-task submitted and closed for your account. It is now awaiting review.'
            : 'Task details submitted for review.');
    }

    public function edit(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        abort_unless($task->status === 'pending', 409, 'Only pending tasks can be edited.');

        return view('dashboard.task-edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        abort_unless($task->status === 'pending', 409, 'Only pending tasks can be updated.');

        $validated = $request->validate([
            'proof_url' => ['nullable', 'url', 'max:2048', 'unique:tasks,proof_url,'.$task->id],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('proof_image')) {
            if ($task->proof_image) {
                Storage::disk('public')->delete($task->proof_image);
            }

            $validated['proof_image'] = $request->file('proof_image')->store('task-proofs', 'public');
        }

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task proof updated.');
    }

    public function destroy(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        abort_unless($task->status === 'pending', 409, 'Approved or rejected tasks cannot be deleted.');

        if ($task->proof_image) {
            Storage::disk('public')->delete($task->proof_image);
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Pending task deleted.');
    }
}
