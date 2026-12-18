<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', ($siteProfile->name ?? 'Willy Arif Avines') . ' — Web Developer (Laravel)')</title>
    <meta name="description" content="@yield('meta_description', 'Personal portfolio of Willy Arif Avines — Web Developer (Laravel), Informatics Engineering student, UMKM digital case studies, internship work, and verified credentials.')">

    {{-- Open Graph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', ($siteProfile->name ?? 'Willy Arif Avines') . ' — Web Developer (Laravel)')">
    <meta property="og:description" content="@yield('meta_description', 'Personal portfolio of Willy Arif Avines — Web Developer (Laravel).')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $siteProfile->name ?? 'Willy Arif Avines' }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" type="application/rss+xml" title="RSS Feed" href="{{ url('/rss.xml') }}">

    {{-- Zero-flash theme initialization --}}
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                var prefersLight = window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches;
                if (saved === 'light' || (!saved && prefersLight)) {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.add('light');
                }
                document.documentElement.classList.add('js-ready');
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body id="top" class="min-h-screen flex flex-col bg-[var(--bg)] text-[var(--fg)] antialiased">
    {{-- Retro Konami exit bar --}}
    <div
        id="retro-exit-bar"
        class="hidden items-center justify-between gap-3 border-b border-[var(--border)] bg-[var(--surface)] px-4 py-2 font-mono text-[12px] text-[var(--fg)]"
    >
        <span>RETRO PHOSPHOR MODE ACTIVE (KONAMI)</span>
        <button
            type="button"
            onclick="window.__exitRetroMode()"
            class="rounded border border-[var(--border)] px-2.5 py-1 hover:border-[var(--accent)] cursor-pointer"
        >
            Exit retro
        </button>
    </div>

    {{-- Sticky Global Header --}}
    <header
        x-data="{ mobileMenuOpen: false }"
        class="sticky top-0 z-40 w-full border-b border-[var(--border)] bg-[var(--bg)]/90 backdrop-blur-md"
    >
        <div class="mx-auto flex h-14 w-full max-w-[750px] items-center justify-between px-4 sm:px-6">
            {{-- Left: compact brand mark on mobile / subtle path on desktop --}}
            <a href="{{ route('portfolio') }}" class="font-mono text-[13px] font-medium tracking-tight text-[var(--fg)] hover:text-[var(--accent)] transition-colors">
                {{ $siteProfile->handle ?? 'willy.dev' }}
            </a>

            {{-- Desktop Nav --}}
            <nav aria-label="Primary" class="hidden sm:flex items-center gap-5 text-[14px]">
                @php
                    $navItems = [
                        ['label' => 'Portfolio', 'route' => 'portfolio', 'match' => 'portfolio'],
                        ['label' => 'Certificates', 'route' => 'certificates.index', 'match' => 'certificates.*'],
                        ['label' => 'Link', 'route' => 'link', 'match' => 'link'],
                        ['label' => 'Resume', 'route' => 'resume', 'match' => 'resume'],
                        ['label' => 'Blog', 'route' => 'blog.index', 'match' => 'blog.*'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @php $isActive = request()->routeIs($item['match']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if($isActive) aria-current="page" @endif
                        class="transition-colors duration-150 {{ $isActive ? 'text-[var(--fg)] font-medium' : 'text-[var(--muted)] hover:text-[var(--fg)]' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="flex items-center gap-1 pl-2 border-l border-[var(--border)]">
                    <button
                        type="button"
                        @click="$dispatch('open-command-palette')"
                        aria-label="Open command palette (Ctrl+K)"
                        title="Command palette (Ctrl+K)"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-[var(--border)] bg-[var(--surface)] font-mono text-[12px] text-[var(--muted)] hover:border-[var(--muted)] hover:text-[var(--fg)] transition-colors cursor-pointer"
                    >
                        /
                    </button>
                    <x-theme-toggle />
                </div>
            </nav>

            {{-- Mobile Controls --}}
            <div class="flex sm:hidden items-center gap-1">
                <button
                    type="button"
                    @click="$dispatch('open-command-palette')"
                    aria-label="Open command palette"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-[6px] font-mono text-[14px] text-[var(--muted)] hover:text-[var(--fg)] cursor-pointer"
                >
                    /
                </button>
                <x-theme-toggle />
                <button
                    type="button"
                    @click="mobileMenuOpen = true"
                    aria-label="Open navigation menu"
                    :aria-expanded="mobileMenuOpen"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-[6px] text-[var(--fg)] hover:bg-[var(--surface)] cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" x2="20" y1="8" y2="8"/>
                        <line x1="4" x2="20" y1="16" y2="16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Bottom Sheet Navigation --}}
        <div
            x-show="mobileMenuOpen"
            x-cloak
            class="fixed inset-0 z-50 sm:hidden"
            role="dialog"
            aria-modal="true"
            aria-label="Mobile navigation"
        >
            <div
                x-show="mobileMenuOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="mobileMenuOpen = false"
                class="fixed inset-0 bg-black/70 backdrop-blur-[2px]"
            ></div>

            <div
                x-show="mobileMenuOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-y-full"
                x-transition:enter-end="translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="translate-y-0"
                x-transition:leave-end="translate-y-full"
                @keydown.escape.window="mobileMenuOpen = false"
                class="fixed inset-x-0 bottom-0 rounded-t-[14px] border-t border-[var(--border)] bg-[var(--surface)] p-4 pb-8 shadow-2xl"
            >
                <div class="mx-auto mb-4 h-1 w-10 rounded-full bg-[var(--border)]" aria-hidden="true"></div>
                <div class="flex items-center justify-between mb-3 px-2">
                    <span class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)]">Navigation</span>
                    <button
                        type="button"
                        @click="mobileMenuOpen = false"
                        aria-label="Close navigation menu"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-[6px] text-[var(--muted)] hover:text-[var(--fg)] cursor-pointer"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                        </svg>
                    </button>
                </div>

                <nav class="flex flex-col gap-1">
                    @foreach($navItems as $item)
                        @php $isActive = request()->routeIs($item['match']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            @click="mobileMenuOpen = false"
                            @if($isActive) aria-current="page" @endif
                            class="flex min-h-[44px] items-center justify-between rounded-[8px] px-3 py-2.5 text-[15px] transition-colors {{ $isActive ? 'bg-[color-mix(in_srgb,var(--accent)_14%,transparent)] text-[var(--fg)] font-medium' : 'text-[var(--muted)] hover:bg-[var(--bg)] hover:text-[var(--fg)]' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            @if($isActive)
                                <span class="h-1.5 w-1.5 rounded-full bg-[var(--accent)]" aria-hidden="true"></span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>
    </header>

    {{-- Main Content Column (max 750px) --}}
    <main class="flex-1 w-full mx-auto max-w-[750px]">
        @yield('content')
    </main>

    {{-- Global Footer --}}
    <x-footer :name="$siteProfile->name ?? 'Willy Arif Avines'" />

    {{-- Global Command Palette (C2) --}}
    <x-command-palette />

    @stack('scripts')
</body>
</html>
