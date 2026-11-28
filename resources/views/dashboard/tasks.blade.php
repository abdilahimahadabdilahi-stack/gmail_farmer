@extends('layouts.app')
@section('title', 'My tasks')
@section('content')
<div class="grid gap-6 lg:grid-cols-[320px_1fr]">
    <form method="POST" action="{{ route('tasks.store') }}" class="h-fit border border-white/10 bg-slate-900/60 p-5">
        @csrf
        <h1 class="text-xl font-bold">Submit Task Details</h1>
        <label class="mt-5 block text-sm">
            Email
            <input type="email" name="account_email" value="{{ old('account_email') }}" required placeholder="example@gmail.com" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>
        <label class="mt-4 block text-sm">
            Details
            <input type="text" name="account_code" value="{{ old('account_code') }}" required placeholder="Enter details" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>
        <button class="mt-4 w-full rounded-md bg-emerald-400 py-2.5 font-bold text-slate-950">Submit for review</button>
    </form>

    <div>
        <h2 class="mb-4 text-xl font-bold">Submitted tasks</h2>
        <div class="overflow-x-auto border border-white/10">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Submitted</th>
                        <th class="px-4 py-3">Reward</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks as $task)
                        <tr class="border-t border-white/10">
                            <td class="max-w-md px-4 py-4">
                                {{ $task->account_email }}
                                @if($task->rejection_reason)
                                    <p class="mt-1 text-xs text-red-300">{{ $task->rejection_reason }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-400" title="{{ $task->created_at?->format('M d, Y h:i A') }}">{{ $task->created_at?->format('M d, Y') }}</td>
                            <td class="px-4 py-4">${{ number_format($task->reward_amount, 2) }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-2 py-1 {{ $task->status === 'approved' ? 'bg-emerald-400/15 text-emerald-300' : ($task->status === 'rejected' ? 'bg-red-400/15 text-red-300' : 'bg-amber-400/15 text-amber-300') }}">
                                    {{ $task->status }}
                                </span>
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
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $tasks->links() }}</div>
    </div>
</div>
@endsection
