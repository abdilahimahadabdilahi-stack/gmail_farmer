@php($links = $socialLinks ?? collect())
@if ($links->isNotEmpty())
    <div class="{{ $wrapperClass ?? 'hm-socials' }}">
        @foreach ($links as $link)
            @php($platform = strtolower($link->platform))
            <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                class="{{ $linkClass ?? 'hm-social' }}" title="Visit {{ $link->platform }}">
                @switch($platform)
                    @case('instagram')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-[18px] w-[18px]" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                            <circle cx="12" cy="12" r="4"></circle>
                            <circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"></circle>
                        </svg>
                        @break
                    @case('facebook')
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-[18px] w-[18px]" aria-hidden="true">
                            <path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5H16V4.9c-.3 0-1.2-.1-2.2-.1-2.2 0-3.7 1.3-3.7 3.9V11H7.7v3h2.4v7h3.4Z"/>
                        </svg>
                        @break
                    @case('telegram')
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-[18px] w-[18px]" aria-hidden="true">
                            <path d="M21.6 4.3 2.9 11.5c-.9.3-.9 1.5.1 1.8l4.6 1.4 1.8 5.4c.2.7 1.1.9 1.6.3l2.5-2.8 4.7 3.5c.6.4 1.5.1 1.7-.7l3-14c.2-1-.7-1.8-1.3-1.1ZM9.2 14.3l8.5-5.7-6.9 6.3-.3 3-1.3-3.6Z"/>
                        </svg>
                        @break
                    @case('tiktok')
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-[18px] w-[18px]" aria-hidden="true">
                            <path d="M16.6 5.82a5.4 5.4 0 0 1-1.1-3.32h-3.1v13.02a2.7 2.7 0 1 1-2.7-2.7c.28 0 .55.04.8.12V9.77a5.88 5.88 0 0 0-.8-.06 5.86 5.86 0 1 0 5.86 5.86V9.2a8.6 8.6 0 0 0 4.3 1.15V7.24a5.36 5.36 0 0 1-3.26-1.42Z"/>
                        </svg>
                        @break
                    @case('youtube')
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-[18px] w-[18px]" aria-hidden="true">
                            <path d="M23.5 6.2a3 3 0 0 0-2.1-2.12C19.5 3.57 12 3.57 12 3.57s-7.5 0-9.4.51A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.12c1.9.51 9.4.51 9.4.51s7.5 0 9.4-.51a3 3 0 0 0 2.1-2.12A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.2 3.6-6.2 3.6Z"/>
                        </svg>
                        @break
                    @default
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-[18px] w-[18px]" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path>
                        </svg>
                @endswitch
                <span>{{ $link->platform }}</span>
            </a>
        @endforeach
    </div>
@endif
