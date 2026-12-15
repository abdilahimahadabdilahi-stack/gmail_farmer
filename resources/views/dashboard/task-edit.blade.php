@extends('layouts.app')
@section('title', 'Edit task')
@section('content')
<div class="mx-auto max-w-xl rounded-lg border border-white/10 bg-slate-900/60 p-6">
    <h1 class="text-2xl font-bold">Edit task proof</h1>
    <form class="mt-6 space-y-4" method="POST" action="{{ route('tasks.update', $task) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label class="block text-sm">Gmail account
            <input type="email" name="account_email" value="{{ old('account_email', $task->account_email) }}" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <label class="block text-sm">Password <span class="text-slate-400">(leave blank to keep the current password)</span>
            <input type="password" name="account_password" maxlength="255" placeholder="Enter password" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <label class="block text-sm">Notes
            <input type="text" name="account_code" value="{{ old('account_code', $task->account_code) }}" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        <label class="block text-sm">Proof URL <span class="text-slate-400">(optional)</span>
            <input type="url" name="proof_url" value="{{ old('proof_url', $task->proof_url) }}" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
        </label>

        @if($task->proof_image)
            <div>
                <p class="text-sm text-slate-400">Current image</p>
                <a href="{{ asset('storage/'.$task->proof_image) }}" target="_blank" rel="noopener noreferrer">
                    <img src="{{ asset('storage/'.$task->proof_image) }}" alt="Current proof" class="mt-2 h-32 w-32 rounded-md border border-white/10 object-cover">
                </a>
            </div>
        @endif

        <label class="block text-sm">Replace proof image <span class="text-slate-400">(JPG/PNG/WebP up to 2MB)</span>
            <input type="file" name="proof_image" accept="image/jpeg,image/png,image/webp" class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-emerald-400 file:px-3 file:py-1.5 file:font-semibold file:text-slate-950">
        </label>

        <button class="rounded-md bg-emerald-400 px-5 py-2.5 font-bold text-slate-950">Save changes</button>
    </form>
</div>
@endsection
