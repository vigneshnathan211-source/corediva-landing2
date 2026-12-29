/* Corediva site scripts. Loaded after the Synck theme bundle. */
(function () {
    'use strict';

    var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var mobileQuery    = window.matchMedia('(max-width: 991px)');

    /* ---------------- Email links (see email_attrs() in functions.php) ---------------- */

    document.querySelectorAll('[data-cd-mail]').forEach(function (link) {
        var address = atob(link.getAttribute('data-cd-mail'));
        link.href = 'mailto:' + address;
        link.querySelector('.cd-mail').textContent = address;
    });

    /* ---------------- Partner marquee: second copy, so the loop has no gap ---------------- */

    document.querySelectorAll('[data-marquee]').forEach(function (track) {
        Array.prototype.slice.call(track.children).forEach(function (item) {
            var copy = item.cloneNode(true);
            var link = copy.querySelector('a');
            copy.setAttribute('aria-hidden', 'true');
            if (link) { link.tabIndex = -1; }
            track.appendChild(copy);
        });
    });

    /* ---------------- Hero slider ---------------- */

    var heroEl = document.querySelector('.cd-hero-swiper');
    if (heroEl && typeof Swiper !== 'undefined') {
        var multiple = heroEl.querySelectorAll('.swiper-slide').length > 1;

        new Swiper(heroEl, {
            loop: multiple,
            speed: 700,
            autoHeight: true,

            // An auto-advancing carousel is exactly the kind of motion that
            // reduced-motion users ask to be spared, so drop it entirely
            // rather than merely slowing it down.
            autoplay: (multiple && !prefersReduced) && {
                delay: 6500,

                // Both of these default to fighting the user on a hero this
                // large. pauseOnMouseEnter would stall the carousel whenever
                // the cursor merely rests in the top half of the page, which
                // is most of the time on desktop, and disableOnInteraction
                // would kill autoplay permanently after a single click on a
                // pagination bar. Neither reads as intentional; both read as
                // broken.
                pauseOnMouseEnter: false,
                disableOnInteraction: false
            },

            pagination: {
                el: '.cd-hero-pagination',
                clickable: true
            },
            a11y: {
                enabled: true,
                prevSlideMessage: 'Previous slide',
                nextSlideMessage: 'Next slide'
            }
        });
    }

    /* ---------------- Navigation ---------------- */

    var nav       = document.getElementById('cd-primary-nav');
    var menuBtn   = document.querySelector('.cd-menu-toggle');
    var toggles   = Array.prototype.slice.call(document.querySelectorAll('.cd-panel-toggle'));

    function closeAllPanels(except) {
        toggles.forEach(function (t) {
            if (t !== except) { t.setAttribute('aria-expanded', 'false'); }
        });
    }

    // On desktop the panels open on mouse hover, and the button toggles them for
    // click, touch and keyboard. On mobile they behave as accordions.
    var hoverTimer = null;
    var hoverOpenedAt = 0;

    toggles.forEach(function (toggle) {
        var item = toggle.closest('.cd-has-panel');

        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            clearTimeout(hoverTimer);
            var open = toggle.getAttribute('aria-expanded') === 'true';
            // Hover has only just opened it: this click meant "open" too.
            if (open && Date.now() - hoverOpenedAt < 400) { return; }
            closeAllPanels(toggle);
            toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
        });

        item.addEventListener('pointerenter', function (e) {
            if (e.pointerType !== 'mouse' || mobileQuery.matches) { return; }
            clearTimeout(hoverTimer);
            if (toggle.getAttribute('aria-expanded') === 'true') { return; }
            // The short wait stops a panel flashing open as the mouse passes by.
            hoverTimer = setTimeout(function () {
                closeAllPanels(toggle);
                toggle.setAttribute('aria-expanded', 'true');
                hoverOpenedAt = Date.now();
            }, 80);
        });

        item.addEventListener('pointerleave', function (e) {
            if (e.pointerType !== 'mouse' || mobileQuery.matches) { return; }
            clearTimeout(hoverTimer);
            // Long enough to cross the gap between the menu bar and the panel.
            hoverTimer = setTimeout(function () { closeAllPanels(null); }, 220);
        });

        item.addEventListener('focusout', function (e) {
            if (!mobileQuery.matches && e.relatedTarget && !item.contains(e.relatedTarget)) {
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    });

    if (menuBtn && nav) {
        menuBtn.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            menuBtn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
            if (!open) { closeAllPanels(null); }
        });
    }

    // Click outside closes any open panel (desktop) or the whole menu (mobile).
    document.addEventListener('click', function (e) {
        if (nav && !nav.contains(e.target) && (!menuBtn || !menuBtn.contains(e.target))) {
            closeAllPanels(null);
            if (mobileQuery.matches && nav.classList.contains('is-open')) {
                nav.classList.remove('is-open');
                if (menuBtn) {
                    menuBtn.setAttribute('aria-expanded', 'false');
                    menuBtn.setAttribute('aria-label', 'Open menu');
                }
            }
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') { return; }
        clearTimeout(hoverTimer);
        toggles.forEach(function (t) {
            // Don't strand keyboard focus inside a panel that is about to hide.
            if (t.getAttribute('aria-expanded') === 'true' && t.nextElementSibling.contains(document.activeElement)) { t.focus(); }
        });
        closeAllPanels(null);
    });

    // Reset state when crossing the mobile breakpoint, so a menu left open on
    // one layout doesn't leak into the other.
    mobileQuery.addEventListener('change', function () {
        closeAllPanels(null);
        if (nav) { nav.classList.remove('is-open'); }
        if (menuBtn) {
            menuBtn.setAttribute('aria-expanded', 'false');
            menuBtn.setAttribute('aria-label', 'Open menu');
        }
    });

    /* ---------------- Country switcher ---------------- */

    var countrySwitch = document.querySelector('.cd-country-switch');
    var countryToggle = document.getElementById('country-switcher');

    if (countrySwitch && countryToggle) {
        countryToggle.addEventListener('click', function (e) {
            e.preventDefault();
            var open = countrySwitch.classList.toggle('is-open');
            countryToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });

        document.addEventListener('click', function (e) {
            if (!countrySwitch.contains(e.target)) {
                countrySwitch.classList.remove('is-open');
                countryToggle.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                countrySwitch.classList.remove('is-open');
                countryToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ---------------- Sticky header glass state + back-to-top ---------------- */

    var cdHeader   = document.querySelector('.cd-header');
    var backToTop  = document.querySelector('.cd-back-to-top');
    var scrollTick = false;

    var onScroll = function () {
        var y = window.scrollY;

        if (cdHeader) {
            cdHeader.classList.toggle('is-scrolled', y > 8);
        }

        if (backToTop) {
            backToTop.classList.toggle('is-visible', y > 400);

            // Ring around the button fills as a scroll progress indicator,
            // so it doubles as "how far down the page am I" at a glance.
            var docHeight = document.documentElement.scrollHeight - window.innerHeight;
            var pct = docHeight > 0 ? Math.min(100, (y / docHeight) * 100) : 0;
            backToTop.style.setProperty('--cd-scroll-progress', pct.toFixed(1));
        }

        scrollTick = false;
    };

    var queueScroll = function () {
        if (!scrollTick) {
            scrollTick = true;
            window.requestAnimationFrame(onScroll);
        }
    };

    if (cdHeader || backToTop) {
        onScroll();
        window.addEventListener('scroll', queueScroll, { passive: true });
        window.addEventListener('resize', queueScroll, { passive: true });
    }

    if (backToTop) {
        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
        });
    }

    /* ---------------- Scroll reveal (skeleton swap + stagger fade-in) ---------------- */

    var revealGrids = Array.prototype.slice.call(
        document.querySelectorAll('[data-cd-reveal], [data-cd-stagger]')
    );

    if (revealGrids.length && !prefersReduced) {
        // [data-cd-reveal] grids swap a skeleton placeholder for real
        // content via .cd-loading (see the Expertise section). Everything
        // else -- [data-cd-stagger] -- just needs .is-revealed added once,
        // permanently, to run its CSS stagger transition.
        var triggerReveal = function (grid) {
            if (grid.dataset.revealed) { return; }
            grid.dataset.revealed = 'true';
            if (grid.hasAttribute('data-cd-reveal')) {
                grid.classList.add('cd-loading');
                window.setTimeout(function () {
                    grid.classList.remove('cd-loading');
                }, 600);
            } else {
                grid.classList.add('is-revealed');
            }
        };

        if ('IntersectionObserver' in window) {
            var revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) { return; }
                    observer.unobserve(entry.target);
                    triggerReveal(entry.target);
                });
            }, { threshold: 0.2 });

            revealGrids.forEach(function (grid) { revealObserver.observe(grid); });
        }

        // Belt and suspenders: some layouts (body as the scrolling element
        // rather than the viewport -- this theme's body {overflow-x:hidden}
        // is exactly that trigger) have been seen to leave a default-root
        // IntersectionObserver never re-firing on scroll. A throttled
        // scroll/resize check against getBoundingClientRect catches those
        // cases too; triggerReveal's dataset guard stops either path from
        // firing twice.
        var revealCheckQueued = false;
        var checkRevealGrids = function () {
            revealCheckQueued = false;
            var viewportHeight = window.innerHeight;
            revealGrids.forEach(function (grid) {
                if (grid.dataset.revealed) { return; }
                var rect = grid.getBoundingClientRect();
                if (rect.top < viewportHeight * 0.8 && rect.bottom > 0) {
                    triggerReveal(grid);
                }
            });
        };
        var queueRevealCheck = function () {
            if (revealCheckQueued) { return; }
            revealCheckQueued = true;
            window.requestAnimationFrame(checkRevealGrids);
        };

        window.addEventListener('scroll', queueRevealCheck, { passive: true });
        window.addEventListener('resize', queueRevealCheck);
        checkRevealGrids();
    }

    /* ---------------- In-page anchors ---------------- */

    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var id = link.getAttribute('href');
            if (id === '#' || id.length < 2) { return; }
            var target = document.querySelector(id);
            if (!target) { return; }
            e.preventDefault();
            target.scrollIntoView({
                behavior: prefersReduced ? 'auto' : 'smooth',
                block: 'start'
            });
            history.replaceState(null, '', id);

            // Close the mobile menu after navigating to a section.
            if (nav && nav.classList.contains('is-open')) {
                nav.classList.remove('is-open');
                closeAllPanels(null);
                if (menuBtn) { menuBtn.setAttribute('aria-expanded', 'false'); }
            }
        });
    });

    /* ---------------- Form feedback ---------------- */

    var alertEl = document.querySelector('.lead-form-wrap .alert');
    if (alertEl) {
        // The page height still changes while it loads, so go there again once it has settled.
        var showAlert = function () { alertEl.scrollIntoView({ behavior: 'instant', block: 'center' }); };
        showAlert();
        window.addEventListener('load', function () { showAlert(); setTimeout(showAlert, 500); });
    }

    /* ---------------- Enquiry section: the chat repeats the choice ---------------- */

    var ask = document.querySelector('[data-cd-ask]');
    var interest = document.querySelector('.cd-enquiry select[name="service_interest"]');
    if (ask && interest) {
        var askDefault = ask.textContent;
        var showAsk = function () {
            var bubble = ask.parentElement;
            ask.textContent = interest.value ? "I'd like a quote for " + interest.value + '.' : askDefault;
            bubble.classList.remove('is-new');
            void bubble.offsetWidth; // restart the animation
            bubble.classList.add('is-new');
        };
        interest.addEventListener('change', showAsk);
        if (interest.value) { showAsk(); }
    }

    /* ---------------- Country-presence map (contact pages) ----------------
       Pins and list items share data-map-code/lat/lng; clicking either
       activates both, redraws the HQ -> selected-market line, and swaps the
       keyless Google Maps embed to that market's coordinates. */

    var presenceTriggers = Array.prototype.slice.call(
        document.querySelectorAll('.cd-presence-item, .cd-presence-pin')
    );
    var presenceFrame = document.getElementById('cd-presence-iframe');
    var presenceLine  = document.getElementById('cd-presence-line');
    var presenceLines = document.querySelector('.cd-presence-lines');
    var presenceHqPin = document.querySelector('.cd-presence-pin-hq');

    if (presenceTriggers.length && presenceFrame) {
        var setActivePresence = function (code, updateFrame) {
            presenceTriggers.forEach(function (el) {
                var active = el.getAttribute('data-map-code') === code;
                el.classList.toggle('is-active', active);
                el.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            var activePin = document.querySelector('.cd-presence-pin[data-map-code="' + code + '"]');
            if (activePin && presenceHqPin && presenceLine && presenceLines) {
                presenceLine.setAttribute('x1', presenceHqPin.getAttribute('data-map-x'));
                presenceLine.setAttribute('y1', presenceHqPin.getAttribute('data-map-y'));
                presenceLine.setAttribute('x2', activePin.getAttribute('data-map-x'));
                presenceLine.setAttribute('y2', activePin.getAttribute('data-map-y'));
                presenceLines.classList.toggle('is-connected', activePin !== presenceHqPin);
            }

            if (updateFrame) {
                var source = activePin
                    || document.querySelector('.cd-presence-item[data-map-code="' + code + '"]');
                var lat = source && source.getAttribute('data-map-lat');
                var lng = source && source.getAttribute('data-map-lng');
                if (lat && lng) {
                    presenceFrame.src = 'https://www.google.com/maps?q=' + lat + ',' + lng + '&z=11&output=embed';
                }
            }
        };

        presenceTriggers.forEach(function (el) {
            el.addEventListener('click', function () {
                setActivePresence(el.getAttribute('data-map-code'), true);
            });
        });

        var initialPresence = document.querySelector('.cd-presence-item.is-active');
        if (initialPresence) {
            setActivePresence(initialPresence.getAttribute('data-map-code'), false);
        }
    }

    /* "Where to start" panels on the global home: one open at a time. */
    var start = document.querySelector('[data-start]');
    if (start) {
        start.classList.add('is-live');
        start.addEventListener('click', function (e) {
            var button = e.target.closest('h3 button');
            if (!button) { return; }
            var top = button.getBoundingClientRect().top;
            start.querySelectorAll('h3 button').forEach(function (b) {
                b.setAttribute('aria-expanded', String(b === button));
                b.closest('.cd-start-way').classList.toggle('is-open', b === button);
            });
            // Stacked layout: the panel closing above must not carry the tapped one off screen.
            if (window.innerWidth < 1200) {
                window.scrollBy({ top: button.getBoundingClientRect().top - top, behavior: 'instant' });
            }
        });
    }
}());
