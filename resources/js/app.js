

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

/**
 * Live search / autocomplete pada halaman Katalog Aset.
 */
Alpine.data('catalogSearch', (config = {}) => ({
    query: config.initialQuery ?? '',
    endpoint: config.endpoint ?? '',
    suggestions: [],
    open: false,
    loading: false,
    searched: false,
    resultsTerm: '',
    activeIndex: -1,
    requestId: 0,
    debounceTimer: null,
    abortController: null,
    suggestionCache: new Map(),

    onInput(value) {
        this.query = value ?? '';
        const term = this.query.trim();
        const cacheKey = term.toLowerCase();

        window.clearTimeout(this.debounceTimer);
        this.activeIndex = -1;
        this.requestId += 1;

        if (this.abortController) {
            this.abortController.abort();
            this.abortController = null;
        }

        if (term === '') {
            this.suggestions = [];
            this.searched = false;
            this.loading = false;
            this.open = false;

            return;
        }

        const cached = this.suggestionCache.get(cacheKey);
        if (cached) {
            this.suggestions = cached;
            this.resultsTerm = term;
            this.searched = true;
            this.loading = false;
            this.open = true;

            return;
        }

        this.suggestions = [];
        this.loading = true;
        this.searched = false;
        this.open = true;

        const token = this.requestId;
        this.debounceTimer = window.setTimeout(() => this.fetchSuggestions(term, token), 90);
    },

    async fetchSuggestions(term, token) {
        const cacheKey = term.toLowerCase();

        if (this.abortController) {
            this.abortController.abort();
        }

        const controller = new AbortController();
        this.abortController = controller;

        try {
            const response = await window.fetch(`${this.endpoint}?search=${encodeURIComponent(term)}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error('Gagal memuat rekomendasi.');
            }

            const data = await response.json();

            if (token !== this.requestId) {
                return;
            }

            const suggestions = Array.isArray(data.suggestions) ? data.suggestions : [];
            this.suggestionCache.set(cacheKey, suggestions);

            if (this.suggestionCache.size > 50) {
                const oldestKey = this.suggestionCache.keys().next().value;
                this.suggestionCache.delete(oldestKey);
            }

            this.suggestions = suggestions;
            this.resultsTerm = term;
            this.searched = true;
            this.open = true;
        } catch (error) {
            if (error?.name === 'AbortError' || token !== this.requestId) {
                return;
            }

            this.suggestions = [];
            this.resultsTerm = term;
            this.searched = true;
            this.open = true;
        } finally {
            if (token === this.requestId) {
                this.loading = false;
            }
        }
    },

    onFocus() {
        if (this.query.trim() === '' || this.open) {
            return;
        }

        if (this.suggestions.length > 0 || this.searched) {
            this.open = true;

            return;
        }

        this.onInput(this.query);
    },

    onKeydown(event) {
        if (event.key === 'ArrowDown') {
            if (!this.open && this.suggestions.length > 0) {
                this.open = true;
            }

            if (this.suggestions.length > 0) {
                event.preventDefault();
                this.activeIndex = (this.activeIndex + 1) % this.suggestions.length;
                this.scrollActiveIntoView();
            }

            return;
        }

        if (event.key === 'ArrowUp') {
            if (this.suggestions.length > 0) {
                event.preventDefault();
                this.activeIndex = this.activeIndex <= 0 ? this.suggestions.length - 1 : this.activeIndex - 1;
                this.scrollActiveIntoView();
            }

            return;
        }

        if (event.key === 'Enter' && this.open && this.activeIndex >= 0 && this.suggestions[this.activeIndex]) {
            event.preventDefault();
            this.selectSuggestion(this.suggestions[this.activeIndex]);

            return;
        }

        if (event.key === 'Escape' || event.key === 'Tab') {
            this.close();
        }
    },

    scrollActiveIntoView() {
        this.$nextTick(() => {
            const activeItem = this.$root.querySelector(`[data-suggestion-index="${this.activeIndex}"]`);

            activeItem?.scrollIntoView({ block: 'nearest' });
        });
    },

    selectSuggestion(suggestion) {
        this.open = false;
        this.activeIndex = -1;
        this.query = suggestion.name;
        window.location.assign(suggestion.url);
    },

    close() {
        this.open = false;
        this.activeIndex = -1;
    },

    highlight(text, term) {
        const value = String(text ?? '');
        const needle = String(term ?? '').trim();

        if (needle === '') {
            return this.escapeHtml(value);
        }

        const lowerValue = value.toLowerCase();
        const lowerNeedle = needle.toLowerCase();
        let result = '';
        let cursor = 0;
        let matchIndex = lowerValue.indexOf(lowerNeedle, cursor);

        while (matchIndex !== -1) {
            result += this.escapeHtml(value.slice(cursor, matchIndex));
            result += `<mark class="catalog-search-mark">${this.escapeHtml(value.slice(matchIndex, matchIndex + needle.length))}</mark>`;
            cursor = matchIndex + needle.length;
            matchIndex = lowerValue.indexOf(lowerNeedle, cursor);
        }

        result += this.escapeHtml(value.slice(cursor));

        return result;
    },

    escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (character) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[character]));
    },
}));

Alpine.start();
