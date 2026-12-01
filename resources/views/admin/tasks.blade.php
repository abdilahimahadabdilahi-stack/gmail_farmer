@extends('layouts.app')
@section('title', 'Pending tasks')
@section('content')
<h1 class="text-3xl font-bold">Pending tasks</h1>
<p class="mt-1 text-sm text-slate-400">Submissions are grouped by day, with the exact submission time shown for each record.</p>

<div class="mt-6 overflow-x-auto rounded-lg border border-white/10 bg-slate-900/70">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-white/10 bg-white/[.02] text-slate-300">
            <tr>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Details</th>
                <th class="px-4 py-3">Submitted</th>
                <th class="px-4 py-3">Reward</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/10 text-slate-200">
            @php($taskGroups = $tasks->getCollection()->groupBy(fn ($task) => $task->created_at?->format('Y-m-d') ?? 'unknown'))
            @forelse ($taskGroups as $day => $dayTasks)
                <tr class="bg-slate-900/80">
                    <td colspan="6" class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-emerald-300">
                        {{ $day === 'unknown' ? 'Unknown date' : \Illuminate\Support\Carbon::parse($day)->format('l, M d, Y') }}
                    </td>
                </tr>
                @foreach ($dayTasks as $task)
                    <tr data-search-item>
                        <td class="px-4 py-3 font-medium">{{ $task->account_email }}</td>
                        <td class="px-4 py-3">
                            @if($task->platform)
                                <span class="rounded-full bg-sky-400/15 px-2 py-1 text-xs font-semibold text-sky-300">{{ $task->platform }}</span>
                            @endif
                            <span class="mt-1 block">{{ $task->account_code }}</span>
                            @if($task->account_password)
                                <details class="mt-1 text-xs text-slate-400">
                                    <summary class="cursor-pointer text-amber-300">Show Gmail password</summary>
                                    <span class="mt-1 block font-mono text-slate-200">{{ $task->account_password }}</span>
                                </details>
                            @endif
                            @if($task->proof_image)
                                <a href="{{ asset('storage/'.$task->proof_image) }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-block">
                                    <img src="{{ asset('storage/'.$task->proof_image) }}" alt="Task proof" class="h-14 w-14 rounded-md border border-white/10 object-cover">
                                </a>
                            @endif
                            @if($task->proof_url)
                                <a href="{{ $task->proof_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 block max-w-xs truncate text-xs text-sky-300 hover:underline">{{ $task->proof_url }}</a>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-400">
                            {{ $task->created_at?->format('M d, Y') }}<br>
                            <span class="font-semibold text-slate-300">{{ $task->created_at?->format('h:i A') }}</span>
                        </td>
                        <td class="px-4 py-3 text-emerald-400">${{ number_format($task->reward_amount, 2) }}</td>
                        <td class="px-4 py-3 capitalize">{{ $task->status }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-start gap-2">
                                <form method="POST" action="{{ route('admin.tasks.approve', $task) }}">
                                    @csrf
                                    <button class="rounded-md bg-emerald-400 px-3 py-2 text-xs font-bold text-slate-950">Approve</button>
                                </form>
                                <a href="{{ route('admin.tasks.edit', $task) }}" class="rounded-md border border-white/10 px-3 py-2 text-xs text-sky-300">Edit</a>
                                <form method="POST" action="{{ route('admin.tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-md border border-red-400/20 px-3 py-2 text-xs text-red-300">Delete</button>
                                </form>
                                <form method="POST" action="{{ route('admin.tasks.reject', $task) }}" class="flex min-w-56 gap-2">
                                    @csrf
                                    <input
                                        type="text"
                                        name="rejection_reason"
                                        required
                                        minlength="5"
                                        maxlength="1000"
                                        placeholder="Rejection reason"
                                        aria-label="Rejection reason"
                                        class="min-w-0 flex-1 rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-xs"
                                    >
                                    <button class="rounded-md border border-amber-400/20 px-3 py-2 text-xs text-amber-300">Reject</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-slate-400">No pending tasks.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $tasks->links() }}</div>
@endsection
