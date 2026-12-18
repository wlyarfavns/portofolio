@props(['title', 'meta' => null])

<div {{ $attributes->merge(['class' => 'flex items-baseline justify-between gap-3 mb-4']) }}>
    <h2 class="text-[18px] font-semibold tracking-[-0.02em] text-[var(--fg)]">
        {{ $title }}
    </h2>
    @if($meta !== null)
        <span class="font-mono text-[12px] text-[var(--muted)] shrink-0">{{ $meta }}</span>
    @endif
</div>
