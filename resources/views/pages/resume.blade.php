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
            <div class="mt-6 space-y-4">
                @foreach($renderedPages as $pageNumber)
                    <div class="relative overflow-hidden rounded-[4px] border border-[var(--border)] bg-white shadow-sm">
                        @if($loop->first && $profile?->resume_pdf)
                            <a
                                href="{{ '/media/' . ltrim($profile->resume_pdf, '/') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                title="Open PDF in new tab"
                                aria-label="Open PDF in new tab"
                                class="absolute top-2.5 right-2.5 z-10 inline-flex h-9 w-9 items-center justify-center rounded-[6px] border border-white/15 bg-[#27272A]/90 text-white shadow-lg backdrop-blur-sm hover:bg-[#3F3F46] transition-colors"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M15 3h6v6"/>
                                    <path d="M10 14 21 3"/>
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                </svg>
                            </a>
                        @endif
                        <img
                            src="{{ '/media/resume/page-' . $pageNumber . '.webp' }}"
                            alt="CV {{ $profile->name ?? 'Willy Arif Avines' }} - Page {{ $pageNumber }}"
                            @if($pageNumber > 1) loading="lazy" @endif
                            class="block w-full h-auto"
                        >
                    </div>
                @endforeach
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
@endsection
