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
            <div class="mt-2 flex items-center gap-2">
                <p class="font-semibold text-white break-all">{{ $task->account_email }}</p>
                @if($task->account_email)
                    <button type="button" class="copy-btn relative inline-flex h-7 w-7 shrink-0 items-center justify-center rounded border border-slate-500/60 bg-slate-800 text-slate-200 hover:bg-slate-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-400/40" data-copy="{{ $task->account_email }}" title="Copy email" aria-label="Copy email">
                        <svg class="copy-icon h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        <svg class="check-icon hidden h-4 w-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 13 4 4L19 7"/></svg>
                        <span class="copy-label pointer-events-none absolute -top-7 left-1/2 hidden -translate-x-1/2 whitespace-nowrap rounded bg-slate-950 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-300 ring-1 ring-white/10">Copied!</span>
                    </button>
                @endif
            </div>
            @if($task->account_code)
                <p class="mt-1 text-slate-400">{{ $task->account_code }}</p>
            @endif
            <p class="mt-1 text-emerald-300">Reward: ${{ number_format($task->reward_amount, 2) }}</p>
            @if($task->account_password)
                <div class="mt-2 flex items-center gap-2">
                    <span class="font-mono text-slate-200 break-all">{{ $task->account_password }}</span>
                    <button type="button" class="copy-btn relative inline-flex h-7 w-7 shrink-0 items-center justify-center rounded border border-slate-500/60 bg-slate-800 text-slate-200 hover:bg-slate-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-400/40" data-copy="{{ $task->account_password }}" title="Copy password" aria-label="Copy password">
                        <svg class="copy-icon h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        <svg class="check-icon hidden h-4 w-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 13 4 4L19 7"/></svg>
                        <span class="copy-label pointer-events-none absolute -top-7 left-1/2 hidden -translate-x-1/2 whitespace-nowrap rounded bg-slate-950 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-300 ring-1 ring-white/10">Copied!</span>
                    </button>
                </div>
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
<script>
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.copy-btn');
    if (!btn) return;
    e.preventDefault();
    e.stopPropagation();
    const text = btn.dataset.copy || '';
    try { await navigator.clipboard.writeText(text); } catch {
        const ta = document.createElement('textarea'); ta.value = text; ta.style.position='fixed'; ta.style.opacity='0';
        document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta);
    }
    const copyIcon = btn.querySelector('.copy-icon');
    const checkIcon = btn.querySelector('.check-icon');
    const label = btn.querySelector('.copy-label');
    copyIcon?.classList.add('hidden'); checkIcon?.classList.remove('hidden'); btn.classList.add('!text-emerald-400', 'border-emerald-400/30');
    btn.setAttribute('title', 'Copied!');
    if (label) { label.textContent = 'Copied!'; label.classList.remove('hidden'); }
    clearTimeout(btn._copyTimer);
    btn._copyTimer = setTimeout(() => { copyIcon?.classList.remove('hidden'); checkIcon?.classList.add('hidden'); btn.classList.remove('!text-emerald-400', 'border-emerald-400/30'); btn.setAttribute('title', btn.getAttribute('aria-label') || 'Copy'); if (label) { label.textContent = ''; label.classList.add('hidden'); } }, 1500);
});
</script>
@endsection
