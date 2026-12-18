@props(['value', 'label' => 'Copy'])

<button
    type="button"
    x-data="{ copied: false }"
    @click="
        navigator.clipboard.writeText(@js($value));
        copied = true;
        setTimeout(() => copied = false, 1600);
    "
    :aria-label="copied ? 'Copied to clipboard' : @js($label)"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center gap-1 rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-2 py-1 font-mono text-[11px] text-[var(--muted)] hover:border-[var(--muted)] hover:text-[var(--fg)] transition-colors duration-150 cursor-pointer shrink-0',
    ]) }}
>
    <span x-show="!copied" class="inline-flex items-center gap-1">
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
            <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
        </svg>
        <span>Copy</span>
    </span>
    <span x-show="copied" x-cloak class="inline-flex items-center gap-1 text-[var(--accent)]">
        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 6 9 17l-5-5"/>
        </svg>
        <span>Copied</span>
    </span>
</button>
