

import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Angka menghitung naik saat elemen muncul (dipakai di dashboard).
 */
Alpine.data('countUp', (target = 0) => ({
    value: 0,

    init() {
        const end = Number(target) || 0;
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (prefersReducedMotion || end === 0) {
            this.value = end;

            return;
        }

        const duration = 1100;
        const startedAt = performance.now();

        const tick = (now) => {
            const progress = Math.min((now - startedAt) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);

            this.value = Math.round(end * eased);

            if (progress < 1) {
                window.requestAnimationFrame(tick);
            }
        };

        window.requestAnimationFrame(tick);
    },
}));

Alpine.start();
