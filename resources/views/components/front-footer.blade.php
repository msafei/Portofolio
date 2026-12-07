@props(['socialLinks' => []])

<style>
    .ft-font {
        font-family: "IBM Plex Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    }
</style>

<footer class="ft-font mt-24 border-t border-[#E4E4E4] text-[#141414] dark:border-[#2A2A2A] dark:text-[#F5F5F5]">
    <div class="max-w-[1200px] mx-auto px-6 pt-12">
        {{-- Top: brand + columns --}}
        <div class="flex flex-col gap-12 md:flex-row md:justify-between md:gap-12">
            <a href="{{ route('home') }}" class="text-lg font-bold leading-none tracking-tight">svei<span class="text-[#FEA201]">.</span></a>

            <div class="flex gap-16">
                <div>
                    <h2 class="mb-5 text-[12px] font-medium uppercase tracking-[0.08em] text-[#5C5C5C] dark:text-[#A8A8A8]">menu</h2>
                    <ul class="flex flex-col gap-3">
                        <li><a href="{{ route('home') }}" class="text-[13px] hover:opacity-60 {{ request()->routeIs('home') ? 'opacity-60' : '' }}">home</a></li>
                        <li><a href="{{ route('portfolio.index') }}" class="text-[13px] hover:opacity-60 {{ request()->routeIs('portfolio.*') ? 'opacity-60' : '' }}">portfolio</a></li>
                        <li><a href="{{ route('certificates.index') }}" class="text-[13px] hover:opacity-60 {{ request()->routeIs('certificates.*') ? 'opacity-60' : '' }}">certificates</a></li>
                    </ul>
                </div>
                <div>
                    <h2 class="mb-5 text-[12px] font-medium uppercase tracking-[0.08em] text-[#5C5C5C] dark:text-[#A8A8A8]">connect</h2>
                    <ul class="flex flex-col gap-3">
                        @forelse($socialLinks as $link)
                            <li><a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="text-[13px] hover:opacity-60">{{ $link->platform }}</a></li>
                        @empty
                            <li class="text-[13px] opacity-50">—</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="mt-14 flex flex-col items-start justify-between gap-3 pb-10 sm:flex-row sm:items-center">
            <p class="text-[13px] text-[#6E6E6E] dark:text-[#8A8A8A]">© {{ date('Y') }} Muhamad Safei</p>
            <span class="footer-coords text-[13px] text-[#6E6E6E] dark:text-[#8A8A8A]">&nbsp;</span>
        </div>
    </div>

    {{-- Lattice: full tile mosaic (static, no text / no interaction) --}}
    <div class="lattice relative h-[220px] md:h-[280px] overflow-hidden">
        <canvas class="lattice-canvas absolute inset-0 h-full w-full"></canvas>
    </div>
</footer>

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