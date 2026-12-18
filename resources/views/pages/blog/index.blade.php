@extends('layouts.app')

@section('title', 'Blog — ' . ($siteProfile->name ?? 'Willy Arif Avines'))
@section('meta_description', 'Technical notes and engineering write-ups by Willy Arif Avines.')

@section('content')
    <x-block :reveal="false">
        <div class="flex flex-wrap items-baseline justify-between gap-3">
            <div>
                <h1 class="text-[28px] sm:text-[32px] font-bold tracking-[-0.03em] font-mono text-[var(--fg)]">blog</h1>
                <p class="mt-1 font-mono text-[13px] text-[var(--muted)]">thoughts on laravel, web engineering &amp; umkm systems</p>
            </div>
            <div class="flex items-center gap-3 font-mono text-[12px] text-[var(--muted)]">
                <a href="{{ url('/rss.xml') }}" class="hover:text-[var(--fg)]">rss.xml</a>
                <span>/</span>
                <a href="{{ url('/llms.txt') }}" class="hover:text-[var(--fg)]">llms.txt</a>
            </div>
        </div>
    </x-block>

    <x-hatch-divider />

    <x-block :reveal="false">
        @if($posts->isEmpty())
            <p class="py-8 text-center font-mono text-[13px] text-[var(--muted)]">No posts published yet.</p>
        @else
            <div class="divide-y divide-[var(--border)]">
                @foreach($posts as $post)
                    <a
                        href="{{ route('blog.show', $post->slug) }}"
                        class="group flex flex-col sm:flex-row sm:items-baseline justify-between gap-1.5 py-4 first:pt-0 last:pb-0"
                    >
                        <div class="min-w-0">
                            <h2 class="font-mono text-[15px] font-medium text-[var(--fg)] group-hover:text-[var(--accent)] transition-colors">
                                {{ $post->title }}
                            </h2>
                            @if($post->excerpt)
                                <p class="mt-1 text-[13px] text-[var(--muted)] line-clamp-2">{{ $post->excerpt }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 font-mono text-[12px] text-[var(--muted)] shrink-0">
                            @if($post->tag)
                                <span class="rounded border border-[var(--border)] bg-[var(--surface)] px-2 py-0.5 text-[11px]">{{ $post->tag }}</span>
                            @endif
                            <span>{{ $post->reading_time }} min</span>
                            <span>&middot;</span>
                            <time datetime="{{ $post->published_at?->toDateString() }}">
                                {{ $post->published_at?->format('M j, Y') }}
                            </time>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </x-block>
@endsection
