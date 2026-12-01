@extends('layouts.app')
@section('title', 'Tasks')
@section('content')
<div class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-white/10 pb-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Task center</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-white">Tasks</h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-400">
                Complete a task and submit your proof. Every submission records its reward, date, and time, and the reward is held until admin review.
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <div class="rounded-xl border border-white/10 bg-slate-900/70 px-4 py-3">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Today</p>
                <p class="mt-1 text-sm font-bold text-white">{{ now()->format('l, M d, Y') }}</p>
                <p class="text-xs text-slate-400">{{ now()->format('h:i A') }}</p>
            </div>
            <div class="rounded-xl border border-amber-400/20 bg-amber-400/10 px-4 py-3">
                <p class="text-xs font-medium uppercase tracking-wider text-amber-200/70">On hold</p>
                <p class="mt-1 text-xl font-bold text-amber-300">${{ number_format(auth()->user()->hold_balance, 2) }}</p>
                <p class="text-xs text-amber-200/60">Waiting for review</p>
            </div>
        </div>
    </div>

    <section class="rounded-xl border border-amber-400/20 bg-amber-400/5 p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">Gmail creation &amp; submission instructions</p>
        <h2 class="mt-1 text-xl font-bold text-white">Create a real Gmail and submit it with its password</h2>
        <ol class="mt-4 space-y-3 text-sm">
            <li class="rounded-lg border border-white/10 bg-slate-950/50 p-3">
                <p class="font-semibold text-amber-200">samaynta gmails ka soo samee gmail sax ah</p>
                <p class="mt-1 text-slate-400">Create a real, valid Gmail account.</p>
            </li>
            <li class="rounded-lg border border-white/10 bg-slate-950/50 p-3">
                <p class="font-semibold text-amber-200">kadib halkan soo gali adigoo racaaya tilmaamaha</p>
                <p class="mt-1 text-slate-400">Then enter it here by following the instructions.</p>
            </li>
            <li class="rounded-lg border border-white/10 bg-slate-950/50 p-3">
                <p class="font-semibold text-amber-200">kasoo gali qaybta tasks ka gmail ka aad soo samaysay iyo password ka oo sax ah kadib lacag shaqayso</p>
                <p class="mt-1 text-slate-400">Submit the Gmail account you created and its correct password in the Tasks section, then earn money.</p>
            </li>
        </ol>
    </section>

    <div class="grid gap-6 lg:grid-cols-[340px_1fr]">
        <form method="POST" action="{{ route('tasks.store') }}" enctype="multipart/form-data" class="h-fit rounded-lg border border-white/10 bg-slate-900/60 p-5">
            @csrf
            <h2 class="text-xl font-bold">Submit Task Details</h2>
            <p class="mt-2 text-xs text-slate-400">Add the Gmail account you created, its valid password, and a clear image of your proof when available. Your submission is dated automatically.</p>

            <label class="mt-5 block text-sm">
                Gmail account
                <input type="email" name="account_email" value="{{ old('account_email') }}" required placeholder="example@gmail.com" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            </label>
            <label class="mt-4 block text-sm">
                Gmail password
                <input type="password" name="account_password" value="{{ old('account_password') }}" required maxlength="255" placeholder="Enter the valid Gmail password" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
                <span class="mt-1 block text-xs text-slate-500">Stored encrypted for admin review only.</span>
            </label>
            <label class="mt-4 block text-sm">
                Details
                <input type="text" name="account_code" value="{{ old('account_code') }}" required placeholder="Enter details" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            </label>
            <label class="mt-4 block text-sm">
                Proof image <span class="text-slate-400">(optional, JPG/PNG/WebP up to 2MB)</span>
                <input type="file" name="proof_image" accept="image/jpeg,image/png,image/webp" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-emerald-400 file:px-3 file:py-1.5 file:font-semibold file:text-slate-950">
            </label>
            <button class="mt-4 w-full rounded-md bg-emerald-400 py-2.5 font-bold text-slate-950">Submit for review</button>
        </form>

        <div>
            <h2 class="mb-4 text-xl font-bold">Your Task Submissions</h2>
            <div class="overflow-x-auto rounded-lg border border-white/10">
                <table class="w-full text-left text-sm">
                    <thead class="bg-white/5 text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Task</th>
                            <th class="px-4 py-3">Date &amp; time</th>
                            <th class="px-4 py-3">Reward</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php($taskGroups = $tasks->getCollection()->groupBy(fn ($task) => $task->created_at?->format('Y-m-d') ?? 'unknown'))
                        @forelse($taskGroups as $day => $dayTasks)
                            <tr class="border-t border-white/10 bg-slate-900/70">
                                <td colspan="5" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-emerald-300">
                                    {{ $day === 'unknown' ? 'Unknown date' : \Illuminate\Support\Carbon::parse($day)->format('l, M d, Y') }}
                                    <span class="ml-2 font-medium normal-case tracking-normal text-slate-500">{{ $dayTasks->count() }} submission{{ $dayTasks->count() === 1 ? '' : 's' }}</span>
                                </td>
                            </tr>
                            @foreach($dayTasks as $task)
                                <tr data-search-item class="border-t border-white/10">
                                    <td class="max-w-md px-4 py-4">
                                        @if($task->platform)
                                            <span class="rounded-full bg-sky-400/15 px-2 py-1 text-xs font-semibold text-sky-300">{{ $task->platform }}</span>
                                        @endif
                                        <span class="mt-1 block">{{ $task->account_email }}</span>
                                        @if($task->account_code)
                                            <span class="block text-xs text-slate-500">{{ $task->account_code }}</span>
                                        @endif
                                        @if($task->account_password)
                                            <details class="mt-1 text-xs text-slate-500">
                                                <summary class="cursor-pointer">Gmail password saved</summary>
                                                <span class="mt-1 block font-mono text-slate-300">{{ $task->account_password }}</span>
                                            </details>
                                        @endif
                                        @if($task->proof_image)
                                            <a href="{{ asset('storage/'.$task->proof_image) }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-block">
                                                <img src="{{ asset('storage/'.$task->proof_image) }}" alt="Task proof" class="h-16 w-16 rounded-md border border-white/10 object-cover">
                                            </a>
                                        @endif
                                        @if($task->proof_url)
                                            <a href="{{ $task->proof_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 block truncate text-xs text-sky-300 hover:underline">{{ $task->proof_url }}</a>
                                        @endif
                                        @if($task->rejection_reason)
                                            <p class="mt-1 text-xs text-red-300">{{ $task->rejection_reason }}</p>
                                        @endif
                                        @if($task->completed_at)
                                            <p class="mt-1 text-xs text-slate-500">Closed after submission</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-xs text-slate-400">
                                        {{ $task->created_at?->format('M d, Y') }}<br>
                                        <span class="font-semibold text-slate-300">{{ $task->created_at?->format('h:i A') }}</span>
                                    </td>
                                    <td class="px-4 py-4">${{ number_format($task->reward_amount, 2) }}</td>
                                    <td class="px-4 py-4">
                                        <span class="rounded-full px-2 py-1 {{ $task->status === 'approved' ? 'bg-emerald-400/15 text-emerald-300' : ($task->status === 'rejected' ? 'bg-red-400/15 text-red-300' : 'bg-amber-400/15 text-amber-300') }}">
                                            {{ $task->status }}
                                        </span>
                                        @if($task->status === 'pending')
                                            <span class="mt-1 block text-[10px] font-semibold uppercase tracking-wide text-amber-300/80">Reward on hold</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4">
                                        @if($task->status === 'pending')
                                            <div class="flex gap-2">
                                                <a href="{{ route('tasks.edit', $task) }}" class="text-sm text-sky-300">Edit</a>
                                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this pending task?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="text-sm text-red-300">Delete</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-500">Locked</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-400">No tasks submitted yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $tasks->links() }}</div>
        </div>
    </div>

    <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Tasks</p>
                <h2 class="mt-1 text-xl font-bold text-white">Instagram, Facebook &amp; Telegram actions</h2>
                <p class="mt-1 text-sm text-slate-400">Complete the action, then submit the task once. It closes immediately for your account and cannot be re-submitted. The reward stays on hold until admin review.</p>
            </div>
        </div>

        <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse($socialTasks as $socialTask)
                @php($isClosed = in_array($socialTask->id, $completedSocialTaskIds))
                <article data-search-item class="flex h-full flex-col justify-between rounded-xl border border-white/10 bg-slate-950/60 p-4">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-sky-400/15 px-2.5 py-1 text-xs font-semibold text-sky-300">{{ $socialTask->platform }}</span>
                            <span class="text-sm font-bold text-emerald-300">${{ number_format($socialTask->reward_amount, 2) }}</span>
                        </div>
                        <h3 class="mt-3 font-bold text-white">{{ $socialTask->title }}</h3>
                        <p class="mt-1 text-sm text-slate-400">{{ $socialTask->description }}</p>
                    </div>

                    <div class="mt-4">
                        @if($isClosed)
                            <span class="inline-flex w-full items-center justify-center rounded-md border border-emerald-400/30 bg-emerald-400/10 px-3 py-2 text-sm font-semibold text-emerald-300">
                                Closed / completed
                            </span>
                        @else
                            <a href="{{ $socialTask->action_url }}" target="_blank" rel="noopener noreferrer" class="mb-2 inline-flex w-full items-center justify-center rounded-md border border-white/15 px-3 py-2 text-sm font-semibold text-slate-200 hover:bg-white/5">
                                Open {{ $socialTask->platform }} task
                            </a>
                            <form method="POST" action="{{ route('tasks.store') }}" enctype="multipart/form-data" class="space-y-2">
                                @csrf
                                <input type="hidden" name="social_task_id" value="{{ $socialTask->id }}">
                                <input type="file" name="proof_image" accept="image/jpeg,image/png,image/webp" class="w-full rounded-md border border-white/10 bg-slate-950 px-2 py-1.5 text-xs text-slate-300 file:mr-2 file:rounded file:border-0 file:bg-emerald-400 file:px-2 file:py-1 file:font-semibold file:text-slate-950">
                                <button class="w-full rounded-md bg-emerald-400 px-3 py-2 text-sm font-bold text-slate-950 hover:bg-emerald-300">
                                    Submit &amp; close task
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <p class="text-sm text-slate-400">No social micro-tasks are available right now.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
