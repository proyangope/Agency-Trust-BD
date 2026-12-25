<style>
    /* AgencyTrust BD — Lightweight Modern SaaS Motion System */
    header.site-sticky-header {
        view-transition-name: site-header;
    }

    @keyframes pageCrossFadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }

    @keyframes pageCrossFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes fadeSlideUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes toastSlideIn {
        from {
            opacity: 0;
            transform: translateX(20px) translateY(-6px);
        }
        to {
            opacity: 1;
            transform: translateX(0) translateY(0);
        }
    }

    @keyframes toastProgress {
        from { transform: scaleX(1); }
        to { transform: scaleX(0); }
    }

    @media (prefers-reduced-motion: no-preference) {
        @view-transition {
            navigation: auto;
        }

        ::view-transition-group(site-header) {
            z-index: 50;
        }

        ::view-transition-old(site-header),
        ::view-transition-new(site-header) {
            animation: none;
        }

        ::view-transition-old(root) {
            animation: pageCrossFadeOut 170ms cubic-bezier(0.4, 0, 1, 1) both;
        }

        ::view-transition-new(root) {
            animation: pageCrossFadeIn 240ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        /* Global Section & Auth Card Entrance (uses backwards fill so fixed modals stay viewport-anchored) */
        main.page-enter,
        .auth-card-enter {
            animation: fadeSlideUp 280ms cubic-bezier(0.16, 1, 0.3, 1) backwards;
        }

        /* Subtle Stagger for Dashboard, Stat, Directory & Queue Cards inside <main> (35ms step, capped at 6 items) */
        main .grid > :is(a, div, section, article):is(.rounded-2xl, .rounded-xl).border {
            animation: fadeSlideUp 280ms cubic-bezier(0.16, 1, 0.3, 1) backwards;
        }

        @supports (animation-delay: calc(sibling-index() * 0.1s)) {
            main .grid > :is(a, div, section, article):is(.rounded-2xl, .rounded-xl).border {
                animation-delay: calc(min(sibling-index() - 1, 5) * 35ms);
            }
        }

        @supports not (animation-delay: calc(sibling-index() * 0.1s)) {
            main .grid > :is(a, div, section, article):is(.rounded-2xl, .rounded-xl).border:nth-child(1) { animation-delay: 0ms; }
            main .grid > :is(a, div, section, article):is(.rounded-2xl, .rounded-xl).border:nth-child(2) { animation-delay: 35ms; }
            main .grid > :is(a, div, section, article):is(.rounded-2xl, .rounded-xl).border:nth-child(3) { animation-delay: 70ms; }
            main .grid > :is(a, div, section, article):is(.rounded-2xl, .rounded-xl).border:nth-child(4) { animation-delay: 105ms; }
            main .grid > :is(a, div, section, article):is(.rounded-2xl, .rounded-xl).border:nth-child(5) { animation-delay: 140ms; }
            main .grid > :is(a, div, section, article):is(.rounded-2xl, .rounded-xl).border:nth-child(n+6) { animation-delay: 175ms; }
        }

        /* Floating Toast Entrance */
        .toast-enter {
            animation: toastSlideIn 280ms cubic-bezier(0.16, 1, 0.3, 1) backwards;
        }

        .toast-progress-bar {
            transform-origin: left center;
            animation: toastProgress 4500ms linear forwards;
        }

        .toast-item:hover .toast-progress-bar,
        .toast-item:focus-within .toast-progress-bar {
            animation-play-state: paused;
        }
    }

    /* Tactile Micro-interactions: Hover Elevation for Interactive Cards/Panels */
    main a:is(.rounded-2xl, .rounded-xl).border,
    main :is(div, article, section):is(.rounded-2xl, .rounded-xl).border.hover\:shadow-md,
    main .grid > :is(div, article):is(.rounded-2xl, .rounded-xl).border:not(:has(input, select, textarea)) {
        transition: transform 200ms ease-out, box-shadow 200ms ease-out, border-color 200ms ease-out, background-color 150ms ease-out;
    }

    @media (hover: hover) and (prefers-reduced-motion: no-preference) {
        main a:is(.rounded-2xl, .rounded-xl).border:hover,
        main :is(div, article, section):is(.rounded-2xl, .rounded-xl).border.hover\:shadow-md:hover,
        main .grid > :is(div, article):is(.rounded-2xl, .rounded-xl).border:not(:has(input, select, textarea)):hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px -6px rgb(15 23 42 / 0.1), 0 4px 10px -4px rgb(15 23 42 / 0.06);
        }

        html.dark main a:is(.rounded-2xl, .rounded-xl).border:hover,
        html.dark main :is(div, article, section):is(.rounded-2xl, .rounded-xl).border.hover\:shadow-md:hover,
        html.dark main .grid > :is(div, article):is(.rounded-2xl, .rounded-xl).border:not(:has(input, select, textarea)):hover {
            box-shadow: 0 12px 26px -6px rgb(2 6 23 / 0.55), 0 4px 12px -4px rgb(2 6 23 / 0.35);
        }
    }

    /* Tactile Press Feedback for Primary Action & Submit Buttons */
    button[type="submit"],
    a[class*="bg-emerald-600"],
    a[class*="bg-slate-900"],
    a[class*="bg-rose-600"],
    button[class*="bg-emerald-600"],
    button[class*="bg-slate-900"],
    button[class*="bg-rose-600"] {
        transition: transform 140ms ease-out, background-color 150ms ease-out, box-shadow 150ms ease-out, opacity 150ms ease-out;
    }

    @media (prefers-reduced-motion: no-preference) {
        button[type="submit"]:active:not(:disabled),
        a[class*="bg-emerald-600"]:active,
        a[class*="bg-slate-900"]:active,
        a[class*="bg-rose-600"]:active,
        button[class*="bg-emerald-600"]:active:not(:disabled),
        button[class*="bg-slate-900"]:active:not(:disabled),
        button[class*="bg-rose-600"]:active:not(:disabled) {
            transform: scale(0.98);
        }
    }

    /* Reduced Motion Safety Fallback */
    @media (prefers-reduced-motion: reduce) {
        main.page-enter,
        .auth-card-enter,
        main .grid > :is(a, div, section, article):is(.rounded-2xl, .rounded-xl).border,
        .toast-enter {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }

        .toast-progress-bar {
            animation: none !important;
        }

        main a:is(.rounded-2xl, .rounded-xl).border,
        main :is(div, article, section):is(.rounded-2xl, .rounded-xl).border.hover\:shadow-md,
        main .grid > :is(div, article):is(.rounded-2xl, .rounded-xl).border:not(:has(input, select, textarea)),
        button[type="submit"],
        a[class*="bg-emerald-600"],
        a[class*="bg-slate-900"],
        a[class*="bg-rose-600"],
        button[class*="bg-emerald-600"],
        button[class*="bg-slate-900"],
        button[class*="bg-rose-600"] {
            transition-property: color, background-color, border-color, opacity !important;
            transform: none !important;
        }
    }
</style>
