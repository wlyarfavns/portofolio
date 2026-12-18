<div
    x-data="commandPalette()"
    x-init="init()"
    @keydown.window.prevent.ctrl.k="openPalette()"
    @keydown.window.prevent.meta.k="openPalette()"
    @open-command-palette.window="openPalette()"
    x-show="isOpen"
    x-cloak
    class="fixed inset-0 z-50 flex items-start justify-center pt-[12vh] px-4 bg-black/70 backdrop-blur-[2px]"
    role="dialog"
    aria-modal="true"
    aria-label="Command palette"
    @click.self="closePalette()"
    @keydown.escape.window="if (isOpen) closePalette()"
>
    <div class="w-full max-w-[540px] rounded-[10px] border border-[var(--border)] bg-[var(--surface)] shadow-2xl overflow-hidden">
        <div class="flex items-center gap-2 border-b border-[var(--border)] px-3.5 py-2.5">
            <span class="font-mono text-[13px] text-[var(--accent)]">&gt;</span>
            <input
                x-ref="searchInput"
                x-model="query"
                @input="filterItems()"
                @keydown.down.prevent="move(1)"
                @keydown.up.prevent="move(-1)"
                @keydown.enter.prevent="executeSelected()"
                type="text"
                placeholder="Type a command or search pages, projects, certificates..."
                class="w-full bg-transparent text-[14px] text-[var(--fg)] placeholder:text-[var(--muted)] focus:outline-none"
                autocomplete="off"
                spellcheck="false"
            >
            <kbd class="hidden sm:inline-block rounded border border-[var(--border)] px-1.5 py-0.5 font-mono text-[10px] text-[var(--muted)]">ESC</kbd>
        </div>

        <div class="max-h-[55vh] overflow-y-auto p-1.5" role="listbox">
            <template x-if="filtered.length === 0">
                <div class="px-3 py-6 text-center font-mono text-[12px] text-[var(--muted)]">
                    No matching commands. Try <span class="text-[var(--fg)]">portfolio</span>, <span class="text-[var(--fg)]">certificates</span>, or <span class="text-[var(--fg)]">sudo hire me</span>.
                </div>
            </template>

            <template x-for="(item, idx) in filtered" :key="item.id">
                <button
                    type="button"
                    @click="execute(item)"
                    @mouseenter="selectedIndex = idx"
                    :class="selectedIndex === idx ? 'bg-[color-mix(in_srgb,var(--accent)_14%,transparent)] text-[var(--fg)]' : 'text-[var(--muted)] hover:text-[var(--fg)]'"
                    class="w-full flex items-center justify-between gap-3 rounded-[6px] px-3 py-2 text-left text-[13px] transition-colors cursor-pointer"
                    role="option"
                    :aria-selected="selectedIndex === idx"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="font-mono text-[11px] uppercase tracking-wider text-[var(--accent)] shrink-0" x-text="item.group"></span>
                        <span class="truncate font-medium text-[var(--fg)]" x-text="item.label"></span>
                    </div>
                    <span class="font-mono text-[11px] text-[var(--muted)] shrink-0" x-text="item.hint || ''"></span>
                </button>
            </template>
        </div>

        <div class="flex items-center justify-between border-t border-[var(--border)] px-3.5 py-2 font-mono text-[11px] text-[var(--muted)]">
            <span>&uarr;&darr; navigate &middot; &crarr; select</span>
            <span>Ctrl+K</span>
        </div>
    </div>
</div>
