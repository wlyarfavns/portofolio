export function initTheme() {
    window.__toggleTheme = function (event) {
        const root = document.documentElement;
        const isLight = root.classList.contains('light');
        const nextTheme = isLight ? 'dark' : 'light';
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const applyTheme = () => {
            root.classList.remove('light', 'dark');
            root.classList.add(nextTheme);
            try {
                localStorage.setItem('theme', nextTheme);
            } catch (_) {}
        };

        if (!document.startViewTransition || reducedMotion) {
            applyTheme();
            return;
        }

        const x = event?.clientX ?? window.innerWidth / 2;
        const y = event?.clientY ?? 28;
        const endRadius = Math.hypot(
            Math.max(x, window.innerWidth - x),
            Math.max(y, window.innerHeight - y)
        );

        const transition = document.startViewTransition(applyTheme);
        transition.ready.then(() => {
            document.documentElement.animate(
                {
                    clipPath: [
                        `circle(0px at ${x}px ${y}px)`,
                        `circle(${endRadius}px at ${x}px ${y}px)`,
                    ],
                },
                {
                    duration: 500,
                    easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                    pseudoElement: '::view-transition-new(root)',
                }
            );
        }).catch(() => {});
    };

    window.__exitRetroMode = function () {
        document.documentElement.classList.remove('retro');
        const bar = document.getElementById('retro-exit-bar');
        if (bar) {
            bar.classList.add('hidden');
            bar.classList.remove('flex');
        }
    };
}
