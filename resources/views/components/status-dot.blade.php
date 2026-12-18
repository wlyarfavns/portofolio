@props(['text' => 'Open to work'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 font-mono text-[12px] text-[var(--muted)]']) }}>
    <span class="relative flex h-2 w-2 shrink-0" aria-hidden="true">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[var(--accent)] opacity-60"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 bg-[var(--accent)]"></span>
    </span>
    <span class="text-[var(--fg)]">{{ $text }}</span>
</span>
