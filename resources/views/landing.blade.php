<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gmail Farmer Max</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="pointer-events-none fixed inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,.14),transparent_35%),radial-gradient(circle_at_bottom_right,_rgba(14,165,233,.12),transparent_32%)]"></div>

    <nav class="fixed inset-x-0 top-0 z-20 border-b border-white/10 bg-slate-950/85 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <a href="{{ route('home') }}" class="font-bold tracking-tight">Gmail Farmer <span class="text-emerald-400">Max</span></a>
            @include('partials.search')
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-sm text-slate-300 transition hover:text-white">Log in</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-emerald-400 px-4 py-2 text-sm font-bold text-slate-950 transition hover:bg-emerald-300">Create account</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="mx-auto grid min-h-[720px] max-w-7xl items-center gap-12 px-4 pb-16 pt-32 lg:grid-cols-[1.1fr_.9fr]">
            <div>
                <span class="inline-flex rounded-full border border-emerald-400/30 bg-emerald-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-emerald-300">Verified task rewards</span>
                <h1 class="mt-6 max-w-3xl text-5xl font-black leading-tight tracking-tight md:text-7xl">
                    Complete tasks.<br>
                    <span class="text-emerald-400">Get rewarded.</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-400">
                    Submit your task details, track every review, and withdraw your earnings through Zaad, Edahab, or EVC Plus.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="rounded-lg bg-emerald-400 px-6 py-3 text-sm font-bold text-slate-950 transition hover:bg-emerald-300">Start earning</a>
                    <a href="#features" class="rounded-lg border border-white/15 bg-slate-900/60 px-6 py-3 text-sm font-semibold text-slate-200 transition hover:border-white/30 hover:bg-slate-800">Explore features</a>
                </div>
                <div class="mt-10 flex flex-wrap gap-x-8 gap-y-4">
                    <div>
                        <p class="text-2xl font-bold text-white">$0.25</p>
                        <p class="text-xs uppercase tracking-wider text-slate-500">Per approved task</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-white">10%</p>
                        <p class="text-xs uppercase tracking-wider text-slate-500">Referral bonus</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-white">3</p>
                        <p class="text-xs uppercase tracking-wider text-slate-500">Payout methods</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-7 shadow-2xl shadow-emerald-950/30">
                <div class="flex items-center justify-between border-b border-white/10 pb-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Overview</p>
                        <h2 class="mt-1 text-lg font-bold text-white">Your earning dashboard</h2>
                    </div>
                    <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-medium text-emerald-300">Live</span>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-white/10 bg-slate-950/60 p-4">
                        <p class="text-xs uppercase tracking-wider text-slate-500">Active balance</p>
                        <p class="mt-2 text-3xl font-bold text-emerald-400">$0.00</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-slate-950/60 p-4">
                        <p class="text-xs uppercase tracking-wider text-slate-500">On hold</p>
                        <p class="mt-2 text-3xl font-bold text-amber-300">$0.00</p>
                    </div>
                </div>
                <div class="mt-6 space-y-3">
                    <div class="flex items-center justify-between rounded-lg border border-white/10 bg-slate-950/60 px-4 py-3">
                        <span class="text-sm text-slate-300">Task submission</span>
                        <span class="rounded-full bg-amber-400/15 px-2.5 py-1 text-xs font-medium text-amber-300">Pending</span>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border border-white/10 bg-slate-950/60 px-4 py-3">
                        <span class="text-sm text-slate-300">Withdrawal request</span>
                        <span class="rounded-full bg-emerald-400/15 px-2.5 py-1 text-xs font-medium text-emerald-300">Paid</span>
                    </div>
                </div>
                <a href="{{ route('register') }}" class="mt-6 block rounded-lg bg-emerald-400 py-3 text-center text-sm font-bold text-slate-950 transition hover:bg-emerald-300">Create your account</a>
            </div>
        </section>

        <section id="features" class="border-y border-white/10 bg-white/[.02]">
            <div class="mx-auto max-w-7xl px-4 py-20">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Features</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-white">Built for fast, transparent rewards</h2>
                <p class="mt-3 max-w-2xl text-slate-400">A straightforward workflow from submission to payout, with every status visible in your dashboard.</p>
                <div class="mt-10 grid gap-4 md:grid-cols-3">
                    <article data-search-item class="rounded-xl border border-white/10 bg-slate-900/60 p-6">
                        <p class="text-sm font-bold text-emerald-400">01</p>
                        <h3 class="mt-5 text-xl font-bold text-white">Submit proof</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-400">Share your account email and task details for admin review.</p>
                    </article>
                    <article data-search-item class="rounded-xl border border-white/10 bg-slate-900/60 p-6">
                        <p class="text-sm font-bold text-sky-400">02</p>
                        <h3 class="mt-5 text-xl font-bold text-white">Track reviews</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-400">See approved, pending, and rejected tasks with submission dates.</p>
                    </article>
                    <article data-search-item class="rounded-xl border border-white/10 bg-slate-900/60 p-6">
                        <p class="text-sm font-bold text-amber-400">03</p>
                        <h3 class="mt-5 text-xl font-bold text-white">Withdraw locally</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-400">Request payouts through Zaad, Edahab, or EVC Plus.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-20">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">How it works</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-white">Three steps from task to payout</h2>
                    <p class="mt-3 text-slate-400">No complicated setup. Submit, wait for review, then cash out when your balance is ready.</p>
                    <a href="{{ route('register') }}" class="mt-6 inline-flex rounded-lg bg-emerald-400 px-5 py-3 text-sm font-bold text-slate-950 transition hover:bg-emerald-300">Get started</a>
                </div>
                <div class="space-y-3">
                    <div data-search-item class="flex gap-4 rounded-xl border border-white/10 bg-slate-900/60 p-5">
                        <span class="text-sm font-bold text-emerald-400">01</span>
                        <div>
                            <h3 class="font-bold text-white">Submit your details</h3>
                            <p class="mt-1 text-sm text-slate-400">Add the email and details for the task you completed.</p>
                        </div>
                    </div>
                    <div data-search-item class="flex gap-4 rounded-xl border border-white/10 bg-slate-900/60 p-5">
                        <span class="text-sm font-bold text-sky-400">02</span>
                        <div>
                            <h3 class="font-bold text-white">Get reviewed</h3>
                            <p class="mt-1 text-sm text-slate-400">Admins review each submission and update its status.</p>
                        </div>
                    </div>
                    <div data-search-item class="flex gap-4 rounded-xl border border-white/10 bg-slate-900/60 p-5">
                        <span class="text-sm font-bold text-amber-400">03</span>
                        <div>
                            <h3 class="font-bold text-white">Request withdrawal</h3>
                            <p class="mt-1 text-sm text-slate-400">Choose your local payment method and receive your reward.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-white/10 bg-slate-950/60">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-8 text-sm text-slate-500">
            <p>Gmail Farmer Max</p>
            <div class="flex gap-5">
                <a href="{{ route('login') }}" class="hover:text-slate-200">Log in</a>
                <a href="{{ route('register') }}" class="hover:text-slate-200">Register</a>
            </div>
        </div>
    </footer>
</body>
</html>
