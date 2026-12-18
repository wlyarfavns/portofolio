@props(['id' => null, 'flush' => false, 'reveal' => true])

<section
    @if($id) id="{{ $id }}" @endif
    {{ $attributes->merge([
        'class' => 'border-x border-b border-[var(--border)] bg-[var(--bg)] ' . ($flush ? '' : 'p-4 sm:p-6 ') . ($reveal ? 'reveal-block' : ''),
    ]) }}
>
    {{ $slot }}
</section>
