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
                <th class="px-4 py-3">Password</th>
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
                        <td class="px-4 py-3 font-medium">
                            <div class="flex items-center gap-2">
                                <span class="break-all text-slate-100">{{ $task->account_email }}</span>
                                @if($task->account_email)
                                    <button type="button" class="copy-btn relative inline-flex h-7 w-7 shrink-0 items-center justify-center rounded border border-slate-500/60 bg-slate-800 text-slate-200 hover:bg-slate-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-400/40" style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;flex:0 0 28px;background:#1e293b;border:1px solid rgba(148,163,184,.6);border-radius:6px;color:#e2e8f0;cursor:pointer;padding:0;" data-copy="{{ $task->account_email }}" title="Copy email" aria-label="Copy email">
                                        <svg class="copy-icon h-4 w-4" style="display:block;width:16px;height:16px;color:#e2e8f0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                        <svg class="check-icon hidden h-4 w-4 text-emerald-400" style="width:16px;height:16px;color:#34d399;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 13 4 4L19 7"/></svg>
                                        <span class="copy-label pointer-events-none absolute -top-7 left-1/2 hidden -translate-x-1/2 whitespace-nowrap rounded bg-slate-950 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-300 ring-1 ring-white/10" style="position:absolute;top:-28px;left:50%;transform:translateX(-50%);z-index:10;background:#020617;color:#6ee7b7;border:1px solid rgba(255,255,255,.1);border-radius:4px;padding:2px 6px;font-size:10px;font-weight:600;white-space:nowrap;pointer-events:none;">Copied!</span>
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if($task->platform)
                                <span class="rounded-full bg-sky-400/15 px-2 py-1 text-xs font-semibold text-sky-300">{{ $task->platform }}</span>
                            @endif
                            @if($task->account_code)
                                <span class="mt-1 block text-xs text-slate-400">{{ $task->account_code }}</span>
                            @endif
                            @if($task->account_password)
                                <div class="mt-1 flex items-center gap-2">
                                    <span class="break-all font-mono text-sm text-slate-200">{{ $task->account_password }}</span>
                                    <button type="button" class="copy-btn relative inline-flex h-7 w-7 shrink-0 items-center justify-center rounded border border-slate-500/60 bg-slate-800 text-slate-200 hover:bg-slate-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-400/40" style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;flex:0 0 28px;background:#1e293b;border:1px solid rgba(148,163,184,.6);border-radius:6px;color:#e2e8f0;cursor:pointer;padding:0;" data-copy="{{ $task->account_password }}" title="Copy password" aria-label="Copy password">
                                        <svg class="copy-icon h-4 w-4" style="display:block;width:16px;height:16px;color:#e2e8f0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                        <svg class="check-icon hidden h-4 w-4 text-emerald-400" style="width:16px;height:16px;color:#34d399;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 13 4 4L19 7"/></svg>
                                        <span class="copy-label pointer-events-none absolute -top-7 left-1/2 hidden -translate-x-1/2 whitespace-nowrap rounded bg-slate-950 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-300 ring-1 ring-white/10" style="position:absolute;top:-28px;left:50%;transform:translateX(-50%);z-index:10;background:#020617;color:#6ee7b7;border:1px solid rgba(255,255,255,.1);border-radius:4px;padding:2px 6px;font-size:10px;font-weight:600;white-space:nowrap;pointer-events:none;">Copied!</span>
                                    </button>
                                </div>
                            @else
                                <span class="text-xs text-slate-500">—</span>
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

<script>
document.addEventListener('click', (e) => {
    const target = e.target instanceof Element ? e.target : null;
    const btn = target ? target.closest('.copy-btn') : null;
    if (!btn) return;
    e.preventDefault();
    e.stopPropagation();

    const text = btn.dataset.copy ?? '';
    const copyIcon = btn.querySelector('.copy-icon');
    const checkIcon = btn.querySelector('.check-icon');
    const label = btn.querySelector('.copy-label');

    const showCopied = () => {
        if (copyIcon) copyIcon.classList.add('hidden');
        if (checkIcon) checkIcon.classList.remove('hidden');
        btn.style.color = '#34d399';
        btn.style.borderColor = 'rgba(52,211,153,.5)';
        btn.setAttribute('title', 'Copied!');
        if (label) label.classList.remove('hidden');
        clearTimeout(btn._copyTimer);
        btn._copyTimer = setTimeout(() => {
            if (copyIcon) copyIcon.classList.remove('hidden');
            if (checkIcon) checkIcon.classList.add('hidden');
            btn.style.color = '';
            btn.style.borderColor = '';
            btn.setAttribute('title', btn.getAttribute('aria-label') || 'Copy');
            if (label) label.classList.add('hidden');
        }, 1500);
    };

    const fallback = () => {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.top = '-1000px';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
        } finally {
            document.body.removeChild(ta);
        }
        showCopied();
    };

    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
        navigator.clipboard.writeText(text).then(showCopied).catch(fallback);
    } else {
        fallback();
    }
});
</script>
@endsection
