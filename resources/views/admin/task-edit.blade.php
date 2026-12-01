@extends('layouts.app')
@section('title', 'Edit task')
@section('content')
<div class="mx-auto max-w-xl rounded-lg border border-white/10 bg-slate-900/60 p-6">
    <h1 class="text-2xl font-bold">Edit task</h1>
    <form class="mt-6 space-y-4" method="POST" action="{{ route('admin.tasks.update', $task) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="rounded-lg border border-white/10 bg-slate-950/60 p-4 text-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Submitted account</p>
            <p class="mt-2 font-semibold text-white">{{ $task->account_email }}</p>
            <p class="mt-1 text-slate-400">{{ $task->account_code }}</p>
            <p class="mt-1 text-emerald-300">Reward: ${{ number_format($task->reward_amount, 2) }}</p>
            @if($task->account_password)
                <details class="mt-2 text-slate-400">
                    <summary class="cursor-pointer text-amber-300">Show Gmail password</summary>
                    <span class="mt-1 block font-mono text-slate-200">{{ $task->account_password }}</span>
                </details>
            @endif
        </div>

        <label class="block text-sm">Proof URL <span class="text-slate-400">(optional)</span>
            <input type="url" name="proof_url" value="{{ old('proof_url', $task->proof_url) }}" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        @if($task->proof_image)
            <div>
                <p class="text-sm text-slate-400">Current image</p>
                <a href="{{ asset('storage/'.$task->proof_image) }}" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('storage/'.$task->proof_image) }}" alt="Task proof" class="mt-2 h-32 w-32 rounded-md border border-white/10 object-cover">
                </a>
            </div>
        @endif

        <label class="block text-sm">Replace proof image <span class="text-slate-400">(JPG/PNG/WebP up to 2MB)</span>
            <input type="file" name="proof_image" accept="image/jpeg,image/png,image/webp" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-emerald-400 file:px-3 file:py-1.5 file:font-semibold file:text-slate-950">
        </label>

        <label class="block text-sm">Rejection reason
            <textarea name="rejection_reason" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2" rows="4">{{ old('rejection_reason', $task->rejection_reason) }}</textarea>
        </label>

        <button class="rounded-md bg-emerald-400 px-5 py-2.5 font-bold text-slate-950">Save changes</button>
    </form>
</div>
@endsection
