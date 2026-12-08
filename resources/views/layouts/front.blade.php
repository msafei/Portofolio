<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <!-- Required meta tags -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />

    <!-- Title -->
    @php
    $seoTitle = trim($__env->yieldContent('title')) ?: 'Svei Portofolio — Muhamad Safei | Software Engineer';
    $seoProfile = $profile ?? null;
    $seoDescRaw = optional($seoProfile)->bio ?: 'Portofolio Muhamad Safei — Software Engineer yang membangun sistem web, HRIS, dan integrasi ISP.';
    $seoDesc = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', strip_tags($seoDescRaw)), 155);
    $seoImage = image_url(optional($seoProfile)->media_path ?? 'assets/img/profile.webp');
    $seoUrl = url()->current();
    $seoSrcset = image_srcset(optional($seoProfile)->media_path ?? 'assets/img/profile.webp', [640, 900, 1200]);
    $ldSameAs = ($socialLinks ?? collect())->pluck('url')->filter()->values()->all();
    $ld = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => optional($seoProfile)->name ?? 'Muhamad Safei',
        'jobTitle' => optional($seoProfile)->title ?? 'Software Engineer',
        'url' => url('/'),
        'image' => $seoImage,
        'email' => optional($seoProfile)->email ?? 'msafei.ti@gmail.com',
        'sameAs' => $ldSameAs,
    ];
@endphp
<title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="author" content="{{ optional($seoProfile)->name ?? 'Muhamad Safei' }}">
    <link rel="canonical" href="{{ $seoUrl }}">
    @if($seoSrcset)
    <link rel="preload" as="image" href="{{ $seoImage }}" imagesrcset="{{ $seoSrcset }}" imagesizes="(min-width:1024px) 50vw, 100vw" fetchpriority="high">
    @else
    <link rel="preload" as="image" href="{{ $seoImage }}" fetchpriority="high">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Svei Portofolio">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/logo.svg') }}" type="image/svg+xml">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,300;12..96,400;12..96,500;12..96,600;12..96,700&family=IBM+Plex+Mono:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/venobox.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="manifest" href="{{ asset('manifest.json') }}" />
    <meta name="theme-color" content="#F8F8F5" />

    @stack('styles')
    <style>
        html { scroll-behavior: smooth; }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
        #home, #education, #services, #portfolio, #testimonials, #contact { scroll-margin-top: 84px; }
    </style>
</head>

<body class="@yield('body_class', 'bg-[#F8F8F5] text-black dark:bg-[#0A0A0A] dark:text-white transition-colors duration-300 font-[\'Bricolage_Grotesque\'] antialiased')">
    @if(request()->routeIs('home'))
    <div id="landing-preloader" aria-hidden="true">
        <img src="{{ asset('assets/img/logo.svg') }}" alt="Svei Portofolio" />
    </div>
    <style>
        #landing-preloader { position: fixed; inset: 0; z-index: 9999; background: #fff; display: flex; align-items: center; justify-content: center; transition: opacity .5s ease; }
        #landing-preloader img { height: 96px; width: auto; animation: lpulse 1.1s ease-in-out infinite; }
        @keyframes lpulse { 0%,100% { transform: scale(1); opacity: 1; } 50% { transform: scale(.85); opacity: .55; } }
        #landing-preloader.is-done { opacity: 0; pointer-events: none; }
    </style>
    @endif
    
    <x-front-navbar :social-links="$socialLinks" />

    @yield('content')

    <x-front-footer :social-links="$socialLinks" />

    <!-- Scripts -->
    <script src="{{ asset('assets/js/preline.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/venobox.min.js') }}"></script>
    <script src="{{ asset('assets/js/clipboard.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/interactions.js') }}?v={{ filemtime(public_path('assets/js/interactions.js')) }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script>
        if (window.gsap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            window.addEventListener('load', function () {
                window.gsap.from('.gsap-hero', { y: 30, opacity: 0, duration: 0.9, ease: 'power3.out' });
            });
        }
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js?v={{ filemtime(public_path('sw.js')) }}', { updateViaCache: 'none' }).catch(function () {});
            });
        }
    </script>
    
    @if(request()->routeIs('home'))
    <script>
    (function () {
        var pl = document.getElementById('landing-preloader');
        if (!pl) return;
        var start = Date.now(), MIN = 550, MAX = 6000, finished = false;
        function finish() {
            if (finished) return; finished = true;
            var wait = Math.max(0, MIN - (Date.now() - start));
            setTimeout(function () {
                pl.classList.add('is-done');
                setTimeout(function () { if (pl && pl.parentNode) pl.parentNode.removeChild(pl); }, 600);
            }, wait);
        }
        var vh = window.innerHeight || 900;
        var imgs = Array.prototype.slice.call(document.querySelectorAll('#home img')).filter(function (img) {
            var r = img.getBoundingClientRect();
            return r.bottom > 0 && r.top < vh * 1.15;
        });
        var pending = imgs.length;
        if (!pending) { finish(); return; }
        var timer = setTimeout(finish, MAX);
        function tick() { if (--pending <= 0) { clearTimeout(timer); finish(); } }
        imgs.forEach(function (img) {
            if (img.complete) { tick(); }
            else { img.addEventListener('load', tick, { once: true }); img.addEventListener('error', tick, { once: true }); }
        });
    })();
    </script>
    @endif
    @stack('scripts')
</body>
</html>
