@extends('layouts.app')

@section('title', 'Links — ' . ($profile->name ?? 'Willy Arif Avines'))
@section('meta_description', 'Quick links and social profiles of Willy Arif Avines.')

@section('content')
    <x-block :reveal="false" class="py-10 sm:py-16">
        <div
            x-data="{
                activeIdx: 0,
                move(delta) {
                    const items = $el.querySelectorAll('[data-link-item]');
                    if (!items.length) return;
                    this.activeIdx = (this.activeIdx + delta + items.length) % items.length;
                    items[this.activeIdx]?.focus();
                }
            }"
            @keydown.down.prevent="move(1)"
            @keydown.up.prevent="move(-1)"
            class="mx-auto max-w-[420px] font-mono"
        >
            <div class="mb-8">
                <h1 class="text-[20px] font-semibold text-[var(--fg)] flex items-center gap-2">
                    <span>{{ $profile->name ?? 'Willy Arif Avines' }}</span>
                    <span class="inline-block h-4 w-2 bg-[var(--accent)] animate-pulse" aria-hidden="true"></span>
                </h1>
                <p class="mt-1 text-[13px] text-[var(--muted)]">
                    {{ $profile->role ?? 'Web Developer (Laravel)' }}
                </p>
            </div>

            {{-- Primary Links --}}
            <nav aria-label="Primary links" class="space-y-2">
                @foreach($primaryLinks as $idx => $link)
                    <a
                        href="{{ str_starts_with($link->url, '/') ? url($link->url) : $link->url }}"
                        @if(str_starts_with($link->url, 'http')) target="_blank" rel="noopener noreferrer" @endif
                        data-link-item
                        @focus="activeIdx = {{ $idx }}"
                        @mouseenter="activeIdx = {{ $idx }}"
                        class="group flex min-h-[44px] items-center justify-between gap-3 rounded-[6px] px-2.5 py-2 text-[14px] text-[var(--muted)] hover:bg-[var(--surface)] hover:text-[var(--fg)] focus:bg-[var(--surface)] focus:text-[var(--fg)] transition-colors"
                    >
                        <span class="flex items-center gap-2.5">
                            <span
                                class="text-[var(--accent)] transition-opacity"
                                :class="activeIdx === {{ $idx }} ? 'opacity-100' : 'opacity-0 group-hover:opacity-100'"
                                aria-hidden="true"
                            >&gt;</span>
                            <span>{{ $link->label }}</span>
                        </span>
                        @if($link->handle)
                            <span class="text-[11px] text-[var(--muted)]">{{ $link->handle }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="my-6 border-t border-[var(--border)]"></div>

            {{-- Secondary Links --}}
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-[13px] text-[var(--muted)]">
                @foreach($secondaryLinks as $link)
                    <a
                        href="{{ $link->url }}"
                        @if(str_starts_with($link->url, 'http')) target="_blank" rel="noopener noreferrer" @endif
                        class="hover:text-[var(--fg)] transition-colors py-1"
                    >
                        {{ $link->label }}
                    </a>
                @endforeach
            </div>

            @if($profile?->email)
                <div class="mt-8 pt-4 border-t border-[var(--border)] flex items-center justify-between gap-3">
                    <span class="text-[12px] text-[var(--muted)] truncate">{{ $profile->email }}</span>
                    <x-copy-button :value="$profile->email" label="Copy email" />
                </div>
            @endif
        </div>
    </x-block>
@endsection
