@extends('layouts.app')
@section('title', 'User social media links')
@section('content')
<div class="space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-white/10 pb-5">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Admin review</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-white">User social media links</h1>
            <p class="mt-1 max-w-2xl text-sm text-slate-400">
                Read-only review of the personal TikTok, YouTube, Instagram, and Facebook links saved by members.
            </p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-white/15 px-4 py-2.5 text-sm font-semibold text-slate-200 hover:bg-white/5">Back to admin dashboard</a>
    </div>

    <section class="rounded-xl border border-white/10 bg-slate-900/50 p-5">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-white">Submitted profile links</h2>
                <p class="mt-1 text-sm text-slate-400">Only members who have saved at least one social media link are listed.</p>
            </div>
            <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-300">{{ $users->total() }} member{{ $users->total() === 1 ? '' : 's' }}</span>
        </div>

        <div class="mt-5 overflow-x-auto rounded-lg border border-white/10">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Member</th>
                        <th class="px-4 py-3">TikTok</th>
                        <th class="px-4 py-3">YouTube</th>
                        <th class="px-4 py-3">Instagram</th>
                        <th class="px-4 py-3">Facebook</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr data-search-item class="border-t border-white/10">
                            <td class="px-4 py-4">
                                <span class="block font-semibold text-white">{{ $user->name }}</span>
                                <span class="block text-xs text-slate-500">{{ $user->email }}</span>
                                <span class="block text-xs text-slate-500">{{ $user->username }}</span>
                            </td>
                            @foreach ([
                                'social_tiktok' => 'TikTok',
                                'social_youtube' => 'YouTube',
                                'social_instagram' => 'Instagram',
                                'social_facebook' => 'Facebook',
                            ] as $column => $platform)
                                <td class="px-4 py-4">
                                    @if (filled($user->{$column}))
                                        <a href="{{ $user->{$column} }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex max-w-[220px] items-center gap-2 truncate rounded-full bg-sky-400/15 px-2.5 py-1 text-xs font-semibold text-sky-300 hover:underline"
                                            title="{{ $user->{$column} }}">
                                            {{ $platform }}
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-600">Not set</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-400">
                                No members have saved social media links yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $users->links() }}</div>
    </section>
</div>
@endsection
