@extends('layouts.app')

@section('title', ($profile->name ?? 'Willy Arif Avines') . ' — ' . ($profile->role ?? 'Web Developer (Laravel)'))

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => $profile->name ?? 'Willy Arif Avines',
    'jobTitle' => $profile->role ?? 'Web Developer (Laravel)',
    'url' => url('/'),
    'email' => $profile?->email ? 'mailto:' . $profile->email : null,
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => $profile->city ?? 'Indonesia',
    ],
    'alumniOf' => [
        '@type' => 'CollegeOrUniversity',
        'name' => 'Universitas Harkat Negeri',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
    {{-- C3 Hero Terminal Boot Log (once per session, skipped if reduced-motion) --}}
    <div
        x-data="{
            showBoot: false,
            lines: [
                '> initializing portfolio.sys ...',
                '> user: {{ $profile->name ?? 'Willy Arif Avines' }}',
                '> role: {{ $profile->role ?? 'Web Developer (Laravel)' }}',
                '> status: {{ $profile->availability_status ?? 'Open to work' }}'
            ],
            visibleCount: 0,
            init() {
                const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (reduced || sessionStorage.getItem('boot_seen')) return;
                this.showBoot = true;
                let i = 0;
                const timer = setInterval(() => {
                    i++;
                    this.visibleCount = i;
                    if (i >= this.lines.length) {
                        clearInterval(timer);
                        setTimeout(() => this.finish(), 450);
                    }
                }, 220);
            },
            finish() {
                this.showBoot = false;
                sessionStorage.setItem('boot_seen', '1');
            }
        }"
        x-show="showBoot"
        x-cloak
        class="border-x border-b border-[var(--border)] bg-[var(--surface)] p-4 sm:p-6 font-mono text-[13px]"
    >
        <div class="flex items-center justify-between mb-2">
            <span class="text-[11px] uppercase tracking-wider text-[var(--muted)]">boot.log</span>
            <button type="button" @click="finish()" class="text-[12px] text-[var(--accent)] hover:underline cursor-pointer">
                Skip &rarr;
            </button>
        </div>
        <div class="space-y-1 text-[var(--fg)]">
            <template x-for="(line, idx) in lines" :key="idx">
                <div x-show="idx < visibleCount" x-text="line"></div>
            </template>
        </div>
    </div>

    {{-- HERO BLOCK --}}
    <x-block :reveal="false">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-5">
            @if($profile?->avatar)
                <img
                    src="{{ Storage::disk('public')->url($profile->avatar) }}"
                    alt="{{ $profile->name }}"
                    width="84"
                    height="84"
                    class="h-[84px] w-[84px] rounded-full border border-[var(--border)] object-cover shrink-0"
                >
            @else
                <div
                    class="flex h-[84px] w-[84px] shrink-0 items-center justify-center rounded-full border border-[var(--border)] bg-[var(--surface)] font-mono text-[22px] font-semibold text-[var(--fg)]"
                    aria-label="{{ $profile->name ?? 'Willy Arif Avines' }}"
                >
                    WA
                </div>
            @endif

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-[24px] sm:text-[28px] font-bold tracking-[-0.03em] leading-tight text-[var(--fg)]">
                        {{ $profile->name ?? 'Willy Arif Avines' }}
                    </h1>
                    @if($profile?->verified ?? true)
                        <x-verified-badge :size="18" />
                    @endif
                </div>
                <p class="mt-1 text-[15px] text-[var(--muted)]">
                    {{ $profile->role ?? 'Web Developer (Laravel)' }}
                    @if($profile?->graduation_label)
                        <span class="mx-1.5 text-[var(--border)]">&middot;</span>
                        <span class="font-mono text-[12px] rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-2 py-0.5 text-[var(--muted)]">
                            {{ $profile->graduation_label }}
                        </span>
                    @endif
                </p>

                {{-- Quick Social Links --}}
                <div class="mt-3 flex flex-wrap items-center gap-x-2 gap-y-1 font-mono text-[13px] text-[var(--muted)]">
                    @foreach($primaryLinks->take(3) as $idx => $link)
                        @if($idx > 0)
                            <span aria-hidden="true">/</span>
                        @endif
                        <a
                            href="{{ $link->url }}"
                            @if(str_starts_with($link->url, 'http')) target="_blank" rel="noopener noreferrer" @endif
                            class="underline decoration-[var(--border)] underline-offset-4 hover:text-[var(--fg)] hover:decoration-[var(--accent)] transition-colors"
                        >
                            {{ $link->label }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </x-block>

    <x-hatch-divider />

    {{-- INFO BLOCK --}}
    <x-block>
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-3 border-b border-[var(--border)]">
            <x-status-dot :text="$profile->availability_status ?? 'Open to work'" />
            <x-local-clock />
        </div>

        <ul class="space-y-2.5 text-[14px]">
            <li class="flex items-start gap-3">
                <span class="font-mono text-[var(--muted)] select-none" aria-hidden="true">*</span>
                <span class="text-[var(--fg)]">{{ $profile->role ?? 'Web Developer (Laravel)' }} &mdash; {{ $profile->graduation_label ?? 'Class of 2027' }}</span>
            </li>
            @if($profile?->city)
                <li class="flex items-start gap-3">
                    <span class="font-mono text-[var(--muted)] select-none" aria-hidden="true">*</span>
                    <span class="text-[var(--fg)]">{{ $profile->city }}</span>
                </li>
            @endif
            @if($profile?->email)
                <li class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="font-mono text-[var(--muted)] select-none" aria-hidden="true">*</span>
                        <a href="mailto:{{ $profile->email }}" class="truncate text-[var(--fg)] hover:text-[var(--accent)] transition-colors">
                            {{ $profile->email }}
                        </a>
                    </div>
                    <x-copy-button :value="$profile->email" label="Copy email address" />
                </li>
            @endif
            @if($profile?->phone)
                <li class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="font-mono text-[var(--muted)] select-none" aria-hidden="true">*</span>
                        <a href="tel:{{ $profile->phone }}" class="font-mono text-[13px] text-[var(--fg)] hover:text-[var(--accent)] transition-colors">
                            {{ $profile->phone }}
                        </a>
                    </div>
                    <x-copy-button :value="$profile->phone" label="Copy phone number" />
                </li>
            @endif
            @if($profile?->domain)
                <li class="flex items-start gap-3">
                    <span class="font-mono text-[var(--muted)] select-none" aria-hidden="true">*</span>
                    <span class="font-mono text-[13px] text-[var(--muted)]">{{ $profile->domain }}</span>
                </li>
            @endif
        </ul>
    </x-block>

    <x-hatch-divider />

    {{-- ABOUT BLOCK (with C6 Project Link Hover Preview) --}}
    <x-block>
        <x-section-title title="About" />
        <div class="space-y-4 text-[15px] leading-[1.75] text-[color-mix(in_srgb,var(--fg)_88%,var(--muted))]">
            @foreach(preg_split('/\R{2,}/', trim($profile->summary ?? '')) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        @if($projects->isNotEmpty())
            <div class="mt-4 pt-4 border-t border-[var(--border)] flex flex-wrap items-center gap-2 text-[13px]">
                <span class="font-mono text-[12px] text-[var(--muted)]">Key work:</span>
                @foreach($projects->take(3) as $proj)
                    <div x-data="{ open: false }" class="relative inline-block" @mouseenter="open = true" @mouseleave="open = false">
                        <a
                            href="{{ route('projects.show', $proj->slug) }}"
                            @focus="open = true"
                            @blur="open = false"
                            class="underline decoration-[var(--border)] underline-offset-4 hover:text-[var(--accent)] hover:decoration-[var(--accent)] transition-colors"
                        >
                            {{ Str::before($proj->title, ' —') }}
                        </a>
                        <div
                            x-show="open"
                            x-cloak
                            x-transition.opacity.duration.150ms
                            class="hidden sm:block absolute left-0 bottom-full mb-2 z-30 w-64 rounded-[10px] border border-[var(--border)] bg-[var(--surface)] p-3 shadow-xl pointer-events-none"
                        >
                            <div class="font-mono text-[11px] uppercase text-[var(--accent)]">{{ $proj->kind }} &middot; {{ $proj->period_label }}</div>
                            <div class="mt-1 text-[13px] font-semibold text-[var(--fg)] leading-snug">{{ $proj->title }}</div>
                            @if(!empty($proj->tech))
                                <div class="mt-2 flex flex-wrap gap-1">
                                    @foreach(array_slice($proj->tech, 0, 3) as $t)
                                        <span class="rounded border border-[var(--border)] px-1.5 py-0.5 font-mono text-[10px] text-[var(--muted)]">{{ $t }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                    @if(!$loop->last)
                        <span class="text-[var(--border)]">&middot;</span>
                    @endif
                @endforeach
            </div>
        @endif
    </x-block>

    {{-- HIGHLIGHT PKM CASE STUDY --}}
    @if($highlightPkm)
        <x-hatch-divider />
        <x-block>
            <x-section-title title="Featured Case Study (PKM)" meta="UMKM Digitalization" />
            <div class="rounded-[10px] border border-[var(--border)] bg-[var(--surface)] p-4 sm:p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="font-mono text-[11px] uppercase tracking-wider text-[var(--accent)]">PKM &middot; {{ $highlightPkm->period_label }}</span>
                    @if($highlightPkm->role)
                        <span class="font-mono text-[11px] text-[var(--muted)]">{{ $highlightPkm->role }}</span>
                    @endif
                </div>

                <h3 class="mt-2 text-[17px] font-semibold text-[var(--fg)]">
                    {{ $highlightPkm->title }}
                </h3>

                <p class="mt-2 text-[14px] text-[var(--muted)] leading-relaxed">
                    {{ $highlightPkm->summary }}
                </p>

                @if(!empty($highlightPkm->impact))
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        @foreach(array_slice($highlightPkm->impact, 0, 3) as $metric)
                            <div class="rounded-[6px] border border-[var(--border)] bg-[var(--bg)] px-3 py-2">
                                <div class="font-mono text-[16px] font-semibold text-[var(--fg)]">{{ $metric['value'] ?? '' }}</div>
                                <div class="text-[12px] text-[var(--muted)]">{{ $metric['label'] ?? '' }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-[var(--border)]">
                    <div class="flex flex-wrap gap-1.5">
                        @foreach(array_slice($highlightPkm->tech ?? [], 0, 4) as $t)
                            <x-chip>{{ $t }}</x-chip>
                        @endforeach
                    </div>
                    <a
                        href="{{ route('projects.show', $highlightPkm->slug) }}"
                        class="magnetic-btn inline-flex items-center gap-1.5 rounded-[6px] border border-[var(--border)] bg-[var(--bg)] px-3 py-1.5 font-mono text-[12px] text-[var(--fg)] hover:border-[var(--accent)] transition-colors"
                    >
                        <span>Read case study</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </x-block>
    @endif

    {{-- EXPERIENCE BLOCK (C7 Timeline + C9 Expandable) --}}
    @if($experiences->isNotEmpty())
        <x-hatch-divider />
        <x-block>
            <x-section-title title="Experience" :meta="$experiences->count() . ' ' . Str::plural('role', $experiences->count())" />

            <div id="experience-timeline" class="relative pl-6 space-y-6">
                <div class="absolute left-[7px] top-2 bottom-2 w-px bg-[var(--border)]" aria-hidden="true"></div>
                <div id="experience-progress" class="absolute left-[7px] top-2 w-px bg-[var(--accent)] transition-[height] duration-75" style="height: 0%;" aria-hidden="true"></div>

                @foreach($experiences as $exp)
                    <div x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }" class="relative">
                        <span
                            class="absolute -left-6 top-1.5 flex h-3.5 w-3.5 items-center justify-center rounded-full border border-[var(--border)] bg-[var(--bg)]"
                            aria-hidden="true"
                        >
                            <span class="h-1.5 w-1.5 rounded-full {{ $exp->is_current ? 'bg-[var(--accent)]' : 'bg-[var(--muted)]' }}"></span>
                        </span>

                        <button
                            type="button"
                            @click="open = !open"
                            :aria-expanded="open"
                            class="w-full text-left flex items-start justify-between gap-3 group cursor-pointer"
                        >
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-[15px] text-[var(--fg)] group-hover:text-[var(--accent)] transition-colors">
                                        {{ $exp->company }}
                                    </span>
                                    @if($exp->is_current)
                                        <span class="h-1.5 w-1.5 rounded-full bg-[var(--accent)]" title="Current"></span>
                                    @endif
                                </div>
                                <div class="text-[14px] text-[var(--muted)]">
                                    {{ $exp->role }}
                                </div>
                                <div class="mt-0.5 font-mono text-[12px] text-[var(--muted)]">
                                    {{ $exp->period }} &middot; {{ ucfirst($exp->kind) }}
                                </div>
                            </div>

                            <span class="mt-1 font-mono text-[12px] text-[var(--muted)] shrink-0" x-text="open ? '−' : '+'">+</span>
                        </button>

                        <div x-show="open" x-collapse x-cloak class="mt-3 space-y-2.5 text-[14px] text-[var(--muted)]">
                            @if($exp->summary)
                                <p>{{ $exp->summary }}</p>
                            @endif
                            @if($exp->contribution)
                                <p class="text-[var(--fg)]">{{ $exp->contribution }}</p>
                            @endif
                            @if(!empty($exp->tech))
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach($exp->tech as $t)
                                        <x-chip>{{ $t }}</x-chip>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </x-block>
    @endif

    {{-- EDUCATION BLOCK --}}
    @if($educations->isNotEmpty())
        <x-hatch-divider />
        <x-block>
            <x-section-title title="Education" />
            <div class="space-y-4">
                @foreach($educations as $edu)
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                        <div>
                            <h3 class="text-[15px] font-semibold text-[var(--fg)]">{{ $edu->institution }}</h3>
                            <p class="text-[14px] text-[var(--muted)]">{{ $edu->degree }}</p>
                            @if($edu->notes)
                                <p class="mt-1.5 text-[13px] text-[var(--muted)]">{{ $edu->notes }}</p>
                            @endif
                            @if(!empty($edu->coursework))
                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                    @foreach($edu->coursework as $course)
                                        <x-chip>{{ $course }}</x-chip>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="font-mono text-[12px] text-[var(--muted)] shrink-0 sm:text-right">
                            <div>{{ $edu->period }}</div>
                            @if($edu->gpa)
                                <div class="mt-0.5 text-[var(--fg)]">GPA {{ $edu->gpa }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </x-block>
    @endif

    {{-- SKILLS BLOCK (Honest labels, no percentage bars) --}}
    @if($skillsByGroup->isNotEmpty())
        <x-hatch-divider />
        <x-block>
            <x-section-title title="Skills" meta="Honest stack" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($skillsByGroup as $groupName => $items)
                    <div class="rounded-[10px] border border-[var(--border)] bg-[var(--surface)] p-3.5">
                        <h3 class="font-mono text-[12px] uppercase tracking-wider text-[var(--muted)] mb-2.5">{{ $groupName }}</h3>
                        <ul class="space-y-2">
                            @foreach($items as $skill)
                                <li class="flex items-center justify-between gap-2 text-[13px]">
                                    <span class="font-medium text-[var(--fg)]">{{ $skill->name }}</span>
                                    <span class="font-mono text-[11px] {{ $skill->status === 'Used in project' ? 'text-[var(--accent)]' : 'text-[var(--muted)]' }}">
                                        {{ $skill->status }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </x-block>
    @endif

    {{-- PROJECTS BLOCK (C8 Filter + C9 Expandable + Show More) --}}
    @if($projects->isNotEmpty())
        <x-hatch-divider />
        <x-block>
            <div
                x-data="{
                    activeTech: 'all',
                    showAll: false,
                    matches(techs) {
                        return this.activeTech === 'all' || techs.includes(this.activeTech);
                    }
                }"
            >
                <x-section-title title="Projects" :meta="$projects->count() . ' total'" />

                {{-- Tech Filter Chips --}}
                @if($projectTechTags->isNotEmpty())
                    <div class="mb-4 flex flex-wrap gap-1.5" role="group" aria-label="Filter projects by technology">
                        <button
                            type="button"
                            @click="activeTech = 'all'; showAll = true"
                            :class="activeTech === 'all' ? 'border-[var(--accent)] text-[var(--fg)] bg-[color-mix(in_srgb,var(--accent)_14%,transparent)]' : 'border-[var(--border)] text-[var(--muted)] bg-[var(--surface)]'"
                            class="rounded-[6px] border px-2.5 py-1 font-mono text-[12px] transition-colors cursor-pointer"
                        >
                            All
                        </button>
                        @foreach($projectTechTags as $tag)
                            <button
                                type="button"
                                @click="activeTech = @js($tag); showAll = true"
                                :class="activeTech === @js($tag) ? 'border-[var(--accent)] text-[var(--fg)] bg-[color-mix(in_srgb,var(--accent)_14%,transparent)]' : 'border-[var(--border)] text-[var(--muted)] bg-[var(--surface)]'"
                                class="rounded-[6px] border px-2.5 py-1 font-mono text-[12px] transition-colors cursor-pointer"
                            >
                                {{ $tag }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="divide-y divide-[var(--border)] border border-[var(--border)] rounded-[10px] overflow-hidden">
                    @foreach($projects as $idx => $project)
                        <div
                            x-data="{ open: {{ $idx === 0 ? 'true' : 'false' }}, techs: @js($project->tech ?? []) }"
                            x-show="matches(techs) && (showAll || {{ $idx }} < 3)"
                            class="bg-[var(--bg)] p-4 transition-colors"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <button
                                    type="button"
                                    @click="open = !open"
                                    :aria-expanded="open"
                                    class="text-left min-w-0 flex-1 group cursor-pointer"
                                >
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-[15px] font-semibold text-[var(--fg)] group-hover:text-[var(--accent)] transition-colors">
                                            {{ $project->title }}
                                        </h3>
                                        <span class="font-mono text-[11px] uppercase text-[var(--muted)]">{{ $project->kind }}</span>
                                    </div>
                                    <div class="mt-0.5 font-mono text-[12px] text-[var(--muted)]">
                                        {{ $project->period_label }}
                                    </div>
                                </button>

                                <div class="flex items-center gap-2 shrink-0">
                                    <a
                                        href="{{ route('projects.show', $project->slug) }}"
                                        aria-label="Open {{ $project->title }} details"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-[var(--border)] text-[var(--muted)] hover:border-[var(--accent)] hover:text-[var(--fg)] transition-colors"
                                    >
                                        &rarr;
                                    </a>
                                    <button
                                        type="button"
                                        @click="open = !open"
                                        :aria-label="open ? 'Collapse project' : 'Expand project'"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-[var(--border)] font-mono text-[13px] text-[var(--muted)] hover:text-[var(--fg)] cursor-pointer"
                                        x-text="open ? '−' : '+'"
                                    >+</button>
                                </div>
                            </div>

                            <div x-show="open" x-collapse x-cloak class="mt-3 space-y-3">
                                <p class="text-[14px] text-[var(--muted)] leading-relaxed">
                                    {{ $project->summary }}
                                </p>

                                @if(!empty($project->tech))
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($project->tech as $t)
                                            <x-chip>{{ $t }}</x-chip>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="flex flex-wrap items-center gap-3 pt-1 font-mono text-[12px]">
                                    <a href="{{ route('projects.show', $project->slug) }}" class="text-[var(--accent)] hover:underline">
                                        Case study &rarr;
                                    </a>
                                    @if($project->repo_url)
                                        <a href="{{ $project->repo_url }}" target="_blank" rel="noopener noreferrer" class="text-[var(--muted)] hover:text-[var(--fg)]">
                                            Repository &#8599;
                                        </a>
                                    @endif
                                    @if($project->demo_url)
                                        <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="text-[var(--muted)] hover:text-[var(--fg)]">
                                            Live demo &#8599;
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($projects->count() > 3)
                    <div class="mt-4 text-center" x-show="activeTech === 'all'">
                        <button
                            type="button"
                            @click="showAll = !showAll"
                            class="inline-flex items-center gap-1.5 rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-4 py-2 font-mono text-[12px] text-[var(--fg)] hover:border-[var(--muted)] cursor-pointer"
                            x-text="showAll ? 'Show Less' : 'Show More ({{ $projects->count() - 3 }} more)'"
                        ></button>
                    </div>
                @endif
            </div>
        </x-block>
    @endif

    {{-- CERTIFICATES SUMMARY --}}
    @if($featuredCertificates->isNotEmpty())
        <x-hatch-divider />
        <x-block>
            <div class="flex items-baseline justify-between gap-3 mb-4">
                <h2 class="text-[18px] font-semibold tracking-[-0.02em] text-[var(--fg)]">Certificates</h2>
                <a href="{{ route('certificates.index') }}" class="font-mono text-[12px] text-[var(--accent)] hover:underline">
                    View all &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach($featuredCertificates as $cert)
                    <a
                        href="{{ route('certificates.index', ['id' => $cert->slug]) }}"
                        class="group block rounded-[10px] border border-[var(--border)] bg-[var(--surface)] p-3 hover:border-[var(--muted)] transition-colors"
                    >
                        <div class="aspect-[4/3] w-full overflow-hidden rounded-[6px] border border-[var(--border)] bg-[var(--bg)]">
                            <img
                                src="{{ Storage::disk('public')->url($cert->image) }}"
                                alt="{{ $cert->title }}"
                                loading="lazy"
                                class="h-full w-full object-contain"
                            >
                        </div>
                        <div class="mt-2.5 flex items-start justify-between gap-1.5">
                            <h3 class="text-[13px] font-medium text-[var(--fg)] line-clamp-2 group-hover:text-[var(--accent)] transition-colors">
                                {{ $cert->title }}
                            </h3>
                            @if($cert->credential_url)
                                <x-verified-badge :size="14" class="mt-0.5" />
                            @endif
                        </div>
                        <div class="mt-1 font-mono text-[11px] text-[var(--muted)] truncate">
                            {{ $cert->issuer }} &middot; {{ $cert->issue_date->format('Y') }}
                        </div>
                    </a>
                @endforeach
            </div>
        </x-block>
    @endif

    {{-- CONTACT BLOCK --}}
    <x-hatch-divider />
    <x-block id="contact">
        <x-section-title title="Contact" meta="Let's work together" />
        <p class="text-[14px] text-[var(--muted)] mb-4">
            Open for Laravel web developer internships, junior roles, or UMKM collaboration. Reach out directly or leave a short message below.
        </p>

        <div class="flex flex-wrap gap-2 mb-6">
            @if($profile?->email)
                <a
                    href="mailto:{{ $profile->email }}"
                    class="magnetic-btn inline-flex min-h-[40px] items-center gap-2 rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-3.5 py-2 font-mono text-[12px] text-[var(--fg)] hover:border-[var(--accent)] transition-colors"
                >
                    Email
                </a>
            @endif
            @if($profile?->whatsapp_url)
                <a
                    href="{{ $profile->whatsapp_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="magnetic-btn inline-flex min-h-[40px] items-center gap-2 rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-3.5 py-2 font-mono text-[12px] text-[var(--fg)] hover:border-[var(--accent)] transition-colors"
                >
                    WhatsApp &#8599;
                </a>
            @endif
            <a
                href="{{ route('resume') }}"
                class="magnetic-btn inline-flex min-h-[40px] items-center gap-2 rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-3.5 py-2 font-mono text-[12px] text-[var(--fg)] hover:border-[var(--accent)] transition-colors"
            >
                Resume / CV
            </a>
        </div>

        @if(session('contact_success'))
            <div class="mb-4 rounded-[8px] border border-[var(--accent)] bg-[color-mix(in_srgb,var(--accent)_10%,transparent)] px-4 py-3 font-mono text-[13px] text-[var(--fg)]">
                {{ session('contact_success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}" class="space-y-3">
            @csrf
            {{-- Honeypot --}}
            <div class="hidden" aria-hidden="true">
                <label for="contact-website">Website</label>
                <input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="contact-name" class="block font-mono text-[12px] text-[var(--muted)] mb-1">Name</label>
                    <input
                        id="contact-name"
                        name="name"
                        type="text"
                        required
                        value="{{ old('name') }}"
                        class="w-full rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-[14px] text-[var(--fg)] placeholder:text-[var(--muted)] focus:border-[var(--accent)] focus:outline-none"
                        placeholder="Your name"
                    >
                    @error('name')
                        <p class="mt-1 font-mono text-[11px] text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="contact-email" class="block font-mono text-[12px] text-[var(--muted)] mb-1">Email</label>
                    <input
                        id="contact-email"
                        name="email"
                        type="email"
                        required
                        value="{{ old('email') }}"
                        class="w-full rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-[14px] text-[var(--fg)] placeholder:text-[var(--muted)] focus:border-[var(--accent)] focus:outline-none"
                        placeholder="you@company.com"
                    >
                    @error('email')
                        <p class="mt-1 font-mono text-[11px] text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="contact-message" class="block font-mono text-[12px] text-[var(--muted)] mb-1">Message</label>
                <textarea
                    id="contact-message"
                    name="message"
                    rows="3"
                    required
                    class="w-full rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-[14px] text-[var(--fg)] placeholder:text-[var(--muted)] focus:border-[var(--accent)] focus:outline-none"
                    placeholder="Tell me about the role or project..."
                >{{ old('message') }}</textarea>
                @error('message')
                    <p class="mt-1 font-mono text-[11px] text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="magnetic-btn inline-flex min-h-[42px] items-center justify-center rounded-[6px] bg-[var(--fg)] px-4 py-2 font-mono text-[12px] font-medium text-[var(--bg)] hover:opacity-90 transition-opacity cursor-pointer"
            >
                Send message &rarr;
            </button>
        </form>
    </x-block>
@endsection
