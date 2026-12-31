/* Scroll choreography (GSAP + ScrollTrigger). Loaded on every page.
 *
 * Purely additive: markup and CSS are complete without it. Pinned layouts are
 * gated behind html.cd-motion, which is only set here, so no JS or
 * prefers-reduced-motion leaves a normal flowing page. Content already on
 * screen at load is never hidden, which protects LCP.
 *
 * Window effect adapted from INSTALANDING.AI (MIT), Corvane Capital page.
 */
(function () {
    'use strict';

    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    /* Below-fold videos: fetch and play only near the viewport. */
    var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if ('IntersectionObserver' in window && !still) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                var v = e.target;
                if (!e.isIntersecting) { v.pause(); return; }
                var s = v.querySelector('source[data-src]');
                if (s) { s.src = s.dataset.src; s.removeAttribute('data-src'); v.load(); }
                var p = v.play();
                if (p) { p.catch(function () { /* autoplay refused: poster stays */ }); }
            });
        }, { rootMargin: '200px' });
        $$('[data-lazy-video]').forEach(function (v) { io.observe(v); });
    }

    if (!window.gsap || !window.ScrollTrigger) { return; }
    gsap.registerPlugin(ScrollTrigger);

    var mm = gsap.matchMedia();
    var OK = '(prefers-reduced-motion: no-preference)';

    mm.add(OK, function () {
        document.documentElement.classList.add('cd-motion');

        /* ---- Window opens to full bleed ---- */
        $$('[data-window]').forEach(function (sec) {
            var media = sec.querySelector('.cd-window-media');
            var from = window.innerWidth < 768 ? 'inset(6% 5% 6% 5% round 14px)' : 'inset(4% 14% 14% 14% round 18px)';
            gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: { trigger: sec, start: 'top 75%', end: 'bottom bottom', scrub: 0.5 } })
                .fromTo(media, { clipPath: from }, { clipPath: 'inset(0% 0% 0% 0% round 0px)', duration: 0.6 }, 0)
                .fromTo(media.firstElementChild, { scale: 1.18 }, { scale: 1, duration: 1 }, 0)
                .fromTo(sec.querySelector('.cd-window-copy'), { y: 50, autoAlpha: 0 }, { y: 0, autoAlpha: 1, duration: 0.25 }, 0.45);
        });

        /* ---- Stat figures count up ---- */
        $$('.cd-stat-value').forEach(function (el) {
            var node = el.firstChild;
            var end = node && parseInt(node.nodeValue, 10);
            if (!end || el.getBoundingClientRect().top < window.innerHeight) { return; }
            var o = { n: 0 };
            gsap.to(o, {
                n: end, duration: 1.4, ease: 'power2.out',
                scrollTrigger: { trigger: el, start: 'top 90%', once: true },
                onUpdate: function () { node.nodeValue = Math.round(o.n); }
            });
        });

        /* ---- Rise-in for headings, copy and cards. Never forms: leads must not depend on an animation. ---- */
        var targets = $$([
            '.section-header', '.cd-service-group-title', '.cd-service-grid > *', '.cd-about-copy > *',
            '.cd-tab-nav', '.cd-accordion .accordion-item', '.about-timeline-item', '.how-we-do-left-content',
            '.how-we-do-card', '.cd-brief-answer > *', '.cd-brief-table tr', '.cd-alliance-card', '.cd-cert-badge',
            '.cd-svc-heading', '.cd-svc-deliverables-list li', '.cd-svc-process-item', '.cd-local-inner > *',
            '.cd-spotlight-grid > *', '.cd-enquiry-copy > *', '.cd-enquiry-bubble', '.cd-catalogue-card', '.cd-start-way', '.cd-ledger-card, .cd-fit-panel', '.cd-quote', '.cd-footer-top-grid > *', '.cd-footer-columns > *'
        ].join(',')).filter(function (el) {
            return el.getBoundingClientRect().top > window.innerHeight && !el.closest('[data-cd-reveal],[data-cd-stagger]');
        });
        // Cards carry their own CSS transform transition for hover; it would
        // fight the tween, so it is off until the tween clears itself.
        gsap.set(targets, { y: 34, autoAlpha: 0, transition: 'none' });
        // Not ScrollTrigger.batch: arriving part-way down (after sending the form)
        // left everything on screen hidden. The top margin also reveals what was
        // jumped over.
        var seen = new IntersectionObserver(function (entries) {
            var els = entries.filter(function (e) { return e.isIntersecting; }).map(function (e) { seen.unobserve(e.target); return e.target; });
            if (els.length) {
                gsap.to(els, { y: 0, autoAlpha: 1, duration: 0.8, ease: 'power3.out', stagger: Math.min(0.07, 0.5 / els.length), overwrite: true, clearProps: 'transform,opacity,visibility,transition' });
            }
        }, { rootMargin: '99999px 0px -10% 0px' });
        targets.forEach(function (el) { seen.observe(el); });
        // Keyboard users can reach a card before it has scrolled in.
        document.addEventListener('focusin', function (e) {
            var t = targets.filter(function (el) { return el.contains(e.target); });
            if (t.length) { gsap.killTweensOf(t); gsap.set(t, { clearProps: 'transform,opacity,visibility,transition' }); }
        });

        /* ---- Images wipe open ---- */
        $$('.cd-about-media img, .cd-svc-image-feature-media img').forEach(function (img) {
            if (img.getBoundingClientRect().top < window.innerHeight) { return; }
            gsap.fromTo(img, { clipPath: 'inset(0% 0% 100% 0%)', scale: 1.08 }, {
                clipPath: 'inset(0% 0% 0% 0%)', scale: 1, duration: 1.2, ease: 'power3.inOut', clearProps: 'clipPath,transform',
                scrollTrigger: { trigger: img.parentElement, start: 'top 80%', once: true }
            });
        });

        return function () { seen.disconnect(); document.documentElement.classList.remove('cd-motion'); };
    });

    /* ---- Desktop only: sideways markets and stacking service panels ---- */
    mm.add(OK + ' and (min-width: 992px) and (min-height: 620px)', function () {
        $$('[data-sideways]').forEach(function (sec) {
            var track = sec.querySelector('[data-sideways-track]');
            var travel = function () { return Math.max(0, track.scrollWidth - document.documentElement.clientWidth); };
            var size = function () { sec.style.height = (window.innerHeight + travel()) + 'px'; };
            sec.classList.add('is-sideways');
            size();
            ScrollTrigger.addEventListener('refreshInit', size);
            var tween = gsap.to(track, {
                x: function () { return -travel(); }, ease: 'none',
                scrollTrigger: { trigger: sec, start: 'top top', end: 'bottom bottom', scrub: 0.4, invalidateOnRefresh: true }
            });
            // Tabbing to an off-screen card scrolls the page to where it is visible.
            track.addEventListener('focusin', function (e) {
                var card = e.target.closest('.cd-market');
                sec.querySelector('.cd-markets-stage').scrollLeft = 0;
                if (!card || !e.target.matches(':focus-visible')) { return; }
                var st = tween.scrollTrigger;
                window.scrollTo(0, st.start + Math.min(travel(), Math.max(0, card.offsetLeft - 80)));
            });
            sec._cleanup = function () {
                ScrollTrigger.removeEventListener('refreshInit', size);
                sec.classList.remove('is-sideways');
                sec.style.height = '';
            };
        });

        $$('[data-stack] .cd-stack-card').forEach(function (card, i, all) {
            var next = all[i + 1];
            if (!next) { return; }
            gsap.to(card, {
                scale: 0.94, ease: 'none',
                scrollTrigger: { trigger: next, start: 'top bottom', end: 'top 110px', scrub: true }
            });
        });

        return function () { $$('[data-sideways]').forEach(function (s) { if (s._cleanup) { s._cleanup(); } }); };
    });

    /* Layout shifts (hero slider height, tabs, accordions, late images) move
       every trigger below them, so re-measure when the page height settles. */
    var lastH = 0, timer;
    if ('ResizeObserver' in window) {
        new ResizeObserver(function () {
            clearTimeout(timer);
            timer = setTimeout(function () {
                var h = document.documentElement.scrollHeight;
                if (Math.abs(h - lastH) > 4) { lastH = h; ScrollTrigger.refresh(); }
            }, 250);
        }).observe(document.body);
    }
}());
