<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'TELAS') }} — Sistem Informasi Peminjaman Aset Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <meta name="theme-color" content="#567C8D">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>
    <script>
        function setThemeIcon(theme) {
            const icon = document.getElementById('theme-icon');
            if (!icon) {
                return;
            }

            icon.innerHTML = theme === 'light'
                ? '<svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"/></svg>'
                : '<svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
        }

        function toggleTheme() {
            const isLight = document.documentElement.classList.contains('light');
            if (isLight) {
                document.documentElement.classList.remove('light');
                localStorage.setItem('telas_theme', 'dark');
                setThemeIcon('dark');
            } else {
                document.documentElement.classList.add('light');
                localStorage.setItem('telas_theme', 'light');
                setThemeIcon('light');
            }
        }
        
        function reveal() {
            var reveals = document.querySelectorAll(".reveal, .reveal-left, .reveal-right");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                var elementVisible = 100;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                }
            }
        }
        window.addEventListener("scroll", reveal);

        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('telas_theme') === 'light') {
                document.documentElement.classList.add('light');
            }
            setThemeIcon(document.documentElement.classList.contains('light') ? 'light' : 'dark');
            reveal();

            document.querySelectorAll('.hero-desc-type').forEach((el) => {
                const text = el.textContent.trim();
                el.setAttribute('aria-label', text);
                el.textContent = '';
                let letterIndex = 0;

                text.split(/(\s+)/).forEach((part) => {
                    if (part === '') {
                        return;
                    }
                    if (/^\s+$/.test(part)) {
                        el.appendChild(document.createTextNode(part));
                        return;
                    }
                    const word = document.createElement('span');
                    word.className = 'type-word';
                    part.split('').forEach((ch) => {
                        const letter = document.createElement('span');
                        letter.className = 'type-letter';
                        letter.style.setProperty('--i', letterIndex++);
                        letter.textContent = ch;
                        word.appendChild(letter);
                    });
                    el.appendChild(word);
                });

                el.classList.add('is-ready');
            });
        });
    </script>
    <style>
        body { 
            font-family: 'Manrope', sans-serif;
            font-size: 0.925rem;
            line-height: 1.65;
            letter-spacing: -0.005em;
        }
        html { scroll-behavior: smooth; }
        html.light body { background-color: #f8fafc !important; color: #0f172a !important; }
        html:not(.light) .text-slate-800 { color: #64748b; }
        html.light .hover\:text-white:hover { color: #0f172a !important; }
        html.light .hover\:bg-slate-800:hover { background-color: #f8fafc !important; }
        html.light .bg-blue-600.text-white { color: #ffffff !important; }
        html.light .hero-illustration {
            mix-blend-mode: normal !important;
            filter: drop-shadow(0 10px 25px rgba(0, 130, 166, 0.15)) !important;
            mask-image: none !important;
            -webkit-mask-image: none !important;
        }
        /* Selaraskan ilustrasi hero light dengan latar krem-hijau (tetap terlihat jelas) */
        html.light .hero-illustration.hero-light {
            mix-blend-mode: multiply !important;
            filter: hue-rotate(185deg) saturate(0.9) brightness(1.05) contrast(1.05) drop-shadow(0 10px 25px rgba(47, 65, 86, 0.15)) !important;
            box-shadow: none !important;
        }
        .hero-light { display: none; }
        html.light .hero-light { display: block; }
        .bg-clip-text {
            -webkit-background-clip: initial !important;
            background-clip: initial !important;
            -webkit-text-fill-color: #567C8D !important;
            color: #567C8D !important;
            background-image: none !important;
            background-color: transparent !important;
        }
        html.light .bg-clip-text {
            -webkit-background-clip: initial !important;
            background-clip: initial !important;
            -webkit-text-fill-color: #2F4156 !important;
            color: #2F4156 !important;
            background-image: none !important;
            background-color: transparent !important;
        }
        html.light .hero-dark { display: none; }

        /* Light mode: selaraskan badge & tombol sekunder dengan palet */
        html.light #home .bg-indigo-500\/10 {
            background-color: #C8D9E6 !important;
            border-color: #567C8D !important;
        }
        html.light #home .bg-indigo-500\/10 .text-indigo-300 { color: #2F4156 !important; }
        html.light #home .bg-indigo-500\/10 .bg-blue-400 { background-color: #2F4156 !important; }
        html.light .bg-indigo-950\/50 {
            background-color: #C8D9E6 !important;
            border-color: #567C8D !important;
            color: #2F4156 !important;
        }
        html.light .bg-indigo-950\/50:hover,
        html.light .hover\:bg-indigo-900\/50:hover {
            background-color: #567C8D !important;
            color: #ffffff !important;
        }
        html.light .bg-indigo-950\/60 {
            background-color: #C8D9E6 !important;
            border-color: #567C8D !important;
            color: #2F4156 !important;
        }

        /* Light mode: updated to new Palette (#F5EFEB, #C8D9E6, #567C8D, #2F4156) */
        html.light nav { background-color: #F5EFEB !important; border-color: #C8D9E6 !important; }
        html.light section {
            background-color: #F5EFEB !important;
            background-image: none !important;
        }
        html.light #home {
            background-color: #F5EFEB !important;
            background-image: none !important;
        }
        html.light footer {
            background-color: #C8D9E6 !important;
            background-image: none !important;
            border-color: #567C8D !important;
        }

        /* Light mode: readable dark text using primary color */
        html.light h1, html.light h2, html.light h3, html.light h4,
        html.light p, html.light span, html.light li, html.light a, html.light button {
            color: #2F4156 !important;
        }

        /* Light mode: make step button active state clearly visible */
        html.light .feature-step-card {
            background-color: #F5EFEB !important;
            background-image: none !important;
            border-color: #567C8D !important;
            color: #2F4156 !important;
            box-shadow: 0 4px 12px rgba(0, 130, 166, 0.08) !important;
        }
        html.light .feature-step-card:hover {
            border-color: #2F4156 !important;
            box-shadow: 0 8px 24px rgba(0, 130, 166, 0.14) !important;
        }
        /* When Alpine sets active class via :class, the Tailwind gradient classes get overridden */
        html.light .feature-step-card[style*=""] {
            /* no-op, kept for specificity */
        }
        html.light .feature-step-card span.font-semibold { color: #2F4156 !important; }
        html.light .feature-step-card .text-blue-400,
        html.light .feature-step-card .text-indigo-400,
        html.light .feature-step-card .text-purple-400 { color: #567C8D !important; }
        /* Light mode: langkah aktif menggunakan warna terang bersih */
        html.light .feature-step-card.step-active {
            background-color: #ffffff !important;
            background-image: none !important;
            border-color: #2F4156 !important;
            box-shadow: 0 12px 28px rgba(47, 65, 86, 0.15), 0 0 0 2px rgba(47, 65, 86, 0.25) !important;
        }
        html.light .feature-step-card.step-active[data-step="1"],
        html.light .feature-step-card.step-active[data-step="2"],
        html.light .feature-step-card.step-active[data-step="3"],
        html.light .feature-step-card.step-active[data-step="4"] {
            background-image: none !important;
            background-color: #ffffff !important;
        }
        html.light .feature-step-card.step-active:hover {
            box-shadow: 0 16px 34px rgba(47, 65, 86, 0.22), 0 0 0 2px rgba(47, 65, 86, 0.35) !important;
        }
        html.light .feature-step-card.step-active span.font-semibold { color: #2F4156 !important; }
        html.light .feature-step-card.step-active span.text-xl { color: #2F4156 !important; }
        html.light .feature-step-card.step-active[data-step="1"] span.text-xl,
        html.light .feature-step-card.step-active[data-step="4"] span.text-xl { color: #2F4156 !important; }
        html.light .feature-step-card.step-active[data-step="2"] span.text-xl { color: #2F4156 !important; }
        html.light .feature-step-card.step-active[data-step="3"] span.text-xl { color: #2F4156 !important; }
        html.light .panel-detail-steps {
            background-color: #ffffff !important;
            background-image: none !important;
            border-color: #e5e7eb !important;
            box-shadow: 0 14px 34px rgba(79, 70, 229, 0.10) !important;
        }
        html.light .panel-detail-steps h3 { color: #2F4156 !important; }
        html.light .panel-detail-steps p { color: #475569 !important; }
        html.light .panel-detail-steps .text-blue-400,
        html.light .panel-detail-steps .text-indigo-400,
        html.light .panel-detail-steps .text-purple-400 { color: #567C8D !important; }
        html.light .text-white { color: #2F4156 !important; }
        html.light .text-slate-100, html.light .text-slate-300,
        html.light .text-indigo-100, html.light .text-indigo-200 { color: #2F4156 !important; }
        html.light .text-indigo-300, html.light .text-indigo-400 { color: #567C8D !important; }
        html.light .text-purple-300, html.light .text-purple-400 { color: #2F4156 !important; }
        html.light .text-blue-300, html.light .text-blue-400 { color: #567C8D !important; }
        /* Keep nav brand text visible */
        html.light nav .text-slate-400 { color: #2F4156 !important; }
        html.light .text-indigo-200\/70 { color: #2F4156 !important; }
        /* Remove old white background overrides */
        html.light .keunggulan-text { background-color: transparent !important; }
        html.light .category-card,
        html.light .feature-card,
        html.light .feature-step-card,
        html.light .panel-detail-steps,
        html.light .cta-panel,
        html.light .empty-category-card {
            background-color: rgba(255, 255, 255, 0.45) !important;
            backdrop-filter: blur(8px);
            background-image: none !important;
            border-color: #C8D9E6 !important;
            border-radius: 34px !important;
            box-shadow: 0 14px 34px rgba(0, 130, 166, 0.06), 0 2px 6px rgba(15, 23, 42, 0.04) !important;
        }
        html.light .category-card:hover,
        html.light .feature-card:hover,
        html.light .feature-step-card:hover,
        html.light .panel-detail-steps:hover,
        html.light .cta-panel:hover {
            background-color: rgba(255, 255, 255, 0.75) !important;
            border-color: #2F4156 !important;
            box-shadow: 0 22px 48px rgba(0, 130, 166, 0.12) !important;
        }
        html.light .category-title,
        html.light .feature-card h3,
        html.light .panel-detail-steps h3,
        html.light .cta-panel h3,
        html.light .keunggulan-text h2,
        html.light .keunggulan-text h3 { color: #2F4156 !important; }
        html.light .category-card:hover .category-title,
        html.light .feature-card:hover h3,
        html.light .panel-detail-steps:hover h3,
        html.light .cta-panel:hover h3 { color: #567C8D !important; }
        html.light .category-count,
        html.light .feature-card p,
        html.light .panel-detail-steps p,
        html.light .cta-panel p,
        html.light .keunggulan-text p { color: #334155 !important; }
        html.light .feature-card h3,
        html.light .panel-detail-steps h3,
        html.light .cta-panel h3 { color: #2F4156 !important; }
        html.light .feature-card .text-white,
        html.light .panel-detail-steps .text-white { color: #2F4156 !important; }
        html.light .cta-panel .text-white { color: #ffffff !important; }
        html.light .category-card img { filter: drop-shadow(0 8px 14px rgba(47, 65, 86, 0.16)); }
        html.light .feature-card .text-blue-300,
        html.light .feature-card .text-indigo-300,
        html.light .feature-card .text-purple-300,
        html.light .panel-detail-steps .text-blue-400,
        html.light .panel-detail-steps .text-indigo-400,
        html.light .panel-detail-steps .text-purple-400 { color: #567C8D !important; }
        html.light .feature-step-card .text-blue-400,
        html.light .feature-step-card .text-indigo-400,
        html.light .feature-step-card .text-purple-400 { color: #567C8D !important; }
        html.light .feature-step-card span:not(.text-blue-400):not(.text-indigo-400):not(.text-purple-400) { color: #0f172a !important; }
        html.light .feature-card .bg-blue-500\/15,
        html.light .feature-card .bg-indigo-500\/15,
        html.light .feature-card .bg-purple-500\/15,
        html.light .feature-card .border-blue-400\/30,
        html.light .feature-card .border-indigo-400\/30,
        html.light .feature-card .border-purple-400\/30 {
            background-color: #C8D9E6 !important;
            border-color: #567C8D !important;
        }
        html.light .feature-card .text-blue-300,
        html.light .feature-card .text-indigo-300,
        html.light .feature-card .text-purple-300 { color: #2F4156 !important; }
        html.light .panel-detail-steps .bg-blue-500\/10,
        html.light .panel-detail-steps .bg-indigo-500\/10,
        html.light .panel-detail-steps .bg-purple-500\/10,
        html.light .panel-detail-steps .bg-blue-500\/15,
        html.light .panel-detail-steps .bg-indigo-500\/15,
        html.light .panel-detail-steps .bg-purple-500\/15 {
            background-color: #C8D9E6 !important;
            border-color: #567C8D !important;
            color: #2F4156 !important;
        }
        html.light .panel-detail-steps .border-blue-500\/20,
        html.light .panel-detail-steps .border-indigo-500\/20,
        html.light .panel-detail-steps .border-purple-500\/20 {
            border-color: #567C8D !important;
        }
        html.light .panel-detail-steps h3 {
            color: #2F4156 !important;
        }
        html.light .panel-detail-steps p {
            color: #2f6b7a !important;
        }
        html.light .panel-detail-steps .text-blue-400,
        html.light .panel-detail-steps .text-indigo-400,
        html.light .panel-detail-steps .text-purple-400,
        html.light .panel-detail-steps .text-blue-300,
        html.light .panel-detail-steps .text-indigo-300,
        html.light .panel-detail-steps .text-purple-300 {
            color: #2F4156 !important;
        }
        html.light .panel-detail-steps .bg-blue-500\/25,
        html.light .panel-detail-steps .bg-purple-500\/25 {
            background-color: rgba(134, 185, 199, 0.35) !important;
        }
        html.light .cta-panel .bg-indigo-950\/60 { background-color: #C8D9E6 !important; }
        html.light .cta-panel .text-indigo-300 { color: #567C8D !important; }
        html.light .cta-panel a[href="#katalog"] { color: #2F4156 !important; }
        html.light .keunggulan-text .bg-purple-500\/15,
        html.light .keunggulan-text .bg-blue-500\/15,
        html.light .keunggulan-text .bg-indigo-500\/15,
        html.light .keunggulan-text .border-purple-400\/25,
        html.light .keunggulan-text .border-blue-400\/25,
        html.light .keunggulan-text .border-indigo-400\/25 {
            background-color: #C8D9E6 !important;
            border-color: #567C8D !important;
        }

        /* Light mode: kartu fitur 01-04 diselaraskan dengan palet teal-krem */
        html.light .feature-card .bg-blue-500\/20,
        html.light .feature-card .bg-indigo-500\/20,
        html.light .feature-card .bg-purple-500\/20 {
            background-color: rgba(134, 185, 199, 0.45) !important;
        }
        html.light .feature-card > span {
            color: #2F4156 !important;
        }
        html.light .feature-card .bg-blue-500\/15,
        html.light .feature-card .bg-indigo-500\/15,
        html.light .feature-card .bg-purple-500\/15 {
            background-color: #C8D9E6 !important;
            border-color: #567C8D !important;
            color: #2F4156 !important;
        }
        html.light .feature-card .border-blue-400\/30,
        html.light .feature-card .border-indigo-400\/30,
        html.light .feature-card .border-purple-400\/30 {
            border-color: #567C8D !important;
        }
        html.light .feature-card .text-blue-300,
        html.light .feature-card .text-indigo-300,
        html.light .feature-card .text-purple-300 {
            color: #2F4156 !important;
        }
        html.light .feature-card h3 {
            color: #2F4156 !important;
        }
        html.light .feature-card:hover h3 {
            color: #005f7a !important;
        }
        html.light .feature-card p {
            color: #2f6b7a !important;
        }

        /* Light mode: panel detail langkah panduan diselaraskan dengan palet */
        html.light .panel-detail-steps {
            background-color: rgba(255, 255, 255, 0.45) !important;
            border-color: #C8D9E6 !important;
            box-shadow: 0 14px 34px rgba(0, 130, 166, 0.06), 0 2px 6px rgba(15, 23, 42, 0.04) !important;
        }
        html.light .panel-detail-steps .bg-blue-500\/25 {
            background-color: rgba(134, 185, 199, 0.35) !important;
        }
        html.light .panel-detail-steps .bg-purple-500\/25 {
            background-color: rgba(196, 222, 227, 0.65) !important;
        }
        html.light .panel-detail-steps .bg-blue-500\/10,
        html.light .panel-detail-steps .bg-indigo-500\/10,
        html.light .panel-detail-steps .bg-purple-500\/10 {
            background-color: #C8D9E6 !important;
            border-color: #567C8D !important;
            color: #2F4156 !important;
        }
        html.light .panel-detail-steps .border-blue-500\/20,
        html.light .panel-detail-steps .border-indigo-500\/20,
        html.light .panel-detail-steps .border-purple-500\/20 {
            border-color: #567C8D !important;
        }
        html.light .panel-detail-steps h3 {
            color: #2F4156 !important;
        }
        html.light .panel-detail-steps p {
            color: #2f6b7a !important;
        }
        html.light .panel-detail-steps .text-blue-400,
        html.light .panel-detail-steps .text-indigo-400,
        html.light .panel-detail-steps .text-purple-400 {
            color: #2F4156 !important;
        }
        html.light .feature-step-card .text-blue-400,
        html.light .feature-step-card .text-indigo-400,
        html.light .feature-step-card .text-purple-400 {
            color: #2F4156 !important;
        }
        html.light .feature-step-card .font-semibold {
            color: #2f6b7a !important;
        }
        html.light .feature-step-card.step-active span.text-xl,
        html.light .feature-step-card.step-active[data-step="1"] span.text-xl,
        html.light .feature-step-card.step-active[data-step="2"] span.text-xl,
        html.light .feature-step-card.step-active[data-step="3"] span.text-xl,
        html.light .feature-step-card.step-active[data-step="4"] span.text-xl {
            color: #C8D9E6 !important;
        }

        /* Dark mode: Harmonized with light mode teal/cyan palette (#2F4156, #567C8D, #C8D9E6) with high contrast text */
        html:not(.light) body {
            background-color: #000000 !important;
            color: #E2E8F0 !important;
        }
        html:not(.light) section,
        html:not(.light) footer,
        html:not(.light) nav {
            background-image: none !important;
            background-color: #000000 !important;
            border-color: rgba(134, 185, 199, 0.2) !important;
        }
        /* Cards & Panels in dark mode using deep teal-slate surface with teal/cyan accents matching light mode palette */
        html:not(.light) .feature-card,
        html:not(.light) .panel-detail-steps,
        html:not(.light) .cta-panel,
        html:not(.light) .feature-step-card,
        html:not(.light) .category-card {
            background: #0D2B33 !important;
            border: 1px solid #567C8D !important;
            box-shadow: 0 14px 34px rgba(0, 130, 166, 0.15) !important;
        }
        html:not(.light) h1, html:not(.light) h2, html:not(.light) h3, html:not(.light) h4,
        html:not(.light) .text-white,
        html:not(.light) .feature-card h3,
        html:not(.light) .panel-detail-steps h3,
        html:not(.light) .cta-panel h3 {
            color: #FFFFFF !important;
        }
        html:not(.light) p,
        html:not(.light) span:not(.font-bold):not(.text-xl),
        html:not(.light) li,
        html:not(.light) a {
            color: #C8D9E6 !important;
        }
        html:not(.light) .text-indigo-100\/70,
        html:not(.light) .text-indigo-100\/80,
        html:not(.light) .text-indigo-200\/60,
        html:not(.light) .text-slate-300,
        html:not(.light) .text-slate-400 {
            color: #567C8D !important;
        }
        html:not(.light) .text-blue-400,
        html:not(.light) .text-indigo-400,
        html:not(.light) .text-purple-400,
        html:not(.light) .text-indigo-300 {
            color: #38BDF8 !important;
        }
        /* Dark mode: Fix button readability for secondary action (Lihat Daftar Aset) */
        html:not(.light) .cta-panel a[href="#katalog"] {
            background-color: rgba(0, 130, 166, 0.2) !important;
            border: 1px solid #567C8D !important;
            color: #FFFFFF !important;
        }
        html:not(.light) .cta-panel a[href="#katalog"]:hover {
            background-color: rgba(0, 130, 166, 0.4) !important;
        }

        /* Light mode: theme toggle follows light surface (white/lavender button, indigo icon) */
        html.light .landing-theme-toggle {
            background-color: #ffffff !important;
            background-image: none !important;
            border-color: #C8D9E6 !important;
            color: #2F4156 !important;
            box-shadow: 0 6px 18px rgba(47, 65, 86, 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.9) !important;
        }
        html.light .landing-theme-toggle:hover {
            background-color: #F5EFEB !important;
            border-color: #567C8D !important;
            color: #567C8D !important;
            box-shadow: 0 10px 24px rgba(47, 65, 86, 0.22) !important;
        }
        html.light .landing-theme-toggle #theme-icon { color: #2F4156 !important; }

        /* Scroll Reveal Animation Styles */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-left {
            opacity: 0;
            transform: translateX(-40px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-left.active {
            opacity: 1;
            transform: translateX(0);
        }
        .reveal-right {
            opacity: 0;
            transform: translateX(40px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transition 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-right.active {
            opacity: 1;
            transform: translateX(0);
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes fadeInSlow {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        /* Hero description: sequential letter highlight */
        .hero-desc-type {
            visibility: hidden;
        }
        .hero-desc-type.is-ready {
            visibility: visible;
        }
        .hero-desc-type .type-word {
            display: inline-block;
            white-space: nowrap;
        }
        .hero-desc-type .type-letter {
            display: inline-block;
            opacity: 0.18;
            animation: letterHighlight 0.55s ease forwards;
            animation-delay: calc(0.3s + var(--i, 0) * 0.024s);
        }
        @keyframes letterHighlight {
            0% {
                opacity: 0.18;
                text-shadow: none;
            }
            55% {
                opacity: 1;
                text-shadow: 0 0 12px currentColor;
            }
            100% {
                opacity: 1;
                text-shadow: none;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .hero-desc-type .type-letter {
                animation: none;
                opacity: 1;
            }
        }
        /* Clean Apple-style Coverflow Carousel */
        .coverflow-container {
            position: relative;
            width: 100%;
            overflow: hidden;
            padding: 40px 0;
            perspective: 1200px;
            height: 360px;
            --coverflow-gap: 228px;
        }
        .coverflow-track {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            pointer-events: none; /* Let clicks pass to absolute children */
        }
        .coverflow-card {
            position: absolute;
            left: 50%;
            top: 50%;
            background: #2F4156 !important;
            color: #ffffff !important;
            border-radius: 16px !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
            transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1), opacity 0.6s ease;
            width: 200px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            cursor: pointer;
            border: 1px solid #C8D9E6 !important;
            user-select: none;
            backface-visibility: hidden;
            pointer-events: auto; /* Enable clicks on cards */
        }
        .coverflow-card h3 {
            color: #ffffff !important;
        }
        .coverflow-card p {
            color: #a5b4fc !important;
        }
        .landing-category-modal-panel {
            background: #121D2A !important;
            border: 1px solid #567C8D !important;
            color: #C8D9E6 !important;
        }
        .landing-category-modal-panel .modal-title { color: #FFFFFF !important; }
        .landing-category-modal-panel .modal-muted { color: #C8D9E6 !important; }
        .landing-category-modal-panel .modal-divider { border-color: rgba(86, 124, 141, 0.3) !important; }
        .landing-category-modal-panel .modal-item { background: #2F4156 !important; border-color: #567C8D !important; }
        .landing-category-modal-panel .modal-item-name { color: #FFFFFF !important; }
        .landing-category-modal-panel .modal-close { background: #2F4156 !important; border: 1px solid #567C8D !important; color: #C8D9E6 !important; }
        .landing-category-modal-panel .modal-close:hover { background: #567C8D !important; color: #ffffff !important; }
        html.light .landing-category-modal-panel {
            background: #F5EFEB !important;
            border-color: #C8D9E6 !important;
            color: #2F4156 !important;
        }
        html.light .landing-category-modal-panel .modal-title { color: #2F4156 !important; }
        html.light .landing-category-modal-panel .modal-muted { color: #567C8D !important; }
        html.light .landing-category-modal-panel .modal-divider { border-color: #C8D9E6 !important; }
        html.light .landing-category-modal-panel .modal-item { background: #FFFFFF !important; border-color: #C8D9E6 !important; }
        html.light .landing-category-modal-panel .modal-item-name { color: #2F4156 !important; }
        html.light .landing-category-modal-panel .modal-close { background: #C8D9E6 !important; border-color: #567C8D !important; color: #2F4156 !important; }
        html.light .coverflow-card {
            background: #ffffff !important;
            color: #2F4156 !important;
            border: 1px solid #C8D9E6 !important;
            box-shadow: 0 10px 30px rgba(0, 130, 166, 0.1) !important;
        }
        html.light .coverflow-card h3 {
            color: #2F4156 !important;
        }
        html.light .coverflow-card p {
            color: #567C8D !important;
        }
        @media (max-width: 640px) {
            .coverflow-container {
                height: 320px;
                --coverflow-gap: 156px;
            }
            .coverflow-card {
                width: 150px;
                padding: 14px;
            }
        }

        /* ============================================================
           MOBILE (<= 768px) OPTIMIZATION - TELAS LANDING
           All desktop/tablet layouts remain unchanged.
           ============================================================ */
        .mobile-more { display: block; }
        .mobile-more.is-open { display: block; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }

        /* Mobile tab content switching */
        .mobile-hidden { display: block; }

        @media (max-width: 768px) {
            .mobile-hidden { display: none !important; }
            .tentang-cards { display: none !important; }
        }

        @media (max-width: 768px) {
            /* keep hero clear of fixed mobile tab nav */
            #home { padding-top: 7rem !important; }
        }

        @media (max-width: 768px) {
            /* Header: slim, aligned, compact */
            nav > div.max-w-7xl { h-20 !important; padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
            nav > div.max-w-7xl { height: 3.5rem !important; }
            nav .text-[10px] { font-size: 9px !important; }
            nav .text-lg { font-size: 1.05rem !important; }

            /* Hero: compact, buttons side-by-side, small illustration */
            #home { padding-top: 4.5rem !important; padding-bottom: 2rem !important; }
            #home .max-w-7xl > div:first-child > h1 { font-size: 1.75rem !important; }
            #home .space-y-7 { gap: 1rem !important; }
            #home .hero-desc-type { font-size: 0.95rem !important; }
            #home .flex.flex-col.sm:flex-row { flex-direction: row !important; gap: 0.75rem !important; flex-wrap: wrap; }
            #home .flex.flex-col.sm:flex-row a { padding: 0.875rem 1.25rem !important; font-size: 0.85rem !important; }
            #home .w-full img.hero-illustration,
            #home .hero-illustration { max-width: 220px !important; margin-left: auto; margin-right: auto; }
            #home .grid { gap: 1.5rem !important; }

            /* About / Tentang: tighter, show more via toggle */
            #tentang { padding-top: 2.5rem !important; padding-bottom: 2.5rem !important; }
            .keunggulan-text { gap: 1rem !important; }

            /* About paragraphs toggle on mobile */
            @media (max-width: 768px) {
                .mobile-more { display: none !important; }
                .mobile-more.is-open { display: block !important; }
            }

            /* Feature cards: horizontal snap carousel, one card height */
            .lg\:col-span-7.grid { display: flex !important; overflow-x: auto !important; scroll-snap-type: x mandatory !important; gap: 1rem !important; padding-bottom: 1rem !important; -webkit-overflow-scrolling: touch; }
            .lg\:col-span-7.grid > div { flex: 0 0 82% !important; scroll-snap-align: center !important; margin-right: 1rem; }

            /* Flow Peminjaman: accordion (stack + detail below) */
            #panduan .grid.sm\:grid-cols-2 { display: flex !important; flex-direction: column !important; gap: 0 !important; }
            #panduan .space-y-4 { order: 1 !important; }
            #panduan .panel-detail-steps { order: 2 !important; margin-top: 0.5rem !important; }
            #panduan .feature-step-card { padding: 1rem 1.25rem !important; }
            #panduan .panel-detail-steps { padding: 1.5rem !important; min-height: 0 !important; }

            /* Kategori carousel padding fixed */
            #katalog .coverflow-container { padding: 20px 0 !important; }

            /* Keunggulan & CTA: tighter */
            #tentang .cta-panel { padding: 1.5rem !important; }

            /* Footer: 2 columns for info/nav, compact */
            footer .grid { grid-template-columns: 1fr 1fr !important; gap: 1.5rem !important; }
            footer .py-10 { padding-top: 1.5rem !important; padding-bottom: 1.5rem !important; }
        }

        @media (max-width: 640px) {
            /* very small screens: hero even more compact */
            #home .space-y-7 > h1 { font-size: 1.5rem !important; }
            #home .hero-desc-type { font-size: 0.9rem !important; }
            #home .w-full img.hero-illustration,
            #home .hero-illustration { max-width: 190px !important; }
        }
    </style>
</head>
<body class="bg-[#060818] text-slate-100 antialiased selection:bg-indigo-600 selection:text-white" x-data="{
        activeTab: 'home',
        panduanActive: 1,
        lastTap: 0,
        init() {
const ids = ['home','katalog','panduan','tentang'];
                const onScroll = () => {
                    if (window.innerWidth <= 768) return; // mobile: manual tab switching (avoid shake)
                    if (this._progScroll) return;
                    const doc = document.documentElement;
                    const atBottom = window.scrollY > 0 && (window.scrollY + window.innerHeight) >= (doc.scrollHeight - 5);
                    if (atBottom) { this.activeTab = 'tentang'; return; }
                    const y = window.scrollY + 140;
                    let current = 'home';
                    for (const id of ids) {
                        const el = document.getElementById(id);
                        if (!el) continue;
                        if (el.classList.contains('mobile-hidden')) continue;
                        if (el.offsetTop <= y) current = id;
                    }
                    this.activeTab = current;
                };
            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', onScroll, { passive: true });
            onScroll();
        },
        goTab(id) {
            this.activeTab = id;
            const el = document.getElementById(id);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
            setTimeout(() => {
                const section = document.getElementById(id);
                if (section) {
                    section.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(node => node.classList.add('active'));
                }
            }, 120);
        }
    }">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-[#070a1d]/80 backdrop-blur-xl border-b border-indigo-500/10">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="#home" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-500 via-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-lg shadow-indigo-600/30 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-black tracking-tight leading-none text-white">TELAS</span>
                    <span class="text-[10px] font-semibold text-slate-400 leading-tight">Telkom Equipment Leading & Asset System</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-indigo-200/70"
                x-data="{
                    active: 'home',
                    init() {
                        const ids = ['home', 'katalog', 'panduan', 'tentang'];
                        const onScroll = () => {
                            const doc = document.documentElement;
                            const atBottom = window.scrollY > 0 && (window.scrollY + window.innerHeight) >= (doc.scrollHeight - 5);
                            if (atBottom) {
                                this.active = 'tentang';
                                return;
                            }
                            let current = 'home';
                            const threshold = Math.max(140, window.innerHeight * 0.3);
                            for (const id of ids) {
                                const el = document.getElementById(id);
                                if (el && el.getBoundingClientRect().top <= threshold) {
                                    current = id;
                                }
                            }
                            this.active = current;
                        };
                        window.addEventListener('scroll', onScroll, { passive: true });
                        window.addEventListener('resize', onScroll, { passive: true });
                        onScroll();
                    }
                }">
                <a href="#home" :class="active === 'home' ? 'text-white border-b-2 border-indigo-400' : 'hover:text-white'" class="transition-colors pb-1">Beranda</a>
                <a href="#katalog" :class="active === 'katalog' ? 'text-white border-b-2 border-indigo-400' : 'hover:text-white'" class="transition-colors pb-1">Daftar Aset</a>
                <a href="#panduan" :class="active === 'panduan' ? 'text-white border-b-2 border-indigo-400' : 'hover:text-white'" class="transition-colors pb-1">Panduan Peminjaman</a>
                <a href="#tentang" :class="active === 'tentang' ? 'text-white border-b-2 border-indigo-400' : 'hover:text-white'" class="transition-colors pb-1">Tentang Sistem</a>
            </div>

            <div class="flex items-center gap-4">
                <!-- Theme Switcher -->
                <button onclick="toggleTheme()" class="landing-theme-toggle p-2.5 rounded-2xl bg-indigo-950/50 border border-indigo-400/20 text-indigo-300 hover:text-white transition-all shadow-inner" title="Ubah Tema" aria-label="Ubah Tema">
                    <span id="theme-icon" class="inline-flex items-center justify-center"><svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg></span>
                </button>

                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-sm font-bold shadow-lg shadow-indigo-600/25 hover:from-blue-500 hover:to-indigo-500 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Mobile Tab Navigation -->
    <nav class="md:hidden fixed top-[3.5rem] left-0 right-0 z-40 bg-[#070a1d]/95 backdrop-blur-xl border-b border-indigo-500/10">
        <div class="flex items-center whitespace-nowrap overflow-x-auto scrollbar-hide">
            <a href="#home" @click="goTab('home')" :class="activeTab === 'home' ? 'text-white border-b-2 border-indigo-400' : 'text-indigo-200/70 hover:text-white'" class="flex-1 text-center py-2.5 text-[12px] font-bold tracking-wide border-b-2 border-transparent transition-colors shrink-0 px-3">Beranda</a>
            <a href="#katalog" @click="goTab('katalog')" :class="activeTab === 'katalog' ? 'text-white border-b-2 border-indigo-400' : 'text-indigo-200/70 hover:text-white'" class="flex-1 text-center py-2.5 text-[12px] font-bold tracking-wide border-b-2 border-transparent transition-colors shrink-0 px-3">Daftar Aset</a>
            <a href="#panduan" @click="goTab('panduan')" :class="activeTab === 'panduan' ? 'text-white border-b-2 border-indigo-400' : 'text-indigo-200/70 hover:text-white'" class="flex-1 text-center py-2.5 text-[12px] font-bold tracking-wide border-b-2 border-transparent transition-colors shrink-0 px-3">Panduan</a>
            <a href="#tentang" @click="goTab('tentang')" :class="activeTab === 'tentang' ? 'text-white border-b-2 border-indigo-400' : 'text-indigo-200/70 hover:text-white'" class="flex-1 text-center py-2.5 text-[12px] font-bold tracking-wide border-b-2 border-transparent transition-colors shrink-0 px-3">Tentang</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="tab-section relative overflow-hidden pt-32 pb-16 px-6 bg-gradient-to-br from-blue-950/40 via-[#070b22] to-purple-950/40" :class="activeTab === 'home' ? '' : 'mobile-hidden'">
        <div class="absolute inset-0 -z-10 pointer-events-none overflow-hidden" aria-hidden="true">
            <!-- Gambar di pojok kanan atas, samar -->
            <div class="absolute top-0 right-0 w-1/3 h-1/2 bg-cover bg-left-top opacity-20 filter grayscale" style="background-image: url('{{ asset('images/bg-telas.jpg') }}'); -webkit-mask-image: linear-gradient(to bottom, black, transparent);"></div>
            
            <div class="absolute -top-32 -left-32 w-[480px] h-[480px] rounded-full bg-blue-600/10 blur-[120px]"></div>
            <div class="absolute top-24 -right-32 w-[420px] h-[420px] rounded-full bg-purple-600/10 blur-[120px]"></div>
        </div>

        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-10 lg:gap-12 items-center">
            <div class="space-y-7 reveal-left">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-400/25 text-indigo-300 text-[11px] font-bold tracking-wider uppercase">
                    <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                    Sistem Inventaris Sekolah
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.08] text-white animate-fade-in-up" style="animation: fadeInUp 1s ease-out forwards;">
                    Sistem Informasi <span class="bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-400 bg-clip-text text-transparent">Peminjaman Aset</span> Sekolah
                </h1>

                <p class="hero-desc-type text-lg text-indigo-100/70 leading-relaxed max-w-xl">
                    Platform digital modern untuk mengelola inventaris sekolah, memantau ketersediaan alat praktik secara real-time, dan memproses peminjaman aset dengan cepat, transparan, dan terdata.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 pt-1">
                    <a href="#katalog" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white font-bold shadow-xl shadow-indigo-600/30 hover:brightness-110 hover:-translate-y-0.5 transition-all">
                        Lihat Daftar Aset
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl bg-indigo-950/50 text-white font-bold border border-indigo-400/20 hover:bg-indigo-900/50 hover:-translate-y-0.5 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        Login
                    </a>
                </div>
            </div>

            <!-- Hero Illustration -->
            <div class="relative group flex items-center justify-center reveal-right">
                <img
                    src="{{ asset('images/hero-landing-baru.png') }}"
                    alt="Ilustrasi teknologi Sistem Informasi Peminjaman Aset Sekolah"
                    class="block w-auto h-auto max-w-full max-h-[420px] object-contain transform transition-transform duration-700 group-hover:scale-105"
                    loading="eager"
                >
            </div>
        </div>
    </section>




    <!-- Fungsi Utama Sistem / Metodologi -->
    <section class="tab-section py-16 px-6 bg-gradient-to-b from-indigo-950/30 via-[#080b22] to-transparent border-y border-indigo-500/10" :class="activeTab === 'home' ? '' : 'mobile-hidden'">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Left Column -->
            <div class="lg:col-span-5 reveal space-y-5" x-data="{ showMore: false }">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-indigo-400 mb-2">TENTANG KAMI</p>
                    <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-white leading-tight">Manajemen Aset &amp; Peminjaman Profesional</h2>
                </div>
                <p class="text-indigo-100/80 text-sm leading-relaxed">
                    TELAS hadir untuk membantu sekolah dan institusi pendidikan mengelola inventaris perangkat, laptop, dan alat jaringan secara analitis, terstruktur, dan transparan.
                </p>
                <div class="mobile-more" :class="{ 'is-open': showMore }">
                    <p class="text-indigo-200/60 text-sm leading-relaxed">
                        Platform kami dapat digunakan oleh siswa, guru, maupun pengelola aset (admin/kajur) untuk memantau ketersediaan stok, mengajukan peminjaman digital, hingga mencatat riwayat pemeliharaan secara real-time.
                    </p>
                    <p class="text-indigo-200/60 text-sm leading-relaxed mt-3">
                        Dengan memadukan teknologi web modern dan alur kerja verifikasi yang ketat, TELAS menyederhanakan proses administrasi peminjaman tanpa mengorbankan akurasi data dan keamanan aset sekolah.
                    </p>
                </div>
                <button type="button" @click="showMore = !showMore" class="md:hidden flex items-center gap-2 text-indigo-300 hover:text-indigo-200 text-sm font-semibold">
                    <span x-text="showMore ? 'Sembunyikan' : 'Baca selengkapnya'"></span>
                    <svg :class="showMore ? 'rotate-180' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
            </div>

            <!-- Right Column (2x2 grid) -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- 01 -->
                <div class="relative p-6 rounded-[34px] feature-card bg-gradient-to-br from-blue-900/60 via-indigo-900/45 to-purple-900/60 border border-blue-400/25 hover:border-blue-300/60 hover:shadow-2xl hover:shadow-blue-600/30 transition-all duration-500 reveal overflow-hidden">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-blue-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    <span class="absolute top-5 right-6 text-2xl sm:text-3xl font-black text-blue-300/25">01</span>
                    <div class="w-10 h-10 rounded-2xl bg-blue-500/15 text-blue-300 flex items-center justify-center mb-4 border border-blue-400/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <h3 class="font-black text-white text-lg mb-2 pr-8">Katalog Aset Terbuka</h3>
                    <p class="text-sm text-indigo-100/65 leading-relaxed">Lihat daftar peralatan dan spesifikasi lengkap secara transparan tanpa batasan akses.</p>
                </div>
                <!-- 02 -->
                <div class="relative p-6 rounded-[34px] feature-card bg-gradient-to-br from-indigo-900/60 via-blue-900/40 to-purple-900/60 border border-indigo-400/25 hover:border-indigo-300/60 hover:shadow-2xl hover:shadow-indigo-600/30 transition-all duration-500 reveal overflow-hidden" style="transition-delay: 100ms">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-indigo-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    <span class="absolute top-5 right-6 text-2xl sm:text-3xl font-black text-indigo-300/25">02</span>
                    <div class="w-10 h-10 rounded-2xl bg-indigo-500/15 text-indigo-300 flex items-center justify-center mb-4 border border-indigo-400/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="font-black text-white text-lg mb-2 pr-8">Pengajuan Terstruktur</h3>
                    <p class="text-sm text-indigo-100/65 leading-relaxed">Proses peminjaman, tanggal kembali, dan unggah bukti foto berjalan dalam satu alur tercatat.</p>
                </div>
                <!-- 03 -->
                <div class="relative p-6 rounded-[34px] feature-card bg-gradient-to-br from-purple-900/60 via-indigo-900/45 to-blue-900/60 border border-purple-400/25 hover:border-purple-300/60 hover:shadow-2xl hover:shadow-purple-600/30 transition-all duration-500 reveal overflow-hidden" style="transition-delay: 200ms">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-purple-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    <span class="absolute top-5 right-6 text-2xl sm:text-3xl font-black text-purple-300/25">03</span>
                    <div class="w-10 h-10 rounded-2xl bg-purple-500/15 text-purple-300 flex items-center justify-center mb-4 border border-purple-400/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-black text-white text-lg mb-2 pr-8">Verifikasi &amp; Persetujuan</h3>
                    <p class="text-sm text-indigo-100/65 leading-relaxed">Admin dan kajur meninjau setiap pengajuan sebelum aset diserahkan ke peminjam.</p>
                </div>
                <!-- 04 -->
                <div class="relative p-6 rounded-[34px] feature-card bg-gradient-to-br from-blue-900/60 via-purple-900/45 to-indigo-900/60 border border-blue-400/25 hover:border-blue-300/60 hover:shadow-2xl hover:shadow-blue-600/30 transition-all duration-500 reveal overflow-hidden" style="transition-delay: 300ms">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-blue-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    <span class="absolute top-5 right-6 text-2xl sm:text-3xl font-black text-blue-300/25">04</span>
                    <div class="w-10 h-10 rounded-2xl bg-blue-500/15 text-blue-300 flex items-center justify-center mb-4 border border-blue-400/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m3 6V7m3 10v-3m4 6H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="font-black text-white text-lg mb-2 pr-8">Laporan &amp; Pemeliharaan</h3>
                    <p class="text-sm text-indigo-100/65 leading-relaxed">Data inventaris terenkripsi dan riwayat pemeliharaan tercatat rapi untuk audit berkala.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories / Daftar Aset -->
    <section id="katalog" class="tab-section py-16 px-6 bg-gradient-to-b from-transparent via-indigo-950/30 to-purple-950/25" :class="activeTab === 'katalog' ? '' : 'mobile-hidden'">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-8 reveal">
                <div class="max-w-2xl">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-purple-400 mb-2">Daftar Aset</p>
                    <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Kategori Aset Sekolah</h2>
                    <p class="text-indigo-200/60 mt-3">Jelajahi kategori peralatan praktik dan inventaris sekolah yang tersedia untuk dipinjam.</p>
                </div>
                <a href="{{ route('borrowings.catalog') }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-300 hover:text-blue-200 hover:underline">
                    Lihat Katalog Lengkap
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <div x-data="{
                active: {{ intdiv($categories->count(), 2) }},
                preview: null,
                previewCategories: @js($categories->map(fn ($category) => [
                    'name' => $category->name,
                    'url' => route('borrowings.catalog', ['category' => $category->id]),
                    'assets' => $category->assets->map(fn ($asset) => [
                        'name' => $asset->name,
                        'asset_code' => $asset->asset_code,
                        'available_stock' => (int) $asset->available_stock,
                        'total_stock' => (int) $asset->total_stock,
                        'condition' => $asset->condition,
                    ])->values()->all(),
                ])->values()),
                setActive(index) {
                    this.active = index;
                },
                selectCategory(index) {
                    if (this.active === index) {
                        this.preview = this.previewCategories[index];
                    } else {
                        this.active = index;
                    }
                }
            }" class="coverflow-container" @keydown.escape.window="preview = null" x-effect="document.body.style.overflow = preview ? 'hidden' : ''">
                <div class="coverflow-track">
                    @foreach($categories as $index => $category)
                        @php
                            $imageName = match(strtolower($category->name)) {
                                'laptop' => 'laptop_transparent.png',
                                'wireless' => 'wireless_transparent.png',
                                'router' => 'router_transparent.png',
                                'switch' => 'switch_transparent.png',
                                'kabel lan' => 'kabel_lan_transparent.png',
                                'lan tester' => 'tester_transparent.png',
                                'keyboard' => 'keyboard_transparent.png',
                                default => null
                            };
                        @endphp
                        <div @click="selectCategory({{ $index }})"
                             class="coverflow-card"
                             :style="`transform: translate(-50%, -50%) translateX(calc(${ {{ $index }} - active } * var(--coverflow-gap))) translateZ(${({{ $index }} === active) ? 60 : -Math.abs({{ $index }} - active) * 40}px) rotateY(${({{ $index }} === active) ? 0 : (({{ $index }} - active) > 0 ? -28 : 28)}deg) scale(${({{ $index }} === active) ? 1.15 : Math.max(0.78, 1 - Math.abs({{ $index }} - active) * 0.1)}); opacity: ${({{ $index }} === active) ? 1 : Math.max(0.3, 1 - Math.abs({{ $index }} - active) * 0.28)}; z-index: ${100 - Math.abs({{ $index }} - active)};`">
                            
                            @if($imageName)
                                <div class="relative w-full h-28 mb-3 flex items-center justify-center">
                                    <img src="{{ asset('images/inventory/' . $imageName) }}" 
                                         alt="{{ $category->name }}" 
                                         class="max-w-[110px] w-full h-full object-contain transition-transform duration-500 opacity-100">
                                </div>
                            @else
                                <div class="w-16 h-16 rounded-xl bg-gray-100 flex items-center justify-center mb-3 text-2xl">📦</div>
                            @endif
                            <h3 class="font-bold text-[11px] text-gray-800">{{ $category->name }}</h3>
                            <p class="text-[9px] font-bold text-gray-500 uppercase tracking-widest mt-1">
                                {{ $category->assets_count ?? $category->assets()->count() }} Aset
                            </p>
                        </div>
                    @endforeach
                </div>

                <!-- Quick-View Modal Kategori -->
                <template x-teleport="body">
                    <div x-show="preview" x-cloak x-transition.opacity.duration.200ms
                         class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
                         role="dialog" aria-modal="true" aria-label="Detail kategori aset">
                        <div class="absolute inset-0 bg-slate-950/75 backdrop-blur-sm" @click="preview = null"></div>
                        <div class="landing-category-modal-panel relative w-full max-w-2xl max-h-[85vh] rounded-[28px] shadow-2xl flex flex-col overflow-hidden"
                             x-transition.scale.origin.center.duration.200ms @click.stop>
                            <div class="p-6 border-b modal-divider flex items-start justify-between gap-4">
                                <div>
                                    <p class="modal-muted text-[10px] font-black uppercase tracking-[0.18em]">Kategori Aset</p>
                                    <h3 class="modal-title text-2xl font-black mt-1" x-text="preview ? preview.name : ''"></h3>
                                    <p class="modal-muted text-xs mt-1">
                                        <span x-text="preview ? preview.assets.length : 0"></span> jenis aset tersedia
                                    </p>
                                </div>
                                <button type="button" @click="preview = null"
                                        class="modal-close w-9 h-9 rounded-xl flex items-center justify-center transition"
                                        aria-label="Tutup detail kategori">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            <div class="p-6 overflow-y-auto space-y-3">
                                <template x-if="preview && preview.assets.length === 0">
                                    <p class="modal-muted text-sm text-center py-8">Belum ada aset pada kategori ini.</p>
                                </template>
                                <template x-for="asset in (preview ? preview.assets : [])" :key="asset.asset_code + '-' + asset.name">
                                    <div class="modal-item flex items-center justify-between gap-4 p-4 rounded-2xl border">
                                        <div class="min-w-0">
                                            <p class="modal-item-name text-sm font-bold truncate" x-text="asset.name"></p>
                                            <p class="modal-muted text-[10px] font-mono mt-0.5" x-text="asset.asset_code"></p>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="text-[10px] font-black px-2.5 py-1 rounded-lg border"
                                                  :class="asset.available_stock > 0 ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/25' : 'bg-slate-800 text-slate-400 border-slate-700'"
                                                  x-text="asset.available_stock > 0 ? 'Stok ' + asset.available_stock + '/' + asset.total_stock : 'Stok Habis'"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <div class="p-5 border-t modal-divider flex justify-end">
                                <a :href="preview ? preview.url : '#'"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white text-xs font-black uppercase tracking-widest shadow-lg shadow-indigo-600/25 hover:brightness-110 transition-all">
                                    Lihat di Katalog
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- Panduan Peminjaman -->
    <section id="panduan" class="tab-section py-16 px-6 bg-gradient-to-b from-purple-950/20 via-indigo-950/30 to-blue-950/25 border-t border-indigo-500/10" :class="activeTab === 'panduan' ? '' : 'mobile-hidden'">
        <div class="max-w-7xl mx-auto">
            <div class="text-center max-w-2xl mx-auto mb-10 reveal">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-indigo-400 mb-2">Panduan Peminjaman</p>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Alur Peminjaman Aset</h2>
                <p class="text-indigo-200/60 mt-3">Empat langkah sederhana untuk mengajukan peminjaman peralatan sekolah secara digital.</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-10 items-start">
                <!-- Steps Navigation -->
                <div class="space-y-4">
                    <button data-step="1" @click="panduanActive = 1" :class="panduanActive === 1 ? 'step-active border-blue-400/50 bg-gradient-to-r from-blue-900/40 via-indigo-900/30 to-purple-900/20 shadow-lg shadow-blue-600/20 ring-1 ring-blue-500/30' : 'border-indigo-400/15 bg-indigo-950/30 hover:border-blue-400/30 hover:bg-indigo-950/50'" class="w-full text-left p-5 rounded-[34px] border transition-all duration-300 group feature-step-card">
                        <div class="flex items-center gap-5">
                            <span :class="panduanActive === 1 ? 'text-blue-300' : 'text-blue-400'" class="text-xl font-bold w-8 text-right transition-colors">01</span>
                            <span :class="panduanActive === 1 ? 'text-white' : 'text-slate-300'" class="font-semibold transition-colors">Masuk ke Akun</span>
                        </div>
                    </button>
                    <button data-step="2" @click="panduanActive = 2" :class="panduanActive === 2 ? 'step-active border-indigo-400/50 bg-gradient-to-r from-indigo-900/40 via-purple-900/30 to-blue-900/20 shadow-lg shadow-indigo-600/20 ring-1 ring-indigo-500/30' : 'border-indigo-400/15 bg-indigo-950/30 hover:border-indigo-400/30 hover:bg-indigo-950/50'" class="w-full text-left p-5 rounded-[34px] border transition-all duration-300 group feature-step-card">
                        <div class="flex items-center gap-5">
                            <span :class="panduanActive === 2 ? 'text-indigo-300' : 'text-indigo-400'" class="text-xl font-bold w-8 text-right transition-colors">02</span>
                            <span :class="panduanActive === 2 ? 'text-white' : 'text-slate-300'" class="font-semibold transition-colors">Pilih Aset</span>
                        </div>
                    </button>
                    <button data-step="3" @click="panduanActive = 3" :class="panduanActive === 3 ? 'step-active border-purple-400/50 bg-gradient-to-r from-purple-900/40 via-indigo-900/30 to-blue-900/20 shadow-lg shadow-purple-600/20 ring-1 ring-purple-500/30' : 'border-indigo-400/15 bg-indigo-950/30 hover:border-purple-400/30 hover:bg-indigo-950/50'" class="w-full text-left p-5 rounded-[34px] border transition-all duration-300 group feature-step-card">
                        <div class="flex items-center gap-5">
                            <span :class="panduanActive === 3 ? 'text-purple-300' : 'text-purple-400'" class="text-xl font-bold w-8 text-right transition-colors">03</span>
                            <span :class="panduanActive === 3 ? 'text-white' : 'text-slate-300'" class="font-semibold transition-colors">Isi Formulir</span>
                        </div>
                    </button>
                    <button data-step="4" @click="panduanActive = 4" :class="panduanActive === 4 ? 'step-active border-blue-400/50 bg-gradient-to-r from-blue-900/40 via-purple-900/30 to-indigo-900/20 shadow-lg shadow-blue-600/20 ring-1 ring-blue-500/30' : 'border-indigo-400/15 bg-indigo-950/30 hover:border-blue-400/30 hover:bg-indigo-950/50'" class="w-full text-left p-5 rounded-[34px] border transition-all duration-300 group feature-step-card">
                        <div class="flex items-center gap-5">
                            <span :class="panduanActive === 4 ? 'text-blue-300' : 'text-blue-400'" class="text-xl font-bold w-8 text-right transition-colors">04</span>
                            <span :class="panduanActive === 4 ? 'text-white' : 'text-slate-300'" class="font-semibold transition-colors">Tunggu Persetujuan</span>
                        </div>
                    </button>
                </div>

                <!-- Step Details -->
                <div class="panel-detail-steps bg-gradient-to-br from-indigo-900/55 via-blue-900/40 to-purple-900/55 p-8 sm:p-10 rounded-[34px] border border-indigo-400/30 shadow-2xl shadow-indigo-950/50 min-h-[300px] flex flex-col justify-center relative overflow-hidden">
                    <div class="absolute -top-16 -right-16 w-48 h-48 bg-blue-500/25 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-16 -left-16 w-48 h-48 bg-purple-500/25 rounded-full blur-3xl pointer-events-none"></div>

                    <div x-show="panduanActive === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-blue-500/10 text-blue-400 flex items-center justify-center mb-6 border border-blue-500/20">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3">Masuk ke Akun</h3>
                        <p class="text-indigo-100/80 leading-relaxed text-base sm:text-lg">Login menggunakan akun siswa atau guru yang sudah terdaftar di sistem. Pastikan informasi login Anda aman dan tidak diberikan kepada orang lain.</p>
                    </div>

                    <div x-show="panduanActive === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center mb-6 border border-indigo-500/20">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3">Pilih Aset</h3>
                        <p class="text-indigo-100/80 leading-relaxed text-base sm:text-lg">Lihat katalog inventaris, periksa ketersediaan stok, dan pilih peralatan yang ingin dipinjam. Anda dapat menggunakan filter untuk mempercepat pencarian.</p>
                    </div>

                    <div x-show="panduanActive === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-purple-500/10 text-purple-400 flex items-center justify-center mb-6 border border-purple-500/20">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3">Isi Formulir</h3>
                        <p class="text-indigo-100/80 leading-relaxed text-base sm:text-lg">Lengkapi formulir peminjaman dengan memasukkan jumlah, tanggal pengembalian, serta tujuan penggunaan. Unggah foto kondisi awal aset untuk arsip.</p>
                    </div>

                    <div x-show="panduanActive === 4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-blue-500/10 text-blue-400 flex items-center justify-center mb-6 border border-blue-500/20">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3">Tunggu Persetujuan</h3>
                        <p class="text-indigo-100/80 leading-relaxed text-base sm:text-lg">Admin akan melakukan verifikasi atas pengajuan Anda. Notifikasi akan dikirimkan segera setelah status berubah agar Anda dapat mengambil aset tersebut.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Sistem / Tentang Sistem -->
    <section id="tentang" class="tab-section py-16 px-6 bg-gradient-to-b from-indigo-950/25 via-purple-950/20 to-blue-950/25" :class="activeTab === 'tentang' ? '' : 'mobile-hidden'">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-10 lg:gap-12 items-center">
            <div class="max-w-xl reveal-left keunggulan-text">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-purple-400 mb-2">Tentang Sistem</p>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-white mb-4">Keunggulan Sistem TELAS</h2>
                <p class="text-indigo-100/70 leading-relaxed mb-7">
                    TELAS dirancang khusus untuk kebutuhan inventaris sekolah. Semua proses peminjaman dan pengembalian aset tercatat rapi sehingga pengelolaan sarana prasarana lebih efisien.
                </p>
                <div class="tentang-cards space-y-4">
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-purple-500/15 text-purple-300 flex items-center justify-center flex-shrink-0 border border-purple-400/25">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white">Data Real-time &amp; Transparan</h3>
                            <p class="text-sm text-indigo-200/60">Stok dan status peminjaman selalu terbarui secara otomatis.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/15 text-blue-300 flex items-center justify-center flex-shrink-0 border border-blue-400/25">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white">Proses Cepat &amp; Efisien</h3>
                            <p class="text-sm text-indigo-200/60">Pengajuan peminjaman digital tanpa dokumen fisik.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/15 text-indigo-300 flex items-center justify-center flex-shrink-0 border border-indigo-400/25">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white">Riwayat &amp; Bukti Lengkap</h3>
                            <p class="text-sm text-indigo-200/60">Setiap peminjaman dilengkapi bukti foto kondisi awal dan pengembalian.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cta-panel p-8 rounded-[34px] bg-gradient-to-br from-blue-900/55 via-indigo-900/45 to-purple-900/55 border border-indigo-400/30 text-white shadow-2xl shadow-indigo-950/50 reveal-right">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-indigo-300 mb-3">Siap Memulai?</p>
                <h3 class="text-2xl sm:text-3xl font-black tracking-tight mb-3">Mulai Peminjaman Aset Sekolah</h3>
                <p class="text-indigo-100/70 text-sm leading-relaxed mb-6">Masuk ke sistem untuk mengajukan peminjaman dan memantau status pengajuan Anda.</p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-2xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white font-bold hover:brightness-110 transition">Masuk Sekarang</a>
                    <a href="#katalog" class="inline-flex items-center justify-center px-6 py-3.5 rounded-2xl bg-indigo-950/60 text-white font-bold border border-indigo-400/25 hover:bg-indigo-900/60 transition">Lihat Daftar Aset</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="tab-section bg-gradient-to-b from-[#080b22] to-purple-950/35 text-indigo-200/70 border-t border-indigo-500/10" :class="activeTab === 'tentang' ? '' : 'mobile-hidden'">
        <div class="max-w-7xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-8">
            <div class="reveal">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-500 via-indigo-500 to-purple-600 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div class="flex flex-col leading-tight">
                        <span class="text-lg font-black text-white">TELAS</span>
                        <span class="text-[10px] font-semibold text-indigo-300/60">Telkom Equipment Leading &amp; Asset System</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed">Sistem Informasi Peminjaman Aset Sekolah. Membantu pengelolaan inventaris dan peminjaman peralatan praktik secara digital.</p>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-3">Informasi Sekolah</h4>
                <p class="text-sm font-semibold text-indigo-100/90">SMK Telekomunikasi Tunas Harapan</p>
                <p class="text-sm mt-1">Program Keahlian Teknik Komputer &amp; Jaringan</p>
                <p class="text-sm mt-1">Sarana dan Prasarana Inventaris Sekolah</p>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-3">Navigasi</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#home" class="hover:text-purple-300 transition-colors">Beranda</a></li>
                    <li><a href="#tentang" class="hover:text-purple-300 transition-colors">Tentang Sistem</a></li>
                    <li><a href="#panduan" class="hover:text-purple-300 transition-colors">Panduan Peminjaman</a></li>
                    <li><a href="#katalog" class="hover:text-purple-300 transition-colors">Daftar Aset</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-purple-300 transition-colors">Login</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-indigo-500/10 py-4 px-6 text-center text-xs text-indigo-300/50">
            &copy; {{ date('Y') }} TELAS — SMK Telekomunikasi Tunas Harapan. All rights reserved.
        </div>
    </footer>

</body>
</html>
