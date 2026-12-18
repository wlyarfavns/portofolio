@extends('layouts.app')

@section('title', $project->title . ' — Case Study')
@section('meta_description', $project->summary)

@section('content')
    <x-block :reveal="false">
        <div class="flex items-center justify-between gap-3 mb-4 font-mono text-[12px] text-[var(--muted)]">
            <a href="{{ route('portfolio') }}" class="hover:text-[var(--fg)] transition-colors">&larr; Portfolio</a>
            <span class="uppercase text-[var(--accent)]">{{ $project->kind }}</span>
        </div>

        <h1 class="text-[24px] sm:text-[30px] font-bold tracking-[-0.03em] leading-tight text-[var(--fg)]">
            {{ $project->title }}
        </h1>

        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-[12px] text-[var(--muted)]">
            <span>{{ $project->period_label }}</span>
            @if($project->role)
                <span>&middot;</span>
                <span>{{ $project->role }}</span>
            @endif
        </div>

        <p class="mt-4 text-[15px] leading-relaxed text-[var(--fg)]">
            {{ $project->summary }}
        </p>

        <div class="mt-4 flex flex-wrap gap-2">
            @if($project->demo_url)
                <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[38px] items-center gap-1.5 rounded-[6px] bg-[var(--accent)] px-3.5 py-1.5 font-mono text-[12px] font-medium text-white hover:opacity-90">
                    Live demo &#8599;
                </a>
            @endif
            @if($project->repo_url)
                <a href="{{ $project->repo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[38px] items-center gap-1.5 rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-3.5 py-1.5 font-mono text-[12px] text-[var(--fg)] hover:border-[var(--muted)]">
                    Repository &#8599;
                </a>
            @endif
        </div>
    </x-block>

    @if($project->problem || $project->solution || !empty($project->impact))
        <x-hatch-divider />
        <x-block :reveal="false" class="space-y-6">
            @if($project->problem)
                <div>
                    <h2 class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)] mb-2">Problem</h2>
                    <p class="text-[15px] leading-relaxed text-[var(--fg)]">{{ $project->problem }}</p>
                </div>
            @endif

            @if($project->solution)
                <div>
                    <h2 class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)] mb-2">Solution</h2>
                    <p class="text-[15px] leading-relaxed text-[var(--fg)]">{{ $project->solution }}</p>
                </div>
            @endif

            @if(!empty($project->impact))
                <div>
                    <h2 class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)] mb-2">Measured Impact</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach($project->impact as $metric)
                            <div class="rounded-[8px] border border-[var(--border)] bg-[var(--surface)] p-3">
                                <div class="font-mono text-[20px] font-semibold text-[var(--fg)]">{{ $metric['value'] ?? '' }}</div>
                                <div class="text-[12px] text-[var(--muted)]">{{ $metric['label'] ?? '' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </x-block>
    @endif

    @if(!empty($project->tech))
        <x-hatch-divider />
        <x-block :reveal="false">
            <h2 class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)] mb-3">Tech Stack</h2>
            <div class="flex flex-wrap gap-1.5">
                @foreach($project->tech as $t)
                    <x-chip>{{ $t }}</x-chip>
                @endforeach
            </div>
        </x-block>
    @endif

    @if($project->cover || !empty($project->gallery))
        <x-hatch-divider />
        <x-block :reveal="false">
            <h2 class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)] mb-3">Screenshots</h2>
            <div class="grid grid-cols-1 gap-4">
                @if($project->cover)
                    <img src="{{ Storage::disk('public')->url($project->cover) }}" alt="{{ $project->title }} cover" class="w-full rounded-[10px] border border-[var(--border)] object-cover">
                @endif
                @foreach($project->gallery ?? [] as $img)
                    <img src="{{ Storage::disk('public')->url($img) }}" alt="{{ $project->title }} screenshot" loading="lazy" class="w-full rounded-[10px] border border-[var(--border)] object-cover">
                @endforeach
            </div>
        </x-block>
    @endif

    @if($prevProject || $nextProject)
        <x-hatch-divider />
        <x-block :reveal="false">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 font-mono text-[12px]">
                <div>
                    @if($prevProject)
                        <a href="{{ route('projects.show', $prevProject->slug) }}" class="block rounded-[8px] border border-[var(--border)] bg-[var(--surface)] p-3 hover:border-[var(--muted)]">
                            <div class="text-[var(--muted)]">&larr; Previous</div>
                            <div class="mt-1 truncate text-[var(--fg)] font-sans font-medium">{{ $prevProject->title }}</div>
                        </a>
                    @endif
                </div>
                <div class="sm:text-right">
                    @if($nextProject)
                        <a href="{{ route('projects.show', $nextProject->slug) }}" class="block rounded-[8px] border border-[var(--border)] bg-[var(--surface)] p-3 hover:border-[var(--muted)]">
                            <div class="text-[var(--muted)]">Next &rarr;</div>
                            <div class="mt-1 truncate text-[var(--fg)] font-sans font-medium">{{ $nextProject->title }}</div>
                        </a>
                    @endif
                </div>
            </div>
        </x-block>
    @endif
@endsection
