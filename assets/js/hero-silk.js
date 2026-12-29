/**
 * Moving background for the hero: slow folds of blue light, drawn on the
 * graphics card. The CSS gradient under it is the first paint and the
 * fallback, so nothing waits for this file.
 *
 * Decoration only: it starts after the page has loaded, stops while the hero
 * is off screen, and is a single still picture under reduced motion.
 */
(function () {
    'use strict';

    var hero = document.querySelector('.cd-hero, .cd-global-hero, .cd-hero-blue');
    if (!hero) { return; }

    var canvas = document.createElement('canvas');
    var gl = canvas.getContext('webgl', { antialias: false, alpha: false, powerPreference: 'low-power' });
    if (!gl) { return; }

    var FRAGMENT = [
        'precision highp float;',
        'uniform vec2 size; uniform vec2 light; uniform float time; uniform float centred; uniform float narrow;',

        // Height of the cloth: each pass bends the next, which makes the folds.
        'float cloth(vec2 p) {',
        '  float t = time * .34;',
        '  p = mat2(.82, -.57, .57, .82) * p;',
        '  for (float i = 1.; i < 5.; i++) {',
        '    p.x += .62 / i * sin(i * 1.35 * p.y + t + i * 1.7);',
        '    p.y += .48 / i * cos(i * 1.15 * p.x - t * .8 + i * 2.3);',
        '  }',
        '  return .5 + .5 * sin(p.x * 1.5 + p.y * 1.1);',
        '}',

        'void main() {',
        '  vec2 uv = gl_FragCoord.xy / size;',
        '  vec2 p = (gl_FragCoord.xy - .5 * size) / min(size.y, 900.) * 1.7;',
        '  float h = cloth(p);',
        '  vec2 e = vec2(.012, 0.);',
        '  vec3 n = normalize(vec3(h - cloth(p + e.xy), h - cloth(p + e.yx), .03));',
        '  vec3 l = normalize(vec3(light.x * 1.2 - .5, light.y * .9 + .55, .75));',
        '  float lit = max(dot(n, l), 0.);',
        '  float shine = pow(max(dot(n, normalize(l + vec3(0., 0., 1.))), 0.), 26.);',

        '  vec3 deep = vec3(.012, .045, .165);',
        '  vec3 brand = vec3(.075, .318, .847);',
        '  vec3 pale = vec3(.56, .76, 1.);',
        '  vec3 c = mix(deep, brand, lit * (.35 + .65 * h));',
        '  c += pale * shine * .5 * (.3 + h);',

        // Keep the cloth dark and calm where the words are.
        '  vec2 q = centred > .5 ? (uv - vec2(.5, .52)) * vec2(1.75, 1.35) : (uv - vec2(.24, .5)) * vec2(1.55, 1.05);',
        '  float words = 1. - smoothstep(.22, .78, length(q));',
        '  words = max(words, narrow * .72);',
        '  c = mix(c, deep + c * .2, words * .84);',

        // One level of noise hides banding in the dark blues.
        '  c += (fract(sin(dot(gl_FragCoord.xy, vec2(12.9898, 78.233))) * 43758.5453) - .5) / 160.;',
        '  gl_FragColor = vec4(c, 1.);',
        '}'
    ].join('\n');

    function shader(type, source) {
        var s = gl.createShader(type);
        gl.shaderSource(s, source);
        gl.compileShader(s);
        return s;
    }

    var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var at = {};
    var raf = 0, last = 0, clock = 9, visible = true;
    var aim = [0, 0], light = [0, 0];

    function setup() {
        var program = gl.createProgram();
        gl.attachShader(program, shader(gl.VERTEX_SHADER, 'attribute vec2 a; void main() { gl_Position = vec4(a, 0., 1.); }'));
        gl.attachShader(program, shader(gl.FRAGMENT_SHADER, FRAGMENT));
        gl.linkProgram(program);
        if (!gl.getProgramParameter(program, gl.LINK_STATUS)) { return false; }
        gl.useProgram(program);
        gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
        gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
        var corner = gl.getAttribLocation(program, 'a');
        gl.enableVertexAttribArray(corner);
        gl.vertexAttribPointer(corner, 2, gl.FLOAT, false, 0, 0);
        ['size', 'light', 'time', 'centred', 'narrow'].forEach(function (n) { at[n] = gl.getUniformLocation(program, n); });
        return true;
    }

    // The folds are soft, so two thirds of the pixels look the same and cost less than half.
    function layout() {
        canvas.width = Math.ceil(hero.clientWidth * 0.66);
        canvas.height = Math.ceil(hero.clientHeight * 0.66);
        gl.viewport(0, 0, canvas.width, canvas.height);
    }

    function draw() {
        gl.uniform2f(at.size, canvas.width, canvas.height);
        gl.uniform2f(at.light, light[0], light[1]);
        gl.uniform1f(at.time, clock);
        // Words sit in the middle on the global page and on phones, on the left beside the form.
        var narrow = hero.clientWidth < 992;
        gl.uniform1f(at.centred, narrow || !hero.classList.contains('cd-hero') ? 1 : 0);
        gl.uniform1f(at.narrow, narrow ? 1 : 0);
        gl.drawArrays(gl.TRIANGLES, 0, 3);
    }

    function tick(now) {
        raf = requestAnimationFrame(tick);
        if (now - last < 30) { return; }
        clock += Math.min(now - last, 100) / 1000;
        last = now;
        light[0] += (aim[0] - light[0]) * 0.05;
        light[1] += (aim[1] - light[1]) * 0.05;
        draw();
    }

    function sync() {
        cancelAnimationFrame(raf);
        if (visible && !document.hidden && !still) { raf = requestAnimationFrame(tick); }
    }

    function start() {
        if (!setup()) { return; }
        canvas.className = 'cd-hero-silk';
        canvas.setAttribute('aria-hidden', 'true');
        hero.insertBefore(canvas, hero.firstChild);
        layout();
        draw();
        requestAnimationFrame(function () { canvas.classList.add('is-on'); });

        new ResizeObserver(function () { layout(); draw(); }).observe(hero);
        new IntersectionObserver(function (e) { visible = e[0].isIntersecting; sync(); }).observe(hero);
        document.addEventListener('visibilitychange', sync);
        // The light follows the mouse a little.
        hero.addEventListener('pointermove', function (e) {
            if (e.pointerType !== 'mouse') { return; }
            var r = hero.getBoundingClientRect();
            aim = [(e.clientX - r.left) / r.width - 0.5, 0.5 - (e.clientY - r.top) / r.height];
        });
        canvas.addEventListener('webglcontextlost', function () { still = true; sync(); canvas.remove(); });
    }

    function whenIdle() { (window.requestIdleCallback || setTimeout)(start); }
    if (document.readyState === 'complete') { whenIdle(); } else { window.addEventListener('load', whenIdle); }
})();
