@props(['active' => false, 'as' => 'span'])

@php
    $classes = 'inline-flex items-center gap-1.5 rounded-[6px] border px-2.5 py-1 font-mono text-[12px] leading-none transition-colors duration-150 ' .
        ($active
            ? 'border-[var(--accent)] bg-[color-mix(in_srgb,var(--accent)_14%,transparent)] text-[var(--fg)]'
            : 'border-[var(--border)] bg-[var(--surface)] text-[var(--muted)] hover:border-[var(--muted)] hover:text-[var(--fg)]');
@endphp

@if($as === 'button')
    <button type="button" {{ $attributes->merge(['class' => $classes . ' cursor-pointer']) }}>
        {{ $slot }}
    </button>
@else
    <span {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </span>
@endif
