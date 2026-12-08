/* Front-end interactions: scroll progress, back-to-top, reveal, counters,
   testimonials carousel, project filter/search. Vanilla + Swiper (already loaded). */
(function () {
    'use strict';

    function ready(fn) {
        if (document.readyState !== 'loading') fn();
        else document.addEventListener('DOMContentLoaded', fn);
    }

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    ready(function () {
        injectStyles();
        setupScrollProgressAndTop();
        setupReveal();
        setupCounters();
        setupTestimonialsSwiper();
        setupProjectFilter();
        setupPixelCta();
    });

    function injectStyles() {
        var css = [
            '#sp-bar{position:fixed;top:0;left:0;height:3px;width:0;background:#FEA201;z-index:9999;transition:width .1s linear;pointer-events:none}',
            '#to-top{position:fixed;right:18px;bottom:18px;z-index:9998;width:44px;height:44px;display:flex;align-items:center;justify-content:center;border:2px solid currentColor;background:transparent;font-weight:900;font-size:18px;cursor:pointer;opacity:0;pointer-events:none;transition:opacity .25s,transform .25s;transform:translateY(12px)}',
            '#to-top.show{opacity:1;pointer-events:auto;transform:none}',
            '.pf-chip{border:2px solid currentColor;padding:.45rem .85rem;font-size:.7rem;font-weight:900;text-transform:uppercase;letter-spacing:.08em;background:transparent;cursor:pointer;transition:background .2s,color .2s}',
            '.pf-chip.active{background:#000;color:#fff}',
            '.dark .pf-chip.active{background:#fff;color:#000}',
            '.reveal{opacity:0;transform:translateY(28px);transition:opacity .7s ease,transform .7s ease}',
            '.reveal.is-visible{opacity:1;transform:none}'
        ].join('');
        var el = document.createElement('style');
        el.id = 'interaction-styles';
        el.textContent = css;
        document.head.appendChild(el);
    }

    function scroller() {
        var b = document.body;
        if (b && b.scrollHeight > b.clientHeight + 4 && getComputedStyle(b).overflowY !== 'visible') return b;
        return document.scrollingElement || document.documentElement;
    }

    function setupScrollProgressAndTop() {
        var bar = document.createElement('div');
        bar.id = 'sp-bar';
        document.body.appendChild(bar);

        var btn = document.createElement('button');
        btn.id = 'to-top';
        btn.type = 'button';
        btn.setAttribute('aria-label', 'Back to top');
        btn.innerHTML = '&uarr;';
        btn.addEventListener('click', function () {
            scroller().scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
        document.body.appendChild(btn);

        var ticking = false;
        function onScroll() {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () {
                var se = scroller();
                var max = se.scrollHeight - se.clientHeight;
                bar.style.width = (max > 0 ? (se.scrollTop / max) * 100 : 0) + '%';
                if (se.scrollTop > 400) btn.classList.add('show');
                else btn.classList.remove('show');
                ticking = false;
            });
        }
        document.addEventListener('scroll', onScroll, true);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    function setupReveal() {
        var els = Array.prototype.slice.call(document.querySelectorAll('[data-reveal]'));
        if (!els.length || reduceMotion || !('IntersectionObserver' in window)) return;
        els.forEach(function (el) { el.classList.add('reveal'); });
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function (el) { io.observe(el); });
    }

    function setupCounters() {
        var els = Array.prototype.slice.call(document.querySelectorAll('[data-count-to]'));
        if (!els.length) return;
        if (!('IntersectionObserver' in window) || reduceMotion) {
            els.forEach(function (el) { el.textContent = (el.getAttribute('data-count-to') || '0') + (el.getAttribute('data-suffix') || ''); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                io.unobserve(e.target);
                animateCount(e.target);
            });
        }, { threshold: 0.5 });
        els.forEach(function (el) { io.observe(el); });
    }

    function animateCount(el) {
        var to = parseFloat(el.getAttribute('data-count-to')) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        var dur = 1400, start = null;
        function step(ts) {
            if (start === null) start = ts;
            var p = Math.min((ts - start) / dur, 1);
            var eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(to * eased) + suffix;
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    function setupTestimonialsSwiper() {
        if (!window.Swiper) return;
        var el = document.querySelector('.testimonials-swiper');
        if (!el) return;
        var count = el.querySelectorAll('.swiper-slide').length;
        new Swiper(el, {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: count > 2,
            autoHeight: false,
            pagination: count > 1 ? { el: '.testimonials-pagination', clickable: true } : false,
            breakpoints: { 768: { slidesPerView: 2 }, 1280: { slidesPerView: 3 } },
            keyboard: { enabled: true }
        });
    }

    function setupProjectFilter() {
        var search = document.getElementById('project-search');
        var chips = Array.prototype.slice.call(document.querySelectorAll('[data-filter-cat]'));
        var cards = Array.prototype.slice.call(document.querySelectorAll('.project-card'));
        if (!cards.length) return;

        var empty = document.getElementById('project-empty');
        var pag = document.getElementById('project-pagination');
        var activeCat = 'all';

        function apply() {
            var q = search ? search.value.trim().toLowerCase() : '';
            var shown = 0;
            cards.forEach(function (c) {
                var title = c.getAttribute('data-title') || '';
                var tags = c.getAttribute('data-tags') || '';
                var cat = c.getAttribute('data-category') || '';
                var okQ = !q || title.indexOf(q) > -1 || tags.indexOf(q) > -1;
                var okC = activeCat === 'all' || cat === activeCat;
                var visible = okQ && okC;
                c.style.display = visible ? '' : 'none';
                if (visible) shown++;
            });
            if (empty) empty.classList.toggle('hidden', shown > 0);
            if (pag) pag.style.display = (q || activeCat !== 'all') ? 'none' : '';
        }

        if (search) search.addEventListener('input', apply);
        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                activeCat = chip.getAttribute('data-filter-cat') || 'all';
                chips.forEach(function (c) { c.classList.remove('active'); });
                chip.classList.add('active');
                apply();
            });
        });
    }

    function setupPixelCta() {
        if (reduceMotion) return;
        Array.prototype.slice.call(document.querySelectorAll('.cta-pixel')).forEach(function (a) {
            initCtaPixel(a);
            initCtaBox(a);
        });
    }

    function initCtaPixel(anchor) {
        var wrap = anchor.querySelector('.cta-pixel-wrap');
        var text = anchor.querySelector('.cta-pixel-text');
        var canvas = anchor.querySelector('.cta-pixel-canvas');
        if (!wrap || !text || !canvas || !canvas.getContext) return;

        var ctx = canvas.getContext('2d');
        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        var particles = [];
        var W = 0, H = 0, progress = 0, target = 0, raf = null, hovering = false;

        function build() {
            var r = wrap.getBoundingClientRect();
            W = Math.max(1, Math.round(r.width));
            H = Math.max(1, Math.round(r.height));
            if (!W || !H) return;
            canvas.width = W * dpr;
            canvas.height = H * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            var cs = getComputedStyle(text);
            var off = document.createElement('canvas');
            off.width = W;
            off.height = H;
            var o = off.getContext('2d');
            o.font = cs.fontStyle + ' ' + cs.fontWeight + ' ' + cs.fontSize + ' ' + cs.fontFamily;
            try { if (cs.letterSpacing && cs.letterSpacing !== 'normal') o.letterSpacing = cs.letterSpacing; } catch (e) {}
            o.textBaseline = 'top';
            o.fillStyle = '#000';
            var str = cs.textTransform === 'uppercase' ? text.textContent.toUpperCase() : text.textContent;
            o.fillText(str, 0, 0);

            var data = o.getImageData(0, 0, W, H).data;
            var step = Math.max(3, Math.round(H / 22));
            var gw = Math.ceil(W / step), gh = Math.ceil(H / step);
            var occ = new Uint8Array(gw * gh);
            for (var r0 = 0; r0 < gh; r0++) {
                for (var c0 = 0; c0 < gw; c0++) {
                    var sx = Math.min(W - 1, c0 * step + (step >> 1));
                    var sy = Math.min(H - 1, r0 * step + (step >> 1));
                    if (data[(sy * W + sx) * 4 + 3] > 100) occ[r0 * gw + c0] = 1;
                }
            }
            particles = [];
            for (var r1 = 0; r1 < gh; r1++) {
                for (var c1 = 0; c1 < gw; c1++) {
                    if (!occ[r1 * gw + c1]) continue;
                    var isEdge = 0;
                    if (c1 === 0 || r1 === 0 || c1 === gw - 1 || r1 === gh - 1) isEdge = 1;
                    else if (!occ[r1 * gw + (c1 - 1)] || !occ[r1 * gw + (c1 + 1)] || !occ[(r1 - 1) * gw + c1] || !occ[(r1 + 1) * gw + c1]) isEdge = 1;
                    var s0, s1;
                    if (isEdge) { s0 = 0; s1 = 0.12 + Math.random() * 0.08; }
                    else { s0 = 0.25 + Math.random() * 0.1; s1 = 0.7 + Math.random() * 0.2; }
                    particles.push({ x: c1 * step, y: r1 * step, s: step, fx: Math.random() * W, fy: Math.random() * H, s0: s0, s1: s1 });
                }
            }
            if (particles.length > 2600) {
                var f = Math.ceil(particles.length / 2600);
                particles = particles.filter(function (_, i) { return i % f === 0; });
            }
        }

        function draw() {
            if (!W || !H) return;
            ctx.clearRect(0, 0, W, H);
            ctx.fillStyle = '#FEA201';
            for (var i = 0; i < particles.length; i++) {
                var p = particles[i];
                if (progress <= p.s0) continue;
                var t = (progress - p.s0) / (p.s1 - p.s0);
                t = t < 0 ? 0 : (t > 1 ? 1 : t);
                var e = 1 - Math.pow(1 - t, 3);
                var px = p.fx + (p.x - p.fx) * e;
                var py = p.fy + (p.y - p.fy) * e;
                ctx.fillRect(px, py, Math.max(1, p.s - 0.5), Math.max(1, p.s - 0.5));
            }
        }

        var lastTs = null;
        var DURATION = 900;
        function tick(ts) {
            if (lastTs === null) lastTs = ts;
            var dt = Math.min(80, ts - lastTs);
            lastTs = ts;
            var step = dt / DURATION;
            if (progress < target) progress = Math.min(target, progress + step);
            else if (progress > target) progress = Math.max(target, progress - step);
            draw();
            if (progress === target) {
                raf = null;
                lastTs = null;
                if (target === 0) {
                    ctx.clearRect(0, 0, W, H);
                    canvas.style.opacity = '0';
                    text.style.opacity = '1';
                }
                return;
            }
            raf = requestAnimationFrame(tick);
        }

        function start() {
            if (!particles.length) build();
            if (!particles.length) return;
            hovering = true;
            target = 1;
            progress = 0;
            lastTs = null;
            text.style.opacity = '0';
            canvas.style.opacity = '1';
            if (!raf) raf = requestAnimationFrame(tick);
        }
        function end() {
            if (!hovering) return;
            hovering = false;
            target = 0;
            lastTs = null;
            if (!raf) raf = requestAnimationFrame(tick);
        }

        anchor.addEventListener('mouseenter', start);
        anchor.addEventListener('mouseleave', end);
        anchor.addEventListener('focus', start);
        anchor.addEventListener('blur', end);

        canvas.style.opacity = '0';
        var rt;
        window.addEventListener('resize', function () {
            clearTimeout(rt);
            rt = setTimeout(function () { particles = []; build(); }, 200);
        });
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(build);
        setTimeout(build, 350);
    }

    function initCtaBox(anchor) {
        var box = anchor.querySelector('.cta-pixel-box');
        var canvas = anchor.querySelector('.cta-box-canvas');
        if (!box || !canvas || !canvas.getContext) return;

        var ctx = canvas.getContext('2d');
        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        var parts = [];
        var W = 0, H = 0, progress = 0, target = 0, raf = null, hovering = false, lastTs = null;
        var DURATION = 700;

        function build() {
            W = Math.max(1, Math.round(box.clientWidth));
            H = Math.max(1, Math.round(box.clientHeight));
            if (!W || !H) return;
            canvas.width = W * dpr;
            canvas.height = H * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            var step = Math.max(4, Math.round(H / 12));
            parts = [];
            for (var y = 0; y < H; y += step) {
                for (var x = 0; x < W; x += step) {
                    var s0 = Math.random() * 0.5;
                    var s1 = Math.min(1, s0 + 0.3 + Math.random() * 0.2);
                    parts.push({ x: x, y: y, s: step, fx: Math.random() * W, fy: Math.random() * H, s0: s0, s1: s1 });
                }
            }
        }

        function draw() {
            if (!W || !H) return;
            ctx.clearRect(0, 0, W, H);
            ctx.fillStyle = '#FEA201';
            for (var i = 0; i < parts.length; i++) {
                var p = parts[i];
                if (progress <= p.s0) continue;
                var t = (progress - p.s0) / (p.s1 - p.s0);
                t = t < 0 ? 0 : (t > 1 ? 1 : t);
                var e = 1 - Math.pow(1 - t, 3);
                var px = p.fx + (p.x - p.fx) * e;
                var py = p.fy + (p.y - p.fy) * e;
                ctx.fillRect(px, py, Math.max(1, p.s - 0.5), Math.max(1, p.s - 0.5));
            }
        }

        function tick(ts) {
            if (lastTs === null) lastTs = ts;
            var dt = Math.min(80, ts - lastTs);
            lastTs = ts;
            var step = dt / DURATION;
            if (progress < target) progress = Math.min(target, progress + step);
            else if (progress > target) progress = Math.max(target, progress - step);
            draw();
            if (progress === target) {
                raf = null;
                lastTs = null;
                if (target === 0) {
                    ctx.clearRect(0, 0, W, H);
                    canvas.style.opacity = '0';
                }
                return;
            }
            raf = requestAnimationFrame(tick);
        }

        function start() {
            if (!parts.length) build();
            if (!parts.length) return;
            hovering = true;
            target = 1;
            progress = 0;
            lastTs = null;
            canvas.style.opacity = '1';
            if (!raf) raf = requestAnimationFrame(tick);
        }
        function end() {
            if (!hovering) return;
            hovering = false;
            target = 0;
            lastTs = null;
            if (!raf) raf = requestAnimationFrame(tick);
        }

        anchor.addEventListener('mouseenter', start);
        anchor.addEventListener('mouseleave', end);
        anchor.addEventListener('focus', start);
        anchor.addEventListener('blur', end);

        canvas.style.opacity = '0';
        var rt;
        window.addEventListener('resize', function () {
            clearTimeout(rt);
            rt = setTimeout(function () { parts = []; build(); }, 200);
        });
        setTimeout(build, 350);
    }
})();