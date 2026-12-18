<button
    type="button"
    @click="window.__toggleTheme($event)"
    aria-label="Toggle color theme"
    title="Toggle theme"
    {{ $attributes->merge([
        'class' => 'inline-flex h-10 w-10 sm:h-8 sm:w-8 items-center justify-center rounded-[6px] border border-transparent text-[var(--muted)] hover:border-[var(--border)] hover:bg-[var(--surface)] hover:text-[var(--fg)] transition-colors duration-150 cursor-pointer',
    ]) }}
>
    {{-- Moon (shown in light mode) --}}
    <svg class="hidden html-light-show w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
    </svg>
    {{-- Sun (shown in dark mode) --}}
    <svg class="html-dark-show w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/>
        <path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
    </svg>
</button>
