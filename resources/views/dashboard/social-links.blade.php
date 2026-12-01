@extends('layouts.app')
@section('title', 'My social media links')
@section('content')
@php($savedLinks = $user->socialLinks())
<div class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-white/10 pb-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">My profile</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-white">My social media links</h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-400">
                Save your personal TikTok, YouTube, Instagram, and Facebook profile links. All fields are optional.
            </p>
        </div>
        <a href="{{ route('dashboard') }}" class="rounded-lg border border-white/15 px-4 py-2.5 text-sm font-semibold text-slate-200 hover:bg-white/5">Back to dashboard</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_380px]">
        <form method="POST" action="{{ route('social-links.update') }}" class="rounded-2xl border border-white/10 bg-slate-900/60 p-6">
            @csrf
            @method('PUT')

            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-white/10 pb-4">
                <div>
                    <h2 class="text-xl font-bold text-white">Edit your links</h2>
                    <p class="mt-1 text-sm text-slate-400">Leave a field empty if you do not want to share that platform.</p>
                </div>
                <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-300">{{ $savedLinks->count() }} saved</span>
            </div>

            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <label class="block text-sm text-slate-300">
                    TikTok profile URL
                    <input type="url" name="social_tiktok" value="{{ old('social_tiktok', $user->social_tiktok) }}"
                        maxlength="2048" placeholder="https://www.tiktok.com/@yourname"
                        class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
                    @error('social_tiktok')<p class="mt-1 text-xs text-red-300">{{ $message }}</p>@enderror
                </label>

                <label class="block text-sm text-slate-300">
                    YouTube profile URL
                    <input type="url" name="social_youtube" value="{{ old('social_youtube', $user->social_youtube) }}"
                        maxlength="2048" placeholder="https://www.youtube.com/@yourchannel"
                        class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
                    @error('social_youtube')<p class="mt-1 text-xs text-red-300">{{ $message }}</p>@enderror
                </label>

                <label class="block text-sm text-slate-300">
                    Instagram profile URL
                    <input type="url" name="social_instagram" value="{{ old('social_instagram', $user->social_instagram) }}"
                        maxlength="2048" placeholder="https://www.instagram.com/yourname"
                        class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
                    @error('social_instagram')<p class="mt-1 text-xs text-red-300">{{ $message }}</p>@enderror
                </label>

                <label class="block text-sm text-slate-300">
                    Facebook profile URL
                    <input type="url" name="social_facebook" value="{{ old('social_facebook', $user->social_facebook) }}"
                        maxlength="2048" placeholder="https://www.facebook.com/yourname"
                        class="mt-2 w-full rounded-md border border-white/10 bg-slate-950 px-3 py-2 text-white">
                    @error('social_facebook')<p class="mt-1 text-xs text-red-300">{{ $message }}</p>@enderror
                </label>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-white/10 pt-4">
                <p class="text-xs text-slate-500">Links must start with http:// or https://.</p>
                <button type="submit" class="rounded-md bg-emerald-400 px-5 py-2.5 text-sm font-bold text-slate-950 hover:bg-emerald-300">Save my links</button>
            </div>
        </form>

        <section class="h-fit rounded-2xl border border-white/10 bg-slate-900/50 p-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Saved links</p>
            <h2 class="mt-1 text-xl font-bold text-white">Your profile preview</h2>
            <p class="mt-1 text-sm text-slate-400">These are the links saved on your account.</p>

            @if ($savedLinks->isNotEmpty())
                @include('partials.social-links', [
                    'socialLinks' => $savedLinks,
                    'wrapperClass' => 'mt-5 flex flex-col gap-2',
                    'linkClass' => 'inline-flex items-center gap-2 rounded-lg border border-white/10 bg-slate-950/60 px-3 py-2.5 text-sm font-semibold text-slate-200 hover:border-emerald-400/40 hover:text-emerald-300',
                ])
            @else
                <div class="mt-5 rounded-lg border border-dashed border-white/10 p-6 text-center text-sm text-slate-400">
                    No links saved yet. Add your first profile link in the form.
                </div>
            @endif

            <div class="mt-6 rounded-lg border border-amber-400/20 bg-amber-400/5 p-4 text-xs text-amber-100/80">
                Your links are personal to your account. Admins can review them from the admin social links page, but only you can edit them.
            </div>
        </section>
    </div>
</div>
@endsection
