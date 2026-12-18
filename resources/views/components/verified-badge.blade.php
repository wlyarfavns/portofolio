@props(['size' => 16, 'label' => 'Verified'])

<svg
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 24 24"
    fill="none"
    aria-label="{{ $label }}"
    role="img"
    {{ $attributes->merge(['class' => 'inline-block shrink-0 text-[var(--accent)]']) }}
>
    <path
        d="M12 2L14.85 3.65L18.1 3.4L19.45 6.4L22.25 8.15L21.5 11.35L22.95 14.3L20.75 16.75L20.5 20L17.25 20.8L15.05 23.2L12 22.05L8.95 23.2L6.75 20.8L3.5 20L3.25 16.75L1.05 14.3L2.5 11.35L1.75 8.15L4.55 6.4L5.9 3.4L9.15 3.65L12 2Z"
        fill="currentColor"
    />
    <path
        d="M9.5 12.2L11.2 13.9L14.8 10.3"
        stroke="#FFFFFF"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
    />
</svg>
