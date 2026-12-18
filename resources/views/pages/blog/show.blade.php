@extends('layouts.app')

@section('title', $post->title . ' — Blog')
@section('meta_description', $post->excerpt ?? Str::limit(strip_tags($html), 150))
@section('og_type', 'article')

@section('content')
    {{-- C12 Reading Progress Bar --}}
    <div class="fixed top-14 left-0 right-0 z-30 h-[2px] bg-transparent pointer-events-none">
        <div id="reading-progress-bar" class="h-full bg-[var(--accent)] transition-[width] duration-75" style="width: 0%;"></div>
    </div>

    <x-block :reveal="false">
        <div class="flex items-center justify-between gap-3 mb-4 font-mono text-[12px] text-[var(--muted)]">
            <a href="{{ route('blog.index') }}" class="hover:text-[var(--fg)] transition-colors">&larr; Back to blog</a>
            <x-copy-button :value="url()->current()" label="Copy article link" />
        </div>

        <h1 class="text-[24px] sm:text-[30px] font-bold tracking-[-0.03em] leading-tight text-[var(--fg)]">
            {{ $post->title }}
        </h1>

        <div class="mt-3 flex flex-wrap items-center gap-2 font-mono text-[12px] text-[var(--muted)]">
            <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('M j, Y') }}</time>
            <span>&middot;</span>
            <span>{{ $post->reading_time }} min read</span>
            @if($post->tag)
                <span>&middot;</span>
                <x-chip>{{ $post->tag }}</x-chip>
            @endif
        </div>
    </x-block>

    @if(!empty($toc))
        <x-hatch-divider />
        <x-block :reveal="false">
            <div class="font-mono text-[11px] uppercase tracking-wider text-[var(--muted)] mb-2">Table of Contents</div>
            <ul class="space-y-1 font-mono text-[13px]">
                @foreach($toc as $item)
                    <li class="{{ $item['level'] === 3 ? 'pl-4' : '' }}">
                        <a href="#{{ $item['id'] }}" class="text-[var(--muted)] hover:text-[var(--accent)] transition-colors">
                            {{ $item['text'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-block>
    @endif

    <x-hatch-divider />

    <x-block :reveal="false">
        <article id="blog-article" class="prose-doc">
            {!! $html !!}
        </article>
    </x-block>
@endsection
