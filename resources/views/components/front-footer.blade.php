@props(['socialLinks' => []])

<style>
    .ft-font {
        font-family: "IBM Plex Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    }

    .cta-pixel-box .cta-arrow { color: currentColor; }
    .cta-pixel:hover .cta-pixel-box .cta-arrow,
    .cta-pixel:focus-visible .cta-pixel-box .cta-arrow { color: #F8F8F5; }
    .dark .cta-pixel:hover .cta-pixel-box .cta-arrow,
    .dark .cta-pixel:focus-visible .cta-pixel-box .cta-arrow { color: #0A0A0A; }

    body.contact-modal-open #sp-bar,
    body.contact-modal-open #to-top {
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }
</style>

<footer class="ft-font mt-24 border-t-2 border-[#141414] text-[#141414] dark:border-[#F5F5F5] dark:text-[#F5F5F5]">
    <div class="max-w-[1200px] mx-auto px-6">

        {{-- Big CTA --}}
        <div id="contact" class="py-12 md:py-16 border-b border-[#E4E4E4] dark:border-[#2A2A2A]">
            <p class="mb-4 text-[12px] uppercase tracking-[0.22em] text-[#5C5C5C] dark:text-[#A8A8A8]">Have a project in mind?</p>
            <button type="button" class="js-open-contact cta-pixel group inline-flex items-center gap-4 md:gap-6 font-bold uppercase leading-none tracking-tight hover:text-[#FEA201] transition-colors text-left">
                <span class="cta-pixel-wrap relative inline-block">
                    <span class="cta-pixel-text block text-[13vw] sm:text-[clamp(2.5rem,9vw,7rem)]">Let's Talk</span>
                    <canvas class="cta-pixel-canvas pointer-events-none absolute inset-0 h-full w-full" aria-hidden="true"></canvas>
                </span>
                <span class="cta-pixel-box relative flex h-12 w-12 md:h-20 md:w-20 shrink-0 items-center justify-center overflow-hidden transition-all duration-300 group-hover:-translate-y-1 group-hover:translate-x-1">
                    <canvas class="cta-box-canvas pointer-events-none absolute inset-0 h-full w-full" aria-hidden="true"></canvas>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" class="cta-arrow relative z-10 h-6 w-6 md:h-9 md:w-9 transition-colors"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7V16"/></svg>
                </span>
            </button>

            @if(session('contact_success'))
            <div class="mt-8 border-2 border-[#141414] dark:border-[#F5F5F5] p-4 text-[13px]">{{ session('contact_success') }}</div>
            <script>
                window.addEventListener('load', function () {
                    var target = document.getElementById('contact');
                    if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            </script>
            @endif

        </div>

        {{-- Brand + columns --}}
        <div class="grid grid-cols-1 gap-10 py-12 md:grid-cols-12">
            <div class="md:col-span-6">
                <a href="{{ route('home') }}" class="text-2xl font-bold leading-none tracking-tight">svei<span class="text-[#FEA201]">.</span></a>
                <p class="mt-5 max-w-xs text-[13px] leading-relaxed text-[#6E6E6E] dark:text-[#8A8A8A]">
                    Full Stack Developer &amp; UI/UX Designer building design-driven, human-centered web products.
                </p>
                <a href="mailto:msafei.ti@gmail.com" class="mt-6 inline-block text-[13px] border-b border-current pb-0.5 hover:text-[#FEA201] transition-colors">msafei.ti@gmail.com</a>
            </div>

            <div class="md:col-span-3 md:col-start-8">
                <h2 class="mb-5 text-[12px] font-medium uppercase tracking-[0.12em] text-[#5C5C5C] dark:text-[#A8A8A8]">menu</h2>
                <ul class="flex flex-col gap-3">
                    <li><a href="{{ route('home') }}" class="text-[13px] hover:text-[#FEA201] transition-colors {{ request()->routeIs('home') ? 'text-[#FEA201]' : '' }}">home</a></li>
                    <li><a href="{{ route('portfolio.index') }}" class="text-[13px] hover:text-[#FEA201] transition-colors {{ request()->routeIs('portfolio.*') ? 'text-[#FEA201]' : '' }}">portfolio</a></li>
                    <li><a href="{{ route('about') }}" class="text-[13px] hover:text-[#FEA201] transition-colors {{ request()->routeIs('about') ? 'text-[#FEA201]' : '' }}">about</a></li>
                    <li><a href="{{ route('certificates.index') }}" class="text-[13px] hover:text-[#FEA201] transition-colors {{ request()->routeIs('certificates.*') ? 'text-[#FEA201]' : '' }}">certificates</a></li>
                </ul>
            </div>

            <div class="md:col-span-2">
                <h2 class="mb-5 text-[12px] font-medium uppercase tracking-[0.12em] text-[#5C5C5C] dark:text-[#A8A8A8]">connect</h2>
                <ul class="flex flex-col gap-3">
                    @forelse($socialLinks as $link)
                        <li><a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="text-[13px] hover:text-[#FEA201] transition-colors">{{ $link->platform }}</a></li>
                    @empty
                        <li class="text-[13px] opacity-50">—</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="flex flex-col items-start justify-between gap-3 border-t border-[#E4E4E4] py-6 sm:flex-row sm:items-center dark:border-[#2A2A2A]">
            <p class="text-[13px] text-[#6E6E6E] dark:text-[#8A8A8A]">© {{ date('Y') }} Muhamad Safei</p>
            <span class="footer-coords text-[13px] text-[#6E6E6E] dark:text-[#8A8A8A]">&nbsp;</span>
            <a href="#home" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;" class="text-[13px] text-[#6E6E6E] dark:text-[#8A8A8A] hover:text-[#FEA201] transition-colors">back to top &uarr;</a>
        </div>
    </div>

    {{-- Lattice: full tile mosaic (static, no text / no interaction) --}}
    <div class="lattice relative h-[220px] md:h-[280px] overflow-hidden">
        <canvas class="lattice-canvas absolute inset-0 h-full w-full"></canvas>
    </div>
</footer>


<div id="contact-modal" class="hidden fixed inset-0 z-[95] overflow-y-auto bg-black/60 backdrop-blur-sm ft-font" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title" data-open-on-load="{{ $errors->any() ? '1' : '0' }}">
    <div class="min-h-full flex items-start sm:items-center justify-center p-3 sm:p-6">
        <div class="w-full max-w-2xl border-4 border-black dark:border-white bg-[#F8F8F5] dark:bg-[#0A0A0A] shadow-[12px_12px_0_0_currentColor]">
            <canvas class="contact-modal-pixels block w-full h-14 sm:h-16" aria-hidden="true"></canvas>

            <div class="flex items-start justify-between gap-4 border-b-4 border-black dark:border-white px-5 py-4 sm:px-6">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] opacity-60">Have a project in mind?</p>
                    <h2 id="contact-modal-title" class="text-3xl sm:text-4xl font-black uppercase tracking-tighter leading-none">Let's Talk</h2>
                </div>
                <button type="button" data-close-contact class="shrink-0 border-2 border-current p-1 hover:opacity-70 transition" aria-label="Close contact form">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="px-5 py-6 sm:px-6">
                <div id="contact-modal-errors" class="{{ $errors->any() ? '' : 'hidden' }} mb-4 border-2 border-red-600 p-3 text-[12px] text-red-600">
                    <ul id="contact-modal-errors-list" class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

                <div id="contact-modal-success" class="hidden border-2 border-[#141414] dark:border-[#F5F5F5] p-6">
                    <p class="text-2xl font-black uppercase tracking-tighter mb-2">Message Sent</p>
                    <p class="text-[13px] opacity-80">Thanks! I&rsquo;ll get back to you within 1&ndash;2 days.</p>
                </div>

                <form id="contact-form" method="POST" action="{{ route('contact.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <input type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                    <label class="flex flex-col gap-2 text-[11px] uppercase tracking-[0.16em] text-[#5C5C5C] dark:text-[#A8A8A8]">
                        Name
                        <input type="text" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" class="border-2 border-[#141414] dark:border-[#F5F5F5] bg-transparent px-4 py-3 text-[14px] font-medium normal-case tracking-normal text-[#141414] dark:text-[#F5F5F5] focus:outline-none focus:border-[#FEA201]">
                    </label>

                    <label class="flex flex-col gap-2 text-[11px] uppercase tracking-[0.16em] text-[#5C5C5C] dark:text-[#A8A8A8]">
                        Email
                        <input type="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" class="border-2 border-[#141414] dark:border-[#F5F5F5] bg-transparent px-4 py-3 text-[14px] font-medium normal-case tracking-normal text-[#141414] dark:text-[#F5F5F5] focus:outline-none focus:border-[#FEA201]">
                    </label>

                    <label class="flex flex-col gap-2 text-[11px] uppercase tracking-[0.16em] text-[#5C5C5C] dark:text-[#A8A8A8]">
                        Subject (optional)
                        <input type="text" name="subject" value="{{ old('subject') }}" maxlength="190" class="border-2 border-[#141414] dark:border-[#F5F5F5] bg-transparent px-4 py-3 text-[14px] font-medium normal-case tracking-normal text-[#141414] dark:text-[#F5F5F5] focus:outline-none focus:border-[#FEA201]">
                    </label>

                    <label class="flex flex-col gap-2 text-[11px] uppercase tracking-[0.16em] text-[#5C5C5C] dark:text-[#A8A8A8]">
                        Service
                        <select name="service" class="border-2 border-[#141414] dark:border-[#F5F5F5] bg-transparent px-4 py-3 text-[14px] font-medium normal-case tracking-normal text-[#141414] dark:text-[#F5F5F5] focus:outline-none focus:border-[#FEA201]">
                            <option value="">General inquiry</option>
                            <option value="Web Development" @selected(old('service') === 'Web Development')>Web Development</option>
                            <option value="API & Backend" @selected(old('service') === 'API & Backend')>API &amp; Backend</option>
                            <option value="UI Implementation" @selected(old('service') === 'UI Implementation')>UI Implementation</option>
                            <option value="Other" @selected(old('service') === 'Other')>Other</option>
                        </select>
                    </label>

                    <label class="md:col-span-2 flex flex-col gap-2 text-[11px] uppercase tracking-[0.16em] text-[#5C5C5C] dark:text-[#A8A8A8]">
                        Message
                        <textarea name="message" rows="6" required minlength="10" maxlength="5000" class="border-2 border-[#141414] dark:border-[#F5F5F5] bg-transparent px-4 py-3 text-[14px] font-medium normal-case tracking-normal text-[#141414] dark:text-[#F5F5F5] focus:outline-none focus:border-[#FEA201]">{{ old('message') }}</textarea>
                    </label>

                    <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-4">
                        <button type="button" data-close-contact class="border-2 border-current px-5 py-3 text-[11px] font-bold uppercase tracking-[0.16em] hover:bg-[#141414] hover:text-[#F8F8F5] dark:hover:bg-[#F5F5F5] dark:hover:text-[#0A0A0A] transition">Cancel</button>
                        <button type="button" data-submit-contact class="bg-[#FEA201] text-black border-2 border-black px-6 py-3 text-[11px] font-black uppercase tracking-[0.16em] hover:opacity-80 transition">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var canvas = document.querySelector('.contact-modal-pixels');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');

    function draw() {
        var dpr = window.devicePixelRatio || 1;
        var w = canvas.clientWidth, h = canvas.clientHeight;
        if (!w || !h) return;
        canvas.width = w * dpr;
        canvas.height = h * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.clearRect(0, 0, w, h);
        var tile = 8;
        for (var y = 0; y < h; y += tile) {
            for (var x = 0; x < w; x += tile) {
                var n = (x * 13 + y * 7 + ((x * y) % 17)) % 13;
                if (n < 2) ctx.fillStyle = '#FEA201';
                else if (n < 4) ctx.fillStyle = '#141414';
                else if (n < 6) ctx.fillStyle = '#E8E8E4';
                else continue;
                ctx.fillRect(x, y, tile - 1, tile - 1);
            }
        }
    }

    window.__contactPixelsDraw = draw;
    window.addEventListener('resize', draw);
    document.addEventListener('DOMContentLoaded', draw);
})();
</script>

<script>
(function () {
    var modal = document.getElementById('contact-modal');
    if (!modal) return;

    var openers = document.querySelectorAll('.js-open-contact');
    var closers = modal.querySelectorAll('[data-close-contact]');
    var form = modal.querySelector('#contact-form');
    var submitBtn = form ? form.querySelector('[data-submit-contact]') : null;
    var errorsBox = modal.querySelector('#contact-modal-errors');
    var errorsList = modal.querySelector('#contact-modal-errors-list');
    var successBox = modal.querySelector('#contact-modal-success');

    function reset() {
        if (form) {
            form.classList.remove('hidden');
            form.reset();
        }
        if (errorsBox) errorsBox.classList.add('hidden');
        if (errorsList) errorsList.innerHTML = '';
        if (successBox) successBox.classList.add('hidden');
        if (submitBtn) submitBtn.disabled = false;
    }

    function open(e) {
        if (e) {
            e.preventDefault();
            reset();
        }
        modal.classList.remove('hidden');
        document.body.classList.add('contact-modal-open');
        document.body.style.overflow = 'hidden';
        if (window.__contactPixelsDraw) window.__contactPixelsDraw();
        var first = modal.querySelector('input[name=name]');
        if (first) setTimeout(function () { first.focus(); }, 60);
    }

    function close() {
        modal.classList.add('hidden');
        document.body.classList.remove('contact-modal-open');
        document.body.style.overflow = '';
    }

    Array.prototype.forEach.call(openers, function (el) { el.addEventListener('click', open); });
    Array.prototype.forEach.call(closers, function (el) { el.addEventListener('click', close); });

    if (modal.getAttribute('data-open-on-load') === '1') {
        window.addEventListener('load', function () { open(); });
    }

    function submitForm() {
        if (!form) return;
        if (submitBtn) submitBtn.disabled = true;
        if (errorsBox) errorsBox.classList.add('hidden');
        if (errorsList) errorsList.innerHTML = '';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: new FormData(form),
            credentials: 'same-origin'
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (data) {
                return { ok: res.ok, data: data };
            });
        }).then(function (result) {
            if (result.ok && result.data && result.data.ok) {
                if (form) form.classList.add('hidden');
                if (successBox) successBox.classList.remove('hidden');
            } else {
                var messages = [];
                if (result.data && result.data.errors) {
                    Object.keys(result.data.errors).forEach(function (key) {
                        messages.push(result.data.errors[key][0]);
                    });
                } else {
                    messages.push((result.data && result.data.message) || 'Something went wrong. Please try again.');
                }
                if (errorsList) {
                    errorsList.innerHTML = '';
                    messages.forEach(function (message) {
                        var li = document.createElement('li');
                        li.textContent = message;
                        errorsList.appendChild(li);
                    });
                }
                if (form) form.classList.remove('hidden');
                if (successBox) successBox.classList.add('hidden');
                if (errorsBox) errorsBox.classList.remove('hidden');
            }
        }).catch(function () {
            if (errorsList) {
                errorsList.innerHTML = '<li>Network error. Please try again.</li>';
            }
            if (errorsBox) errorsBox.classList.remove('hidden');
        }).then(function () {
            if (submitBtn) submitBtn.disabled = false;
        });
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm();
        });
    }
    if (submitBtn) {
        submitBtn.addEventListener('click', function (e) {
            e.preventDefault();
            submitForm();
        });
    }
})();
</script>

<script>
(function () {
    var lattice = document.querySelector('.lattice');
    if (!lattice) return;

    var canvas = lattice.querySelector('.lattice-canvas');
    var ctx = canvas.getContext('2d');

    function isDark() {
        return document.documentElement.classList.contains('dark');
    }

    // Deterministic per-cell shade (no checkerboard pattern).
    function shade(x, y) {
        var h = (x * 374761393 + y * 668265263) | 0;
        h = ((h ^ (h >> 13)) * 1274126177) | 0;
        return (h ^ (h >> 16)) >>> 0;
    }

    function lerpColor(a, b, t) {
        var ar = parseInt(a.slice(1, 3), 16), ag = parseInt(a.slice(3, 5), 16), ab = parseInt(a.slice(5, 7), 16);
        var br = parseInt(b.slice(1, 3), 16), bg = parseInt(b.slice(3, 5), 16), bb = parseInt(b.slice(5, 7), 16);
        return 'rgb(' + Math.round(ar + (br - ar) * t) + ',' + Math.round(ag + (bg - ag) * t) + ',' + Math.round(ab + (bb - ab) * t) + ')';
    }

    var W = 0, H = 0;
    var mouseX = -1, mouseY = -1;
    var ripples = [];
    var coordsEl = document.querySelector('.footer-coords');
    var lastHx = -1, lastHy = -1;

    function resize() {
        var dpr = window.devicePixelRatio || 1;
        W = lattice.clientWidth;
        H = lattice.clientHeight;
        canvas.width = W * dpr;
        canvas.height = H * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function render(t) {
        if (W !== lattice.clientWidth || H !== lattice.clientHeight) resize();
        if (W === 0 || H === 0) { requestAnimationFrame(render); return; }

        ctx.clearRect(0, 0, W, H);

        var dark = isDark();
        var pale = dark
            ? ['#0A0A0A', '#0E0E0E', '#121212', '#161616', '#1A1A1A', '#1E1E1E']
            : ['#F8F8F5', '#F6F6F3', '#F4F4F1', '#F1F1EE', '#EDEDEA', '#E9E9E6'];
        var accents = dark ? ['#4A4A4A', '#5A5A5A', '#6A6A6A'] : ['#5E5E5E', '#7A7A7A', '#9A9A9A'];

        var tile = Math.max(6, Math.floor(Math.min(W / 48, H / 10)));
        var cols = Math.floor(W / tile);
        var rows = Math.floor(H / tile);
        var gx = Math.floor((W - cols * tile) / 2);
        var gy = Math.floor((H - rows * tile) / 2);

        var hx = -1, hy = -1;
        if (mouseX >= 0 && mouseY >= 0) {
            hx = Math.floor((mouseX - gx) / tile);
            hy = Math.floor((mouseY - gy) / tile);
            if (hx < 0 || hx >= cols || hy < 0 || hy >= rows) { hx = -1; hy = -1; }
        }

        if (hx !== lastHx || hy !== lastHy) {
            lastHx = hx; lastHy = hy;
            if (coordsEl) {
                coordsEl.textContent = (hx >= 0 && hy >= 0)
                    ? 'x:' + ('0' + hx).slice(-2) + ' \u00b7 y:' + ('0' + hy).slice(-2)
                    : '\u00a0';
            }
        }

        // 3 dark accent tiles — independent staggered pulses
        // (fade in dim→dark, fade out dark→pale), moving to a new random spot each pulse.
        var darkTiles = {};
        var DARK_PERIOD = 3000;
        for (var k = 0; k < 3; k++) {
            var off = shade(k, 7777) % DARK_PERIOD;
            var phase = ((t + off) % DARK_PERIOD) / DARK_PERIOD;
            var intensity = (1 - Math.cos(phase * 2 * Math.PI)) / 2;
            var pulseIdx = Math.floor((t + off) / DARK_PERIOD);
            var s2 = ((pulseIdx + 1) * 2654435761 + k * 40503) >>> 0;
            s2 = (s2 * 1664525 + 1013904223) >>> 0;
            var pos = s2 % (cols * rows);
            var prev = darkTiles[pos];
            darkTiles[pos] = (prev === undefined || intensity > prev) ? intensity : prev;
        }

        for (var y = 0; y < rows; y++) {
            for (var x = 0; x < cols; x++) {
                if (x === hx && y === hy) {
                    ctx.globalAlpha = 1;
                    ctx.fillStyle = '#FEA201';
                    ctx.fillRect(gx + x * tile, gy + y * tile, tile - 1, tile - 1);
                    continue;
                }
                var h = shade(x, y);
                var p1 = (h % 1024) / 1024 * Math.PI * 2;
                var p2 = ((h >> 9) % 1024) / 1024 * Math.PI * 2;
                var s1 = 0.0008 + ((h >> 10) % 1000) / 1000 * 0.004;
                var s2 = 0.0005 + ((h >> 18) % 1000) / 1000 * 0.006;
                var amp = 0.2 + ((h >> 20) % 1000) / 1000 * 0.5;
                var w = Math.sin(t * s1 + p1) * Math.sin(t * s2 + p2);
                var op = 1 - amp * (0.5 + 0.5 * w);
                ctx.globalAlpha = op;
                var intensity = darkTiles[y * cols + x];
                if (intensity !== undefined) {
                    ctx.fillStyle = lerpColor(pale[(h >> 5) % pale.length], accents[0], intensity);
                } else {
                    ctx.fillStyle = pale[(h >> 5) % pale.length];
                }
                ctx.fillRect(gx + x * tile, gy + y * tile, tile - 1, tile - 1);
            }
        }
        ctx.globalAlpha = 1;

        // Ripple waves — circular but tile-aligned, expanding, no fade
        // (dark gray → orange → lighter gray).
        var RIPPLE_DURATION = 1000;
        var grayDark = dark ? '#B0B0B0' : '#5E5E5E';
        var grayLight = dark ? '#C8C8C8' : '#8A8A8A';
        var orange = '#FEA201';

        for (var ri = ripples.length - 1; ri >= 0; ri--) {
            var rp = ripples[ri];
            var age = t - rp.t0;
            if (age > RIPPLE_DURATION) { ripples.splice(ri, 1); continue; }
            var p = age / RIPPLE_DURATION;

            var sx = (rp.x - gx) / tile;
            var sy = (rp.y - gy) / tile;
            var maxd = Math.max(
                Math.hypot(sx, sy),
                Math.hypot(cols - sx, sy),
                Math.hypot(sx, rows - sy),
                Math.hypot(cols - sx, rows - sy)
            );
            var wave = p * maxd;

            for (var y = 0; y < rows; y++) {
                for (var x = 0; x < cols; x++) {
                    var dx = x + 0.5 - sx;
                    var dy = y + 0.5 - sy;
                    var dist = Math.sqrt(dx * dx + dy * dy);
                    var band;
                    if (Math.abs(dist - wave) <= 0.65) band = grayDark;
                    else if (Math.abs(dist - (wave - 1.15)) <= 0.65) band = orange;
                    else if (Math.abs(dist - (wave - 2.3)) <= 0.65) band = grayLight;
                    else continue;
                    ctx.fillStyle = band;
                    ctx.fillRect(gx + x * tile, gy + y * tile, tile - 1, tile - 1);
                }
            }
        }

        requestAnimationFrame(render);
    }

    canvas.addEventListener('mousemove', function (e) {
        var r = canvas.getBoundingClientRect();
        mouseX = e.clientX - r.left;
        mouseY = e.clientY - r.top;
    });
    canvas.addEventListener('mouseleave', function () {
        mouseX = -1;
        mouseY = -1;
    });
    canvas.addEventListener('click', function (e) {
        var r = canvas.getBoundingClientRect();
        ripples.push({
            x: e.clientX - r.left,
            y: e.clientY - r.top,
            t0: performance.now()
        });
    });

    requestAnimationFrame(render);
})();
</script>