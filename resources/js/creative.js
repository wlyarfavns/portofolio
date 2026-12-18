export function initCreativeLayer() {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    // 1. Scroll-reveal blocks (once per element, 40ms stagger)
    const reveals = document.querySelectorAll('.reveal-block');
    if (reveals.length) {
        if (reducedMotion || !('IntersectionObserver' in window)) {
            reveals.forEach((el) => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver(
                (entries) => {
                    let delay = 0;
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.style.setProperty('--reveal-delay', `${delay}ms`);
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                            delay = Math.min(delay + 40, 200);
                        }
                    });
                },
                { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
            );
            reveals.forEach((el) => observer.observe(el));
        }
    }

    // 2. C1 Living Hatch Divider cursor proximity (fine pointer only)
    if (finePointer && !reducedMotion) {
        document.querySelectorAll('.hatch-divider').forEach((divider) => {
            let rafId = null;
            divider.addEventListener('mousemove', (e) => {
                if (rafId) return;
                rafId = requestAnimationFrame(() => {
                    const rect = divider.getBoundingClientRect();
                    divider.style.setProperty('--hx', `${e.clientX - rect.left}px`);
                    divider.style.setProperty('--hy', `${e.clientY - rect.top}px`);
                    rafId = null;
                });
            });
        });
    }

    // 3. C10 Subtle magnetic buttons (max 6px, fine pointer only)
    if (finePointer && !reducedMotion) {
        document.querySelectorAll('.magnetic-btn').forEach((btn) => {
            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                const dx = ((e.clientX - rect.left) / rect.width - 0.5) * 8;
                const dy = ((e.clientY - rect.top) / rect.height - 0.5) * 8;
                btn.style.transform = `translate(${Math.max(-6, Math.min(6, dx))}px, ${Math.max(-6, Math.min(6, dy))}px)`;
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transform = 'translate(0, 0)';
            });
        });
    }

    // 4. C7 Experience scroll-linked timeline
    const timeline = document.getElementById('experience-timeline');
    const progressLine = document.getElementById('experience-progress');
    if (timeline && progressLine) {
        const updateTimeline = () => {
            const rect = timeline.getBoundingClientRect();
            const vh = window.innerHeight;
            const total = rect.height;
            if (total <= 0) return;
            const visible = Math.min(total, Math.max(0, vh * 0.65 - rect.top));
            const pct = Math.max(0, Math.min(100, (visible / total) * 100));
            progressLine.style.height = `${pct}%`;
        };
        updateTimeline();
        window.addEventListener('scroll', updateTimeline, { passive: true });
    }

    // 5. C12 Blog reading progress & active TOC
    const article = document.getElementById('blog-article');
    const readingBar = document.getElementById('reading-progress-bar');
    if (article && readingBar) {
        const updateReading = () => {
            const rect = article.getBoundingClientRect();
            const total = Math.max(1, article.offsetHeight - window.innerHeight * 0.5);
            const passed = Math.max(0, -rect.top + 80);
            const pct = Math.min(100, Math.max(0, (passed / total) * 100));
            readingBar.style.width = `${pct}%`;
        };
        updateReading();
        window.addEventListener('scroll', updateReading, { passive: true });
    }
}
