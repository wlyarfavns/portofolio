@extends('layouts.app')

@section('title', 'Resume — ' . ($profile->name ?? 'Willy Arif Avines'))
@section('meta_description', 'My professional resume showcasing experience, skills, and education.')

@section('content')
    <x-block :reveal="false" class="no-print">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-[28px] sm:text-[32px] font-bold tracking-[-0.03em] text-[var(--fg)]">Resume</h1>
                <p class="mt-1 font-mono text-[13px] text-[var(--muted)]">
                    My professional resume showcasing experience, skills, and education.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if($profile?->resume_pdf)
                    <a
                        href="{{ '/media/' . ltrim($profile->resume_pdf, '/') }}"
                        download="CV-Willy-Arif-Avines.pdf"
                        class="inline-flex min-h-[38px] items-center gap-1.5 rounded-[6px] bg-[var(--fg)] px-3 py-1.5 font-mono text-[12px] font-medium text-[var(--bg)] hover:opacity-90"
                    >
                        Download PDF
                    </a>
                @endif
                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex min-h-[38px] items-center gap-1.5 rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-3 py-1.5 font-mono text-[12px] text-[var(--fg)] hover:border-[var(--muted)] cursor-pointer"
                >
                    Print
                </button>
            </div>
        </div>

        @php
            $hasRenderedPages = file_exists(storage_path('app/public/resume/page-1.webp'));
            $renderedPages = collect([1, 2, 3])
                ->filter(fn ($i) => file_exists(storage_path("app/public/resume/page-{$i}.webp")))
                ->values();
        @endphp

        @if($hasRenderedPages)
            <div class="relative mt-6 space-y-4">
                @if($profile?->resume_pdf)
                    <a
                        href="{{ '/media/' . ltrim($profile->resume_pdf, '/') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        title="Open PDF in new tab"
                        aria-label="Open PDF in new tab"
                        class="sticky top-18 float-right z-20 m-3 inline-flex h-9 w-9 items-center justify-center rounded-[6px] border border-white/15 bg-[#27272A]/90 text-white shadow-lg backdrop-blur-sm hover:bg-[#3F3F46] transition-colors"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 3h6v6"/>
                            <path d="M10 14 21 3"/>
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                        </svg>
                    </a>
                @endif

                <div class="space-y-4 clear-none">
                    @foreach($renderedPages as $pageNumber)
                        <div class="overflow-hidden rounded-[4px] border border-[var(--border)] bg-white shadow-sm">
                            <img
                                src="{{ '/media/resume/page-' . $pageNumber . '.webp' }}"
                                alt="CV {{ $profile->name ?? 'Willy Arif Avines' }} - Page {{ $pageNumber }}"
                                @if($pageNumber > 1) loading="lazy" @endif
                                class="block w-full h-auto"
                            >
                        </div>
                    @endforeach
                </div>
            </div>
        @elseif($profile?->resume_pdf)
            <div class="mt-6 overflow-hidden rounded-[10px] border border-[var(--border)] bg-[var(--surface)]">
                <iframe
                    src="{{ '/media/' . ltrim($profile->resume_pdf, '/') }}"
                    title="Resume PDF preview"
                    class="h-[520px] sm:h-[680px] w-full"
                ></iframe>
            </div>
        @else
            <div class="mt-6 rounded-[10px] border border-dashed border-[var(--border)] bg-[var(--surface)] p-6 text-center font-mono text-[13px] text-[var(--muted)]">
                PLACEHOLDER: Upload your latest 1-page PDF resume via <span class="text-[var(--fg)]">/admin &rarr; Profiles</span> to enable the embedded PDF preview.
            </div>
        @endif
    </x-block>

    <div class="no-print">
        <x-hatch-divider />
    </div>

    {{-- Web Resume Summary (Printable & Searchable) --}}
    <x-block :reveal="false" class="print-clean">
        <div class="border-b border-[var(--border)] pb-4 mb-5">
            <h2 class="text-[22px] font-bold text-[var(--fg)]">{{ $profile->name ?? 'Willy Arif Avines' }}</h2>
            <p class="text-[14px] text-[var(--muted)]">
                {{ $profile->role ?? 'Web/Apps Developer' }} &middot; {{ $profile->city ?? 'Indonesia' }}
            </p>
            <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 font-mono text-[12px] text-[var(--muted)]">
                @if($profile?->email) <span>{{ $profile->email }}</span> @endif
                @if($profile?->phone) <span>{{ $profile->phone }}</span> @endif
                @if($profile?->domain) <span>{{ $profile->domain }}</span> @endif
            </div>
        </div>

        @if($educations->isNotEmpty())
            <div class="mb-6">
                <h3 class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)] mb-2.5">Education</h3>
                @foreach($educations as $edu)
                    <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                        <div>
                            <div class="font-semibold text-[15px] text-[var(--fg)]">{{ $edu->institution }}</div>
                            <div class="text-[14px] text-[var(--muted)]">
                                {{ $edu->degree }}
                                @if($edu->gpa)
                                    <span class="font-mono text-[12px] text-[var(--fg)]">&middot; GPA {{ $edu->gpa }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="font-mono text-[12px] text-[var(--muted)]">{{ $edu->period }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        @if($experiences->isNotEmpty())
            <div class="mb-6">
                <h3 class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)] mb-2.5">Experience</h3>
                <div class="space-y-4">
                    @foreach($experiences as $exp)
                        <div>
                            <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                                <div class="font-semibold text-[15px] text-[var(--fg)]">{{ $exp->role }} &mdash; {{ $exp->company }}</div>
                                <div class="font-mono text-[12px] text-[var(--muted)]">{{ $exp->period }}</div>
                            </div>
                            @if($exp->summary)
                                <p class="mt-1 text-[14px] text-[var(--muted)]">{{ $exp->summary }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($projects->isNotEmpty())
            <div class="mb-6">
                <h3 class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)] mb-2.5">Selected Projects</h3>
                <div class="space-y-3">
                    @foreach($projects as $proj)
                        <div>
                            <div class="font-semibold text-[14px] text-[var(--fg)]">{{ $proj->title }}</div>
                            <p class="text-[13px] text-[var(--muted)]">{{ $proj->summary }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($skillsByGroup->isNotEmpty())
            <div>
                <h3 class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)] mb-2.5">Technical Skills</h3>
                <div class="space-y-1.5 text-[13px]">
                    @foreach($skillsByGroup as $group => $items)
                        <div>
                            <span class="font-mono font-medium text-[var(--fg)]">{{ $group }}:</span>
                            <span class="text-[var(--muted)]">{{ $items->pluck('name')->implode(', ') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </x-block>
@endsection
