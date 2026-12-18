@props(['name' => 'Willy Arif Avines'])

<footer class="mx-auto w-full max-w-[750px] px-4 sm:px-0 py-8 text-center">
    <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-2 font-mono text-[12px] text-[var(--muted)]">
        <span>&copy; {{ date('Y') }} {{ $name }}</span>
        <span aria-hidden="true">/</span>
        <a href="{{ url('/llms.txt') }}" class="hover:text-[var(--fg)] transition-colors">llms.txt</a>
        <span aria-hidden="true">/</span>
        <a href="{{ url('/rss.xml') }}" aria-label="RSS Feed" class="inline-flex items-center gap-1 hover:text-[var(--fg)] transition-colors">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/>
            </svg>
            <span>rss</span>
        </a>
        <span aria-hidden="true">/</span>
        <a href="#top" class="hover:text-[var(--fg)] transition-colors">top &uarr;</a>
    </div>
</footer>
