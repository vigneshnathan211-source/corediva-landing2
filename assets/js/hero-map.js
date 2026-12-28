/**
 * Moving background for the hero: a dotted world map with light travelling
 * from the India team to each of the seven markets. On a country page that
 * country's route is the bright one.
 *
 * Decoration only, so it starts after the page has loaded, stops while the
 * hero is off screen, and is a still picture under reduced motion.
 */
(function () {
    'use strict';

    var hero = document.querySelector('.cd-hero, .cd-global-hero');
    if (!hero) { return; }

    // assets/imgs/map.svg as a grid: 130 rows of 72 bits, first digit = half-column offset.
    var ROWS = '1000000080000000000,0000006380000000000,100003ffe11c0000000,000003ffc3841800000,10002f7f83001800000,00007d3fc0010e00000,1000d83f80021e18000,0000af1f80023f08000,1001de1f0004ff48000,0000ff1f8002ffec000,10c5d71f0183ffff000,00fffd9f01e3fffff80,13fffbbc03effffff80,03fff99801fffffffe0,17fff33183fffffffe0,03ffe118837ffffffc0,17ffc03006fffffffc0,0fffc410077fffffcc0,1fff840006ffffffd00,0e7fc600037fffff800,1c7f8600027fffff100,087fc700107fffff080,107fcf0020fffffe180,007fef0010ffffff080,107fef0035fffffe480,007fef8037ffffffc00,107fff001fffffffc00,007fff000fffffffe00,107ffd001fffffffc00,007ffe801fffffffc00,107ffc001ffdffffe00,007ffe000fe6ffffc00,107ffc001fcdffff800,007ff8000ec4ffffd00,10fff00032c5ffff900,00fff0003846ffff900,10ffe00070d4ffff000,00ffe000313e7fff800,10ffe00060bcfffc000,00ffe000313e7ffe100,10ffc000043efffe900,00ffe0000c0fffff500,10ffc0003c0ffffe200,007fc0003c0fffff200,10ff80007c0ffffe400,007f80003e5fffff000,10ff80007fffffff000,007c80003ffeffff000,10f800007feeffff000,007880007feeffff000,10700000ffee7fff000,00780000fff74fff000,10300000ffee1fff000,00180000fff7cfff800,10318001fff78ffe000,00184000fff3c7bc000,10304001fff7873c000,001a2000fffb8738000,101c0000fff78638000,000e0000fffb8718000,10060001fffb0638800,00030000fffb020c000,10020001fffa061c800,,10020000fffc061c400,,00012000ffff0204000,10016000ffff0200400,0000f8007fff0300800,1000f800fffe0010400,00007c007fff0100a00,1000f80067fe0001000,00007e0007fe0018800,10007e0003fe0011000,00007e0003fe0009a00,1000fe0003fc0013600,00007f0003fc000bc00,1000fe0003fc000b200,0000ff0003fc000d580,1000ff0003f8000bb40,0000ffe003f800055e0,1000ffc003f800008e8,0000ffe001f8000407c,1000ffe001f80002070,00007fe001f80001470,1000ffe001f80000c50,00007fe001f80000000,1000ffc001f80000000,00007fe001f80000080,10007fc001f80000100,00003fc001f900001a0,10007fc003f80000300,00003fc001f900003a0,10003fc003fa00007c0,00001fc001fb00007e0,10001fc003f20000fc0,00001fc001f200007e0,10001fc001f20000fe0,0000000001f20000ff0,10001f8001f20003fe0,10003f0003e40003fe0,00001f0001e00000000,10003e0001e00003fe0,00001f0001e00003ff0,10003f0001e00003fe0,00001f0000e00003fe0,10003e0001c00003fe0,00001f0000c00003fe0,10003e00018000023c0,00001e00008000021c0,10003c00000000003c0,00001c00000000001c1,10003c0000000000180,00001e0000000000081,10003c0000000000002,0000180000000000000,1000180000000000004,0000180000000000006,1000180000000000104,000018000000000000c,1000180000000000018,0000180000000000000,1000180000000000000,0000180000000000000,1000180000000000000,0000080000000000000,1000180000000000000,00000c0000000000000,1000080000000000000,0000040000000000000,1000040000000000000'.split(',');
    // Percent positions, from map_projection() in includes/functions.php.
    var HQ = [71.86, 52.81];
    var MARKETS = {
        'en-sg': [78.84, 59.1], 'en-ae': [65.35, 43.2], 'en-us': [22.85, 39.82],
        'en-gb': [49.96, 25.66], 'en-au': [92, 82.58], 'en-my': [78.25, 57.91]
    };
    var RATIO = 663 / 345;
    var FRAME = 1000 / 30;

    var still  = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var home   = MARKETS[document.documentElement.lang];
    var canvas = document.createElement('canvas');
    var ctx    = canvas.getContext('2d');
    var base   = document.createElement('canvas');
    var dots   = [];
    var routes = [];
    var w, h, mapW, mapH, left, top, size, hq, hqReach;
    var raf = 0, last = 0, clock = 0, visible = true;

    canvas.className = 'cd-hero-map';
    canvas.setAttribute('aria-hidden', 'true');

    ROWS.forEach(function (row, r) {
        if (!row) { return; }
        var odd = +row[0];
        row.slice(1).split('').forEach(function (hex, i) {
            var bits = parseInt(hex, 16);
            for (var b = 0; b < 4; b++) {
                if (bits & (8 >> b)) { dots.push({ u: (1.1 + (2 * (i * 4 + b) + odd) * 4.638) / 663, v: (1 + r * 2.638) / 345 }); }
            }
        });
    });

    function at(p) { return [left + mapW * p[0] / 100, top + mapH * p[1] / 100]; }

    function layout() {
        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        w = hero.clientWidth;
        h = hero.clientHeight;
        [canvas, base].forEach(function (c) { c.width = w * dpr; c.height = h * dpr; });
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        // Wide screens show the whole world. Phones zoom in on the India side.
        mapW = Math.max(w, 760);
        mapH = mapW / RATIO;
        left = w < 760 ? Math.max(w - mapW, w / 2 - mapW * 0.66) : 0;
        // Beside the enquiry form, India sits in the gap so the routes start in view.
        var form = hero.querySelector('.cd-hero-right');
        if (form && form.offsetLeft > w * 0.4) {
            mapW *= 1.1;
            mapH = mapW / RATIO;
            left = form.getBoundingClientRect().left - 34 - mapW * HQ[0] / 100;
        }
        top  = Math.min(0, (Math.min(h, 900) - mapH) / 2);
        size = Math.max(1.6, mapW / 663 * 1.05);
        hq   = at(HQ);
        hqReach = Math.max(w * 0.8, 500);

        var b = base.getContext('2d');
        b.setTransform(dpr, 0, 0, dpr, 0, 0);
        b.fillStyle = 'rgba(19, 81, 216, .17)';
        dots.forEach(function (d) {
            d.x = left + d.u * mapW;
            d.y = top + d.v * mapH;
            d.far = Math.hypot(d.x - hq[0], d.y - hq[1]);
            b.beginPath();
            b.arc(d.x, d.y, size / 2, 0, 6.3);
            b.fill();
        });

        routes = Object.keys(MARKETS).map(function (key, i) {
            var end = at(MARKETS[key]);
            var gap = Math.hypot(end[0] - hq[0], end[1] - hq[1]);
            return {
                end: end,
                bend: [(hq[0] + end[0]) / 2, (hq[1] + end[1]) / 2 - gap * 0.32],
                main: MARKETS[key] === home,
                delay: i * 0.9
            };
        });
    }

    function along(r, t) {
        var a = (1 - t) * (1 - t), b = 2 * t * (1 - t), c = t * t;
        return [a * hq[0] + b * r.bend[0] + c * r.end[0], a * hq[1] + b * r.bend[1] + c * r.end[1]];
    }

    function disc(p, radius, alpha) {
        ctx.fillStyle = 'rgba(19, 81, 216, ' + alpha + ')';
        ctx.beginPath();
        ctx.arc(p[0], p[1], radius, 0, 6.3);
        ctx.fill();
    }

    function draw() {
        ctx.clearRect(0, 0, w, h);
        ctx.drawImage(base, 0, 0, w, h);

        // A slow wave out from India lifts the dots it passes over.
        if (!still) {
            var wave = (clock % 7) / 7;
            var front = wave * hqReach;
            ctx.fillStyle = 'rgb(19, 81, 216)';
            dots.forEach(function (d) {
                var near = 1 - Math.abs(d.far - front) / 70;
                if (near <= 0) { return; }
                ctx.globalAlpha = near * 0.42 * (1 - wave);
                ctx.beginPath();
                ctx.arc(d.x, d.y, size * (0.5 + near * 0.35), 0, 6.3);
                ctx.fill();
            });
            ctx.globalAlpha = 1;
        }

        routes.forEach(function (r) {
            ctx.strokeStyle = 'rgba(19, 81, 216, ' + (r.main ? 0.45 : 0.16) + ')';
            ctx.lineWidth = r.main ? 1.6 : 1;
            ctx.beginPath();
            ctx.moveTo(hq[0], hq[1]);
            ctx.quadraticCurveTo(r.bend[0], r.bend[1], r.end[0], r.end[1]);
            ctx.stroke();
            disc(r.end, r.main ? 4 : 3, r.main ? 0.9 : 0.5);
            if (still) { return; }

            // 3.2s out, a short ring on arrival, then rest until the 5.4s loop ends.
            var t = (clock + r.delay) % 5.4;
            if (t < 3.2) {
                var head = 1 - Math.pow(1 - t / 3.2, 2);
                for (var i = 0; i < 14; i++) {
                    var p = head - i * 0.014;
                    if (p > 0) { disc(along(r, p), 2.6 - i * 0.13, (r.main ? 0.95 : 0.6) * (1 - i / 14)); }
                }
            } else if (t < 4.6) {
                var k = (t - 3.2) / 1.4;
                ctx.strokeStyle = 'rgba(19, 81, 216, ' + 0.5 * (1 - k) + ')';
                ctx.lineWidth = 1.4;
                ctx.beginPath();
                ctx.arc(r.end[0], r.end[1], 4 + k * 20, 0, 6.3);
                ctx.stroke();
            }
        });

        disc(hq, 10, 0.14);
        disc(hq, 4.5, 1);
    }

    function tick(now) {
        raf = requestAnimationFrame(tick);
        if (now - last < FRAME) { return; }
        clock += Math.min(now - last, 100) / 1000;
        last = now;
        draw();
    }

    function sync() {
        cancelAnimationFrame(raf);
        raf = 0;
        if (visible && !document.hidden && !still) { raf = requestAnimationFrame(tick); }
    }

    function start() {
        hero.insertBefore(canvas, hero.firstChild);
        layout();
        draw();
        requestAnimationFrame(function () { canvas.classList.add('is-on'); });
        new ResizeObserver(function () {
            if (hero.clientWidth !== w || Math.abs(hero.clientHeight - h) > 1) { layout(); draw(); }
        }).observe(hero);
        new IntersectionObserver(function (e) { visible = e[0].isIntersecting; sync(); }).observe(hero);
        document.addEventListener('visibilitychange', sync);
    }

    function whenIdle() { (window.requestIdleCallback || setTimeout)(start); }
    if (document.readyState === 'complete') { whenIdle(); } else { window.addEventListener('load', whenIdle); }
})();
