@php($fake = config('site.fake_activity'))
@if (($fake['enabled'] ?? false) && ! empty($fake['entries']))
    <section data-fake-activity class="rounded-xl border border-amber-400/25 bg-amber-400/5 p-5">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-amber-200">{{ $fake['label'] }}</h2>
                <p class="mt-1 max-w-2xl text-xs text-amber-100/70">{{ $fake['note'] }}</p>
            </div>
            <span class="rounded-full bg-amber-400/15 px-3 py-1 text-xs font-semibold text-amber-300">Simulated</span>
        </div>

        <div class="mt-4 space-y-2">
            @foreach ($fake['entries'] as $entry)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-amber-400/15 bg-slate-950/50 px-4 py-3">
                    <div class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-200">{{ $entry['name'] }}</span>
                        <span class="block text-xs text-slate-400">{{ $entry['action'] }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-slate-500">{{ $entry['time'] }}</span>
                        <span class="rounded-full bg-amber-400/15 px-2.5 py-1 text-xs font-semibold text-amber-300">
                            demo ${{ number_format($entry['amount'], 2) }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif
