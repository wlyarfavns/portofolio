@extends('layouts.app')

@section('title', 'Certificates — ' . ($siteProfile->name ?? 'Willy Arif Avines'))
@section('meta_description', 'Verified certificates and credentials of Willy Arif Avines across Laravel, web development, cloud, and organizational programs.')

@section('content')
    <div
        x-data="certificatesWall(@js($certificates), @js($stats), @js($initialSlug))"
        x-init="init()"
        @keydown.window="handleKeydown($event)"
    >
        {{-- Header Block --}}
        <x-block :reveal="false">
            <h1 class="text-[28px] sm:text-[32px] font-bold tracking-[-0.03em] text-[var(--fg)]">
                Certificates
            </h1>
            <p class="mt-1.5 font-mono text-[13px] text-[var(--muted)]">
                Wall of Credentials &mdash; third-party verified courses, internships, and program certificates.
            </p>

            {{-- Stats Bar --}}
            <div class="mt-5 grid grid-cols-3 gap-2 sm:gap-3">
                <div class="rounded-[8px] border border-[var(--border)] bg-[var(--surface)] p-3">
                    <div class="font-mono text-[20px] sm:text-[24px] font-semibold text-[var(--fg)] tabular-nums" x-text="displayStats.total">{{ $stats['total'] }}</div>
                    <div class="font-mono text-[11px] text-[var(--muted)]">Certificates</div>
                </div>
                <div class="rounded-[8px] border border-[var(--border)] bg-[var(--surface)] p-3">
                    <div class="font-mono text-[20px] sm:text-[24px] font-semibold text-[var(--fg)] tabular-nums" x-text="displayStats.issuers">{{ $stats['issuers'] }}</div>
                    <div class="font-mono text-[11px] text-[var(--muted)]">Issuers</div>
                </div>
                <div class="rounded-[8px] border border-[var(--border)] bg-[var(--surface)] p-3">
                    <div class="font-mono text-[20px] sm:text-[24px] font-semibold text-[var(--fg)] tabular-nums" x-text="displayStats.latest_year">{{ $stats['latest_year'] }}</div>
                    <div class="font-mono text-[11px] text-[var(--muted)]">Latest year</div>
                </div>
            </div>
        </x-block>

        <x-hatch-divider />

        {{-- Controls Bar --}}
        <x-block :reveal="false">
            <div class="space-y-3">
                <div class="flex flex-col sm:flex-row gap-2">
                    <input
                        type="search"
                        x-model="search"
                        placeholder="Search certificates, issuers, skills..."
                        aria-label="Search certificates"
                        class="w-full rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-3 py-2 font-mono text-[13px] text-[var(--fg)] placeholder:text-[var(--muted)] focus:border-[var(--accent)] focus:outline-none"
                    >
                    <div class="flex items-center gap-2 shrink-0">
                        <select
                            x-model="sort"
                            aria-label="Sort certificates"
                            class="rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-2.5 py-2 font-mono text-[12px] text-[var(--fg)] focus:border-[var(--accent)] focus:outline-none"
                        >
                            <option value="newest">Newest</option>
                            <option value="oldest">Oldest</option>
                            <option value="az">A &rarr; Z</option>
                        </select>

                        <div class="inline-flex rounded-[6px] border border-[var(--border)] bg-[var(--surface)] p-0.5" role="group" aria-label="View mode">
                            <button
                                type="button"
                                @click="viewMode = 'grid'"
                                :class="viewMode === 'grid' ? 'bg-[var(--bg)] text-[var(--fg)]' : 'text-[var(--muted)]'"
                                class="rounded-[4px] px-2.5 py-1 font-mono text-[12px] cursor-pointer transition-colors"
                            >
                                Grid
                            </button>
                            <button
                                type="button"
                                @click="viewMode = 'timeline'"
                                :class="viewMode === 'timeline' ? 'bg-[var(--bg)] text-[var(--fg)]' : 'text-[var(--muted)]'"
                                class="rounded-[4px] px-2.5 py-1 font-mono text-[12px] cursor-pointer transition-colors"
                            >
                                Timeline
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Category & Issuer & Year Filters --}}
                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach(['all' => 'All', 'web' => 'Web', 'mobile' => 'Mobile', 'cloud' => 'Cloud', 'ai' => 'AI', 'language' => 'Language', 'organization' => 'Organization', 'other' => 'Other'] as $val => $label)
                        <button
                            type="button"
                            @click="category = '{{ $val }}'"
                            :class="category === '{{ $val }}' ? 'border-[var(--accent)] bg-[color-mix(in_srgb,var(--accent)_14%,transparent)] text-[var(--fg)]' : 'border-[var(--border)] bg-[var(--surface)] text-[var(--muted)] hover:text-[var(--fg)]'"
                            class="rounded-[6px] border px-2.5 py-1 font-mono text-[11px] transition-colors cursor-pointer"
                        >
                            {{ $label }}
                        </button>
                    @endforeach

                    <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 w-full sm:w-auto sm:ml-auto pt-1 sm:pt-0">
                        <select
                            x-model="issuer"
                            aria-label="Filter by issuer"
                            class="w-full sm:w-auto max-w-full min-h-[38px] sm:min-h-0 truncate rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-2 py-1.5 sm:py-1 font-mono text-[11px] text-[var(--muted)] focus:border-[var(--accent)] focus:outline-none"
                        >
                            <option value="all">All issuers</option>
                            <template x-for="iss in uniqueIssuers" :key="iss">
                                <option :value="iss" x-text="iss"></option>
                            </template>
                        </select>

                        <select
                            x-model="year"
                            aria-label="Filter by year"
                            class="w-full sm:w-auto min-h-[38px] sm:min-h-0 rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-2 py-1.5 sm:py-1 font-mono text-[11px] text-[var(--muted)] focus:border-[var(--accent)] focus:outline-none"
                        >
                            <option value="all">All years</option>
                            <template x-for="yr in uniqueYears" :key="yr">
                                <option :value="String(yr)" x-text="yr"></option>
                            </template>
                        </select>
                    </div>
                </div>
            </div>
        </x-block>

        <x-hatch-divider />

        {{-- Certificate List / Grid / Timeline --}}
        <x-block :reveal="false">
            {{-- Empty State --}}
            <div x-show="filtered.length === 0" x-cloak class="py-12 text-center">
                <p class="font-mono text-[14px] text-[var(--muted)]">No certificates match your current filters.</p>
                <button
                    type="button"
                    @click="resetFilters()"
                    class="mt-4 inline-flex items-center rounded-[6px] border border-[var(--border)] bg-[var(--surface)] px-3.5 py-2 font-mono text-[12px] text-[var(--fg)] hover:border-[var(--accent)] cursor-pointer"
                >
                    Reset filters
                </button>
            </div>

            {{-- Grid View --}}
            <div x-show="viewMode === 'grid' && filtered.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <template x-for="(cert, idx) in filtered" :key="cert.slug">
                    <article
                        tabindex="0"
                        role="button"
                        :data-cert-slug="cert.slug"
                        @click="openViewer(cert, $event.currentTarget)"
                        @keydown.enter.prevent="openViewer(cert, $event.currentTarget)"
                        @keydown.space.prevent="openViewer(cert, $event.currentTarget)"
                        @mousemove="tiltCard($event)"
                        @mouseleave="resetTilt($event)"
                        class="group relative rounded-[10px] border border-[var(--border)] bg-[var(--surface)] p-3.5 text-left transition-colors hover:border-[var(--muted)] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--accent)]"
                        style="transform-style: preserve-3d; transition: transform 160ms ease-out, border-color 150ms ease-out;"
                    >
                        <div class="relative aspect-[4/3] w-full overflow-hidden rounded-[6px] border border-[var(--border)] bg-[var(--bg)]">
                            <img
                                :src="cert.image_url"
                                :alt="cert.title"
                                loading="lazy"
                                x-on:error="$event.target.style.display='none'; $event.target.nextElementSibling.classList.remove('hidden');"
                                class="h-full w-full object-contain"
                            >
                            <div class="hidden flex h-full w-full items-center justify-center font-mono text-[22px] font-semibold text-[var(--muted)]" x-text="cert.issuer_initials"></div>

                            <template x-if="cert.credential_url">
                                <span class="absolute top-2 right-2 rounded-full bg-[var(--bg)]/90 p-1 border border-[var(--border)]" title="Verified credential link available">
                                    <x-verified-badge :size="14" />
                                </span>
                            </template>
                        </div>

                        <div class="mt-3">
                            <div class="flex items-start justify-between gap-2">
                                <h2 class="text-[14px] font-semibold text-[var(--fg)] leading-snug group-hover:text-[var(--accent)] transition-colors" x-text="cert.title"></h2>
                                <template x-if="cert.is_expired">
                                    <span class="shrink-0 rounded border border-[var(--border)] bg-[var(--bg)] px-1.5 py-0.5 font-mono text-[10px] text-[var(--muted)]">Expired</span>
                                </template>
                            </div>

                            <div class="mt-1 flex items-center justify-between gap-2 font-mono text-[11px] text-[var(--muted)]">
                                <span class="truncate" x-text="cert.issuer"></span>
                                <span class="shrink-0" x-text="cert.issue_label"></span>
                            </div>

                            <div class="mt-2.5 flex flex-wrap gap-1" x-show="cert.skills && cert.skills.length > 0">
                                <template x-for="sk in (cert.skills || []).slice(0, 3)" :key="sk">
                                    <span class="rounded-[6px] border border-[var(--border)] bg-[var(--bg)] px-2 py-0.5 font-mono text-[10px] text-[var(--muted)]" x-text="sk"></span>
                                </template>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            {{-- Timeline View --}}
            <div x-show="viewMode === 'timeline' && filtered.length > 0" x-cloak class="space-y-8">
                <template x-for="group in groupedByYear" :key="group.year">
                    <div class="relative pl-6 border-l border-[var(--border)]">
                        <span class="absolute -left-[5px] top-1 h-2.5 w-2.5 rounded-full bg-[var(--accent)]" aria-hidden="true"></span>
                        <h2 class="font-mono text-[14px] font-semibold text-[var(--fg)] mb-3" x-text="group.year"></h2>

                        <div class="space-y-2.5">
                            <template x-for="cert in group.items" :key="cert.slug">
                                <button
                                    type="button"
                                    :data-cert-slug="cert.slug"
                                    @click="openViewer(cert, $event.currentTarget)"
                                    class="w-full flex items-center justify-between gap-3 rounded-[8px] border border-[var(--border)] bg-[var(--surface)] p-3 text-left hover:border-[var(--muted)] transition-colors cursor-pointer"
                                >
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <span class="truncate text-[14px] font-medium text-[var(--fg)]" x-text="cert.title"></span>
                                            <template x-if="cert.credential_url">
                                                <x-verified-badge :size="13" />
                                            </template>
                                        </div>
                                        <div class="font-mono text-[11px] text-[var(--muted)]" x-text="cert.issuer + ' · ' + cert.issue_label"></div>
                                    </div>
                                    <span class="font-mono text-[11px] text-[var(--accent)] shrink-0">View &rarr;</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </x-block>

        {{-- Lightbox Detail Viewer --}}
        <div
            x-show="activeCert !== null"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-label="Certificate detail viewer"
            @click.self="closeViewer()"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-3 sm:p-6 backdrop-blur-sm"
        >
            <template x-if="activeCert">
                <div class="relative flex flex-col max-h-[92vh] w-full max-w-4xl overflow-hidden rounded-[12px] border border-[var(--border)] bg-[var(--surface)] shadow-2xl">
                    {{-- Top Bar --}}
                    <div class="flex items-center justify-between gap-3 border-b border-[var(--border)] px-4 py-3">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="font-mono text-[11px] uppercase text-[var(--accent)]" x-text="activeCert.category"></span>
                            <span class="text-[var(--border)]">/</span>
                            <span class="truncate font-mono text-[12px] text-[var(--muted)]" x-text="activeCert.issuer"></span>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <button
                                type="button"
                                @click="stepViewer(-1)"
                                aria-label="Previous certificate"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-[var(--border)] text-[var(--fg)] hover:border-[var(--accent)] cursor-pointer"
                            >&larr;</button>
                            <button
                                type="button"
                                @click="stepViewer(1)"
                                aria-label="Next certificate"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-[var(--border)] text-[var(--fg)] hover:border-[var(--accent)] cursor-pointer"
                            >&rarr;</button>
                            <button
                                type="button"
                                x-ref="closeViewerBtn"
                                @click="closeViewer()"
                                aria-label="Close certificate viewer"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-[var(--border)] text-[var(--fg)] hover:border-[var(--accent)] cursor-pointer"
                            >&times;</button>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="grid grid-cols-1 md:grid-cols-5 overflow-y-auto">
                        {{-- Image / Zoom area --}}
                        <div class="md:col-span-3 flex flex-col items-center justify-center bg-[var(--bg)] p-4 border-b md:border-b-0 md:border-r border-[var(--border)]">
                            <div class="w-full overflow-auto max-h-[55vh] flex items-center justify-center">
                                <img
                                    :src="activeCert.image_url"
                                    :alt="activeCert.title"
                                    @click="zoomed = !zoomed"
                                    :class="zoomed ? 'scale-150 cursor-zoom-out' : 'cursor-zoom-in'"
                                    class="max-h-[50vh] w-auto object-contain transition-transform duration-200"
                                >
                            </div>
                            <span class="mt-2 font-mono text-[11px] text-[var(--muted)]" x-text="zoomed ? 'Click image to reset zoom' : 'Click image to zoom'"></span>
                        </div>

                        {{-- Info Panel --}}
                        <div class="md:col-span-2 p-4 sm:p-5 space-y-4">
                            <div>
                                <div class="flex items-start gap-2">
                                    <h2 class="text-[17px] font-semibold text-[var(--fg)] leading-snug" x-text="activeCert.title"></h2>
                                    <template x-if="activeCert.credential_url">
                                        <x-verified-badge :size="16" class="mt-1" />
                                    </template>
                                </div>
                                <p class="mt-1 font-mono text-[12px] text-[var(--muted)]" x-text="activeCert.issuer"></p>
                            </div>

                            <dl class="space-y-2 border-y border-[var(--border)] py-3 font-mono text-[12px]">
                                <div class="flex justify-between gap-2">
                                    <dt class="text-[var(--muted)]">Issued</dt>
                                    <dd class="text-[var(--fg)]" x-text="activeCert.issue_label"></dd>
                                </div>
                                <template x-if="activeCert.expiry_date">
                                    <div class="flex justify-between gap-2">
                                        <dt class="text-[var(--muted)]">Expires</dt>
                                        <dd class="text-[var(--fg)]" x-text="activeCert.expiry_date + (activeCert.is_expired ? ' (Expired)' : '')"></dd>
                                    </div>
                                </template>
                                <template x-if="activeCert.credential_id">
                                    <div class="flex items-center justify-between gap-2">
                                        <dt class="text-[var(--muted)]">ID</dt>
                                        <dd class="flex items-center gap-1.5 text-[var(--fg)] min-w-0">
                                            <span class="truncate" x-text="activeCert.credential_id"></span>
                                            <button
                                                type="button"
                                                @click="copyText(activeCert.credential_id, 'id')"
                                                class="rounded border border-[var(--border)] px-1.5 py-0.5 text-[10px] hover:border-[var(--accent)] cursor-pointer"
                                                x-text="copiedKey === 'id' ? 'Copied' : 'Copy'"
                                            ></button>
                                        </dd>
                                    </div>
                                </template>
                            </dl>

                            <template x-if="activeCert.description">
                                <p class="text-[13px] text-[var(--muted)] leading-relaxed" x-text="activeCert.description"></p>
                            </template>

                            <div class="flex flex-wrap gap-1.5" x-show="activeCert.skills && activeCert.skills.length > 0">
                                <template x-for="sk in (activeCert.skills || [])" :key="sk">
                                    <span class="rounded-[6px] border border-[var(--border)] bg-[var(--bg)] px-2 py-0.5 font-mono text-[11px] text-[var(--muted)]" x-text="sk"></span>
                                </template>
                            </div>

                            <div class="flex flex-wrap gap-2 pt-2">
                                <template x-if="activeCert.credential_url">
                                    <a
                                        :href="activeCert.credential_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 rounded-[6px] bg-[var(--accent)] px-3 py-1.5 font-mono text-[12px] font-medium text-white hover:opacity-90"
                                    >
                                        Verify credential &#8599;
                                    </a>
                                </template>
                                <a
                                    :href="activeCert.pdf_url || activeCert.image_url"
                                    download
                                    class="inline-flex items-center gap-1.5 rounded-[6px] border border-[var(--border)] bg-[var(--bg)] px-3 py-1.5 font-mono text-[12px] text-[var(--fg)] hover:border-[var(--muted)]"
                                >
                                    Download
                                </a>
                                <button
                                    type="button"
                                    @click="copyText(activeCert.share_url, 'share')"
                                    class="inline-flex items-center gap-1.5 rounded-[6px] border border-[var(--border)] bg-[var(--bg)] px-3 py-1.5 font-mono text-[12px] text-[var(--fg)] hover:border-[var(--muted)] cursor-pointer"
                                    x-text="copiedKey === 'share' ? 'Link copied' : 'Share'"
                                ></button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function certificatesWall(items, stats, initialSlug) {
    return {
        all: items || [],
        search: '',
        category: 'all',
        issuer: 'all',
        year: 'all',
        sort: 'newest',
        viewMode: 'grid',
        activeCert: null,
        lastTrigger: null,
        zoomed: false,
        copiedKey: null,
        displayStats: { ...stats },

        init() {
            if (initialSlug) {
                const found = this.all.find((c) => c.slug === initialSlug);
                if (found) {
                    this.activeCert = found;
                }
            }
        },

        get uniqueIssuers() {
            return [...new Set(this.all.map((c) => c.issuer))].sort();
        },

        get uniqueYears() {
            return [...new Set(this.all.map((c) => c.issue_year))].sort((a, b) => b - a);
        },

        get filtered() {
            const q = this.search.trim().toLowerCase();
            let list = this.all.filter((c) => {
                if (this.category !== 'all' && c.category !== this.category) return false;
                if (this.issuer !== 'all' && c.issuer !== this.issuer) return false;
                if (this.year !== 'all' && String(c.issue_year) !== this.year) return false;
                if (q) {
                    const hay = [c.title, c.issuer, ...(c.skills || [])].join(' ').toLowerCase();
                    if (!hay.includes(q)) return false;
                }
                return true;
            });

            if (this.sort === 'newest') {
                list = list.slice().sort((a, b) => b.issue_date.localeCompare(a.issue_date));
            } else if (this.sort === 'oldest') {
                list = list.slice().sort((a, b) => a.issue_date.localeCompare(b.issue_date));
            } else if (this.sort === 'az') {
                list = list.slice().sort((a, b) => a.title.localeCompare(b.title));
            }
            return list;
        },

        get groupedByYear() {
            const map = new Map();
            for (const c of this.filtered) {
                if (!map.has(c.issue_year)) map.set(c.issue_year, []);
                map.get(c.issue_year).push(c);
            }
            return Array.from(map.entries()).map(([year, items]) => ({ year, items }));
        },

        resetFilters() {
            this.search = '';
            this.category = 'all';
            this.issuer = 'all';
            this.year = 'all';
            this.sort = 'newest';
        },

        openViewer(cert, triggerEl) {
            this.lastTrigger = triggerEl || document.activeElement;
            this.activeCert = cert;
            this.zoomed = false;
            const url = new URL(window.location.href);
            url.searchParams.set('id', cert.slug);
            history.replaceState(null, '', url);
            this.$nextTick(() => this.$refs.closeViewerBtn?.focus());
        },

        closeViewer() {
            this.activeCert = null;
            this.zoomed = false;
            const url = new URL(window.location.href);
            url.searchParams.delete('id');
            history.replaceState(null, '', url);
            this.$nextTick(() => this.lastTrigger?.focus?.());
        },

        stepViewer(delta) {
            if (!this.activeCert || !this.filtered.length) return;
            const idx = this.filtered.findIndex((c) => c.slug === this.activeCert.slug);
            const next = this.filtered[(idx + delta + this.filtered.length) % this.filtered.length];
            this.activeCert = next;
            this.zoomed = false;
            const url = new URL(window.location.href);
            url.searchParams.set('id', next.slug);
            history.replaceState(null, '', url);
        },

        handleKeydown(e) {
            if (!this.activeCert) return;
            if (e.key === 'Escape') {
                e.preventDefault();
                this.closeViewer();
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                this.stepViewer(1);
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                this.stepViewer(-1);
            }
        },

        copyText(text, key) {
            navigator.clipboard?.writeText(text);
            this.copiedKey = key;
            setTimeout(() => { this.copiedKey = null; }, 1600);
        },

        tiltCard(e) {
            if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const card = e.currentTarget;
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            const rx = (-y * 8).toFixed(2);
            const ry = (x * 8).toFixed(2);
            card.style.transform = `perspective(800px) rotateX(${rx}deg) rotateY(${ry}deg)`;
        },

        resetTilt(e) {
            e.currentTarget.style.transform = 'perspective(800px) rotateX(0deg) rotateY(0deg)';
        }
    };
}
</script>
@endpush
