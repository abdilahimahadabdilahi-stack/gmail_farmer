@extends('layouts.app')
@section('title', 'Manage social media links')
@section('content')
@php($platformOptions = ['Instagram', 'TikTok', 'Facebook', 'YouTube', 'Telegram'])
<div class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-white/10 pb-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Admin management</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-white">Social media links</h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-400">
                Only admins can add, edit, activate, or remove the official shaqo-yar social media links shown to users.
            </p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-white/15 px-4 py-2.5 text-sm font-semibold text-slate-200 hover:bg-white/5">Back to admin dashboard</a>
    </div>

    <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
        <h2 class="text-base font-bold text-white">Add a social media link</h2>
        <p class="mt-1 text-sm text-slate-400">Platform names must be unique. Instagram, TikTok, Facebook, and YouTube are supported, and Telegram can also be managed.</p>

        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($platformOptions as $platform)
                <span class="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-300">{{ $platform }}</span>
            @endforeach
        </div>

        <datalist id="social-platform-options">
            @foreach ($platformOptions as $platform)
                <option value="{{ $platform }}"></option>
            @endforeach
        </datalist>

        <form method="POST" action="{{ route('admin.social-links.store') }}" class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-[1fr_2fr_120px_140px_auto]">
            @csrf
            <label class="block text-sm">Platform
                <input type="text" name="platform" value="{{ old('platform') }}" list="social-platform-options" required maxlength="50" placeholder="Instagram, TikTok, Facebook, or YouTube"
                    class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            </label>

            <label class="block text-sm">URL
                <input type="url" name="url" value="{{ old('url') }}" required maxlength="2048" placeholder="https://www.example.com/shaqoyar"
                    class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            </label>

            <label class="block text-sm">Sort order
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" max="999"
                    class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2">
            </label>

            <label class="flex items-center gap-2 self-end rounded-md border border-white/10 bg-slate-950 px-3 py-2.5 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="rounded border-white/20 bg-slate-900">
                Active
            </label>

            <button class="self-end rounded-md bg-emerald-400 px-5 py-2.5 text-sm font-bold text-slate-950 hover:bg-emerald-300">Add link</button>
        </form>
    </section>

    <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-white">Managed links</h2>
                <p class="mt-1 text-sm text-slate-400">Edit the official links below or remove ones that are no longer used.</p>
            </div>
            <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-300">{{ $socialLinks->count() }} link{{ $socialLinks->count() === 1 ? '' : 's' }}</span>
        </div>

        <div class="mt-5 space-y-3">
            @forelse ($socialLinks as $socialLink)
                <div data-search-item class="rounded-lg border border-white/10 bg-slate-950/60 p-4">
                    <form method="POST" action="{{ route('admin.social-links.update', $socialLink) }}" class="grid gap-3 md:grid-cols-2 xl:grid-cols-[1fr_2fr_110px_120px_auto_auto]">
                        @csrf
                        @method('PUT')

                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Platform
                            <input type="text" name="platform" value="{{ $socialLink->platform }}" list="social-platform-options" required maxlength="50"
                                class="mt-1 w-full rounded-md border border-white/10 bg-slate-900 px-3 py-2 text-sm font-normal normal-case tracking-normal text-slate-100">
                        </label>

                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">URL
                            <input type="url" name="url" value="{{ $socialLink->url }}" required maxlength="2048"
                                class="mt-1 w-full rounded-md border border-white/10 bg-slate-900 px-3 py-2 text-sm font-normal normal-case tracking-normal text-slate-100">
                        </label>

                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Sort
                            <input type="number" name="sort_order" value="{{ $socialLink->sort_order }}" min="0" max="999"
                                class="mt-1 w-full rounded-md border border-white/10 bg-slate-900 px-3 py-2 text-sm font-normal tracking-normal text-slate-100">
                        </label>

                        <label class="flex items-center gap-2 self-end rounded-md border border-white/10 bg-slate-900 px-3 py-2 text-sm">
                            <input type="checkbox" name="is_active" value="1" @checked($socialLink->is_active) class="rounded border-white/20 bg-slate-950">
                            Active
                        </label>

                        <button class="self-end rounded-md bg-emerald-400 px-4 py-2 text-sm font-bold text-slate-950 hover:bg-emerald-300">Save</button>

                        <a href="{{ $socialLink->url }}" target="_blank" rel="noopener noreferrer" class="self-end rounded-md border border-white/15 px-4 py-2 text-center text-sm font-semibold text-sky-300 hover:bg-white/5">Open</a>
                    </form>

                    <form method="POST" action="{{ route('admin.social-links.destroy', $socialLink) }}" onsubmit="return confirm('Remove this social media link?')" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-md border border-red-400/20 px-3 py-2 text-xs font-semibold text-red-300 hover:bg-red-400/10">Remove link</button>
                    </form>
                </div>
            @empty
                <p class="rounded-lg border border-dashed border-white/10 p-6 text-center text-sm text-slate-400">No social media links configured yet.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
