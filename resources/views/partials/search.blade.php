<form method="GET" action="{{ request()->url() }}" role="search" data-page-search data-search-home="{{ route('home') }}" class="flex w-full items-center gap-2 sm:w-auto">
    <label for="site-search" class="sr-only">Search this page</label>
    <div class="relative w-full sm:w-64">
        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="m20 20-3.5-3.5" stroke-linecap="round"></path>
        </svg>
        <input id="site-search" name="q" type="search" value="{{ request('q') }}" placeholder="Search this page..." autocomplete="off" class="w-full rounded-lg border border-white/10 bg-slate-900/80 py-2 pl-9 pr-3 text-sm text-slate-200 placeholder:text-slate-500 transition focus:border-emerald-400/50 focus:outline-none focus:ring-2 focus:ring-emerald-400/20">
    </div>
    <button type="submit" class="rounded-lg border border-white/10 bg-slate-900/80 px-3 py-2 text-xs font-semibold text-slate-300 transition hover:border-white/25 hover:text-white">Search</button>
</form>
<script>
(function () {
    const form = document.querySelector('[data-page-search]');
    if (!form) {
        return;
    }

    const input = form.querySelector('input[name="q"]');

    function searchableElements() {
        return Array.from(document.querySelectorAll('main table tbody tr, main [data-search-item]'));
    }

    function filter(value) {
        const needle = value.trim().toLowerCase();
        searchableElements().forEach(function (element) {
            const matches = needle === '' || element.textContent.toLowerCase().includes(needle);
            element.style.display = matches ? '' : 'none';
        });
    }

    function syncUrl(value) {
        const url = new URL(window.location.href);
        if (value.trim() === '') {
            url.searchParams.delete('q');
        } else {
            url.searchParams.set('q', value.trim());
        }
        window.history.replaceState(null, '', url.toString());
    }

    input.addEventListener('input', function () {
        filter(input.value);
        syncUrl(input.value);
    });

    form.addEventListener('submit', function (event) {
        const value = input.value.trim();
        if (searchableElements().length === 0 && value !== '') {
            form.action = form.dataset.searchHome;
            return;
        }
        event.preventDefault();
        filter(value);
        syncUrl(value);
    });

    window.addEventListener('DOMContentLoaded', function () {
        filter(new URLSearchParams(window.location.search).get('q') || input.value);
    });
})();
</script>
