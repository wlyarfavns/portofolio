function spawnMiniConfetti() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const colors = ['#1D9BF0', '#FAFAFA', '#4ADE80', '#A1A1AA'];
    const container = document.createElement('div');
    container.setAttribute('aria-hidden', 'true');
    container.style.cssText = 'position:fixed;inset:0;pointer-events:none;z-index:9999;overflow:hidden;';
    document.body.appendChild(container);

    for (let i = 0; i < 36; i++) {
        const dot = document.createElement('span');
        const size = 4 + Math.random() * 5;
        dot.style.cssText = `
            position:absolute;
            left:${20 + Math.random() * 60}%;
            top:20%;
            width:${size}px;
            height:${size}px;
            border-radius:2px;
            background:${colors[i % colors.length]};
            opacity:1;
            transform:translate(0,0);
            transition:transform 900ms cubic-bezier(0.2,0.8,0.2,1), opacity 900ms ease-out;
        `;
        container.appendChild(dot);

        requestAnimationFrame(() => {
            const dx = (Math.random() - 0.5) * 320;
            const dy = 140 + Math.random() * 260;
            dot.style.transform = `translate(${dx}px, ${dy}px) rotate(${Math.random() * 360}deg)`;
            dot.style.opacity = '0';
        });
    }

    setTimeout(() => container.remove(), 1000);
}

export function commandPalette() {
    return {
        isOpen: false,
        query: '',
        items: [],
        filtered: [],
        selectedIndex: 0,
        fuse: null,
        loaded: false,

        init() {
            const konami = ['ArrowUp', 'ArrowUp', 'ArrowDown', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ArrowLeft', 'ArrowRight', 'b', 'a'];
            let pos = 0;

            window.addEventListener('keydown', (e) => {
                if (e.key === konami[pos] || e.key.toLowerCase() === konami[pos]) {
                    pos++;
                    if (pos === konami.length) {
                        pos = 0;
                        document.documentElement.classList.add('retro');
                        const bar = document.getElementById('retro-exit-bar');
                        if (bar) {
                            bar.classList.remove('hidden');
                            bar.classList.add('flex');
                        }
                    }
                } else {
                    pos = 0;
                }
            });
        },

        async openPalette() {
            this.isOpen = true;
            this.query = '';
            this.selectedIndex = 0;

            if (!this.loaded) {
                try {
                    const [{ default: Fuse }, res] = await Promise.all([
                        import('fuse.js'),
                        fetch('/api/palette'),
                    ]);
                    this.items = await res.json();
                    this.fuse = new Fuse(this.items, {
                        keys: ['label', 'group', 'hint'],
                        threshold: 0.35,
                    });
                    this.loaded = true;
                } catch (_) {
                    this.items = [];
                }
            }

            this.filtered = this.items;
            this.$nextTick(() => this.$refs.searchInput?.focus());
        },

        closePalette() {
            this.isOpen = false;
        },

        filterItems() {
            const q = this.query.trim();
            if (!q) {
                this.filtered = this.items;
                this.selectedIndex = 0;
                return;
            }

            if (q.toLowerCase() === 'sudo hire me') {
                this.filtered = [
                    {
                        id: 'easter-hire',
                        group: 'Sudo',
                        label: 'sudo hire me — Jump to Contact & Celebrate',
                        hint: 'Easter Egg',
                        type: 'hire',
                        value: '#contact',
                    },
                ];
                this.selectedIndex = 0;
                return;
            }

            if (this.fuse) {
                this.filtered = this.fuse.search(q).map((r) => r.item);
            } else {
                const lower = q.toLowerCase();
                this.filtered = this.items.filter((i) => i.label.toLowerCase().includes(lower));
            }
            this.selectedIndex = 0;
        },

        move(delta) {
            if (!this.filtered.length) return;
            this.selectedIndex = (this.selectedIndex + delta + this.filtered.length) % this.filtered.length;
        },

        executeSelected() {
            if (this.filtered[this.selectedIndex]) {
                this.execute(this.filtered[this.selectedIndex]);
            }
        },

        execute(item) {
            this.closePalette();
            if (item.type === 'url') {
                window.location.href = item.value;
            } else if (item.type === 'action' && item.value === 'toggle-theme') {
                window.__toggleTheme?.();
            } else if (item.type === 'copy' && item.value) {
                navigator.clipboard?.writeText(item.value);
            } else if (item.type === 'hire') {
                spawnMiniConfetti();
                const contact = document.getElementById('contact');
                if (contact) {
                    contact.scrollIntoView({ behavior: 'smooth' });
                    setTimeout(() => document.getElementById('contact-name')?.focus(), 400);
                } else {
                    window.location.href = '/#contact';
                }
            }
        },
    };
}
