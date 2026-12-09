@extends('layouts.front')

@section('content')
<div id="home" class="mx-auto max-w-[1200px] px-4 lg:px-6 pb-6">

    <!-- Magazine Header -->
    <header class="mt-4 mb-4 border-b-2 border-black dark:border-white pb-3 md:pb-4 text-center">
        <h1 class="gsap-hero text-4xl md:text-5xl lg:text-7xl font-black uppercase tracking-tighter leading-none text-black dark:text-white">
            {{ $profile->name }}
        </h1>
        <div class="mt-3 md:mt-4 flex flex-row justify-between items-center text-[9px] sm:text-[10px] md:text-xs font-bold uppercase tracking-widest border-t-2 border-black dark:border-white pt-2">
            <span>{{ $profile->portfolio_subtitle ?? 'Vol. 1 — The Portofolio' }}</span>
            <span>{{ $profile->title }}</span>
            <span>Est. {{ $profile->start_year }}</span>
        </div>
    </header>

    <!-- Main Magazine Grid -->
    <main class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-0 lg:divide-x-2 divide-black dark:divide-white border-b-2 border-black dark:border-white pb-6 lg:pb-0 lg:h-[790px]">

        <!-- LEFT COLUMN: Profile + Expertise (3/12 on desktop) -->
        <div class="lg:col-span-3 lg:pr-6 flex flex-col gap-6 lg:py-6 lg:min-h-0 lg:overflow-hidden">
            <!-- Profile -->
            <section class="lg:shrink-0">
                <h2 class="text-2xl font-black uppercase border-b-2 border-black dark:border-white pb-1 mb-3">Profile</h2>
                <p class="text-sm leading-relaxed font-medium">
                    {!! nl2br(e($profile->bio)) !!}
                </p>
                <div class="mt-6 flex flex-col gap-2">
                    <a href="{{ $profile->resume_link ?? '#' }}" download class="w-full text-center border-2 border-black dark:border-white py-2 text-sm font-bold uppercase tracking-widest hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition duration-300">Download CV</a>
                    <button type="button" data-clipboard-text="{{ $profile->email ?? 'msafei.ti@gmail.com' }}" class="js-clipboard w-full text-center border-2 border-black dark:border-white py-2 text-sm font-bold uppercase tracking-widest hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition duration-300 relative">
                        Copy Email
                        <span class="hs-tooltip-content invisible z-10 hidden rounded bg-black px-2 py-1 text-[10px] font-medium text-white opacity-0 transition-opacity hs-tooltip-shown:visible hs-tooltip-shown:opacity-100 dark:bg-white dark:text-black absolute -top-8 left-1/2 -translate-x-1/2">Copied!</span>
                    </button>
                </div>
            </section>

            @php
                $mainMedia = $profile->media_path ?? 'assets/img/profile.webp';
                if (!file_exists(public_path($mainMedia))) {
                    $mainMedia = 'assets/img/profile.webp';
                }
                $isMainVideo = \Illuminate\Support\Str::endsWith($mainMedia, ['.mp4', '.webm', '.ogg']);
                    [$heroW, $heroH] = image_dims($mainMedia);
                    $heroSrcset = image_srcset($mainMedia, [640, 900, 1200]);
            @endphp
            <!-- MOBILE ONLY: Media shown between Profile & Expertise -->
            <figure class="lg:hidden group relative overflow-hidden border-2 border-black dark:border-white w-full aspect-[3/4]">
                @if($isMainVideo)
                    <video src="{{ image_url($mainMedia) }}" autoplay loop muted playsinline class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition duration-700"></video>
                @else
                    <img src="{{ image_url($mainMedia) }}" alt="{{ $profile->name }}" @if($heroSrcset) srcset="{{ $heroSrcset }}" sizes="(min-width:1024px) 50vw, 100vw" @endif @if($heroW) width="{{ $heroW }}" height="{{ $heroH }}" @endif loading="eager" decoding="async" fetchpriority="high" class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition duration-700" onerror="this.onerror=null; this.src='{{ asset('assets/img/profile.webp') }}';" />
                @endif
                <div class="absolute bottom-0 left-0 bg-black text-white dark:bg-white dark:text-black p-3 m-3 border border-white/20 dark:border-black/20 backdrop-blur-md">
                    <h3 class="text-base font-black uppercase tracking-tighter">{{ $profile->name }}</h3>
                    <p class="text-xs font-medium opacity-80 uppercase tracking-widest mt-1">{{ $profile->title }} · Since {{ $profile->start_year }}</p>
                </div>
            </figure>

            <!-- Expertise -->
            <section class="lg:flex-1 lg:flex lg:flex-col lg:min-h-0">
                <h2 class="text-2xl font-black uppercase border-b-2 border-black dark:border-white pb-1 mb-3">Expertise</h2>
                <div id="expertise-scroll" class="lg:flex-1 lg:min-h-0 lg:overflow-hidden [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
                    <div id="expertise-list" class="flex flex-col gap-3 py-1">
                        @foreach($expertises as $idx => $expertise)
                        <article class="js-open-modal flex items-center gap-4 border-2 border-black dark:border-white p-3 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition group/item cursor-pointer h-[60px] shrink-0" data-title="{{ $expertise->name }}" data-subtitle="{{ $expertise->category }}" data-desc="" data-img="{{ $expertise->logo_path ? image_url($expertise->logo_path) : '' }}" data-content="{{ $expertise->description }}">
                            <div class="flex flex-col items-center justify-center border-r-2 border-black dark:border-white pr-4 group-hover/item:border-white dark:group-hover/item:border-black shrink-0 h-full">
                                <span class="text-2xl font-black leading-none">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base font-black uppercase leading-tight mb-1 truncate">{{ $expertise->name }}</h3>
                                <p class="text-xs font-medium italic opacity-80 truncate">{{ $expertise->category }}</p>
                            </div>
                            @if($expertise->logo_path)
                            <img src="{{ image_url($expertise->logo_path) }}" alt="{{ $expertise->name }}" class="w-8 h-8 object-contain grayscale group-hover/item:grayscale-0 transition duration-300 shrink-0" onerror="this.style.display='none';" />
                            @endif
                        </article>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        <!-- CENTER COLUMN: Media — hidden on mobile, shown on desktop (6/12) -->
        <div class="hidden lg:block lg:col-span-6 relative lg:border-x-0 border-black dark:border-white lg:py-0 h-full">
            <figure class="group absolute inset-0 overflow-hidden lg:border-y-0 lg:border-x-2 border-2 border-black dark:border-white w-full h-full">
                @if($isMainVideo)
                    <video src="{{ image_url($mainMedia) }}" autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition duration-700 animate-breathe"></video>
                @else
                    <img src="{{ image_url($mainMedia) }}" alt="{{ $profile->name }}" @if($heroSrcset) srcset="{{ $heroSrcset }}" sizes="(min-width:1024px) 50vw, 100vw" @endif @if($heroW) width="{{ $heroW }}" height="{{ $heroH }}" @endif loading="eager" decoding="async" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition duration-700 animate-breathe" onerror="this.onerror=null; this.src='{{ asset('assets/img/profile.webp') }}';" />
                @endif
                <div class="absolute bottom-0 left-0 bg-black text-white dark:bg-white dark:text-black p-3 m-4 border border-white/20 dark:border-black/20 backdrop-blur-md z-10">
                    <h3 class="text-lg font-black uppercase tracking-tighter">{{ $profile->name }}</h3>
                    <p class="text-xs font-medium opacity-80 uppercase tracking-widest mt-1">{{ $profile->title }} · Since {{ $profile->start_year }}</p>
                </div>
            </figure>
        </div>

        <!-- RIGHT COLUMN: Experience & Latest Work (3/12 on desktop) -->
        <div class="lg:col-span-3 lg:pl-6 flex flex-col gap-4 lg:py-6 lg:min-h-0 lg:overflow-hidden">
            <!-- Work Experience -->
            <section class="lg:shrink-0">
                <h2 class="text-2xl font-black uppercase border-b-2 border-black dark:border-white pb-1 mb-3">Experience</h2>
                <div id="experience-scroll" class="lg:max-h-[300px] lg:overflow-y-auto [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
                    <div id="experience-list" class="flex flex-col gap-3 py-1">
                        @foreach($experiences as $idx => $experience)
                        @php
                            $isP = $experience->is_present;
                            $bgClass = $isP ? 'bg-black text-white dark:bg-white dark:text-black' : 'bg-transparent text-black dark:text-white';
                            $borderClass = 'border-black dark:border-white';
                            $logoBorder = $isP ? 'border-white dark:border-black' : 'border-black dark:border-white';
                            $logoFilter = $isP ? '' : 'grayscale group-hover/item:grayscale-0';
                        @endphp
                        {{-- 2026.12.09 card experience multi-posisi by msafei --}}
                        <article style="--theme: {{ $experience->theme_color ?? '#ffa812' }};" class="js-open-modal flex items-start gap-4 border-2 {{ $bgClass }} {{ $borderClass }} p-3 transition-colors duration-300 group/item cursor-pointer hover:!border-[color:var(--theme)]" data-title="{{ $experience->company }}" data-subtitle="{{ $experience->year_only_range }}" data-desc="{{ $experience->primary_role }}" data-img="{{ $experience->logo_path ? image_url($experience->logo_path) : '' }}" data-content="{{ $experience->description }}" data-positions="{{ json_encode($experience->position_list, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) }}">
                            <div class="border-r-2 {{ $logoBorder }} pr-4 shrink-0 flex items-center justify-center transition-colors duration-300 group-hover/item:!border-[color:var(--theme)] w-12 h-10">
                                @if($experience->logo_path)
                                    <img src="{{ image_url($experience->logo_path) }}" alt="{{ $experience->company }}" class="w-10 h-10 object-contain transition duration-300 {{ $logoFilter }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" />
                                    <div class="w-10 h-10 bg-gray-200 text-black border border-black items-center justify-center text-xs font-black uppercase hidden">
                                        {{ substr($experience->company, 0, 2) }}
                                    </div>
                                @else
                                    <div class="w-10 h-10 bg-gray-200 text-black border border-black flex items-center justify-center text-xs font-black uppercase">
                                        {{ substr($experience->company, 0, 2) }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-black uppercase tracking-widest mb-1 opacity-60">{{ $experience->year_only_range }}</p>
                                <h3 class="text-xs font-black uppercase leading-tight mb-1 break-words" title="{{ $experience->company }}">{{ $experience->company }}</h3>
                                {{-- 2026.12.09 card marquee hanya posisi terakhir by msafei --}}
                                <p class="text-[10px] font-black uppercase leading-tight break-words" title="{{ $experience->primary_role }}">{{ $experience->primary_role }}</p>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Certificates Snippets -->
            <!-- Certificates Snippets -->
            <section class="lg:flex-1 lg:flex lg:flex-col lg:min-h-0">
                <div class="flex items-center justify-between border-b-2 border-black dark:border-white pb-1 mb-3">
                    <h2 class="text-2xl font-black uppercase">Certificates</h2>
                    <a href="{{ route('certificates.index') }}" class="group/link flex items-center justify-center p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 transition-transform duration-300 group-hover/link:scale-125" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
                <div id="certificates-scroll" class="lg:flex-1 lg:min-h-0 lg:overflow-hidden [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
                    <div id="certificates-list" class="flex flex-col gap-3 py-1">
                        @foreach($certificates as $idx => $cert)
                        <article class="border-2 border-black dark:border-white bg-transparent p-3 transition-colors duration-300 lg:h-[95px] flex-col justify-center shrink-0 {{ $idx >= 5 ? 'hidden lg:flex' : 'flex' }}">
                            <h3 class="text-sm font-black uppercase leading-tight mb-1 truncate" title="{{ $cert->name }}">{{ $cert->name }}</h3>
                            <p class="text-[10px] font-medium italic opacity-80 mb-2 truncate">{{ $cert->issuing_organization }}</p>
                            
                            <div class="flex items-end justify-between mt-auto">
                                <span class="text-[10px] font-black uppercase tracking-widest">{{ $cert->issue_date }}</span>
                                @if($cert->credential_url)
                                <a href="{{ $cert->credential_url }}" target="_blank" class="text-[9px] font-black uppercase tracking-widest border border-black dark:border-white px-2 py-0.5 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition">Link &rarr;</a>
                                @endif
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>
                <div class="lg:hidden mt-3">
                    <a href="{{ route('certificates.index') }}" class="block w-full text-center border-2 border-black dark:border-white py-2 text-sm font-bold uppercase tracking-widest hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition">
                        View All
                    </a>
                </div>
            </section>
        </div>

    </main>

    {{-- Stats --}}
    <section class="mt-10 grid grid-cols-2 lg:grid-cols-4 gap-4" data-reveal>
        <div class="border-2 border-black dark:border-white p-6 text-center">
            <p class="text-5xl md:text-6xl font-black tracking-tighter leading-none" data-count-to="{{ $stats['years'] }}" data-suffix="+">{{ $stats['years'] }}+</p>
            <p class="mt-2 text-[10px] md:text-xs font-black uppercase tracking-widest opacity-60">Years Experience</p>
        </div>
        <div class="border-2 border-black dark:border-white p-6 text-center">
            <p class="text-5xl md:text-6xl font-black tracking-tighter leading-none" data-count-to="{{ $stats['projects'] }}">0</p>
            <p class="mt-2 text-[10px] md:text-xs font-black uppercase tracking-widest opacity-60">Projects</p>
        </div>
        <div class="border-2 border-black dark:border-white p-6 text-center">
            <p class="text-5xl md:text-6xl font-black tracking-tighter leading-none" data-count-to="{{ $stats['certificates'] }}">0</p>
            <p class="mt-2 text-[10px] md:text-xs font-black uppercase tracking-widest opacity-60">Certificates</p>
        </div>
        <div class="border-2 border-black dark:border-white p-6 text-center">
            <p class="text-5xl md:text-6xl font-black tracking-tighter leading-none" data-count-to="{{ $stats['expertises'] }}">0</p>
            <p class="mt-2 text-[10px] md:text-xs font-black uppercase tracking-widest opacity-60">Skills</p>
        </div>
    </section>

    {{-- Education --}}
    @if($educations->count())
    <section id="education" class="mt-10">
        <div class="flex flex-col md:flex-row justify-between md:items-end border-b-2 border-black dark:border-white pb-3 mb-6 gap-4">
            <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter leading-none">Education</h2>
        </div>
        <div class="flex flex-col">
            @foreach($educations as $education)
            <article class="flex items-start gap-5 py-5 border-b border-black/15 dark:border-white/15 last:border-b-0">
                <div class="shrink-0 w-24 text-xs font-black uppercase tracking-widest opacity-60 pt-1">{{ $education->year_range }}</div>
                <div class="min-w-0">
                    <h3 class="font-black uppercase tracking-tight">{{ $education->institution }}</h3>
                    <p class="text-sm font-medium opacity-70">{{ $education->degree }}{{ $education->field_of_study ? ' · ' . $education->field_of_study : '' }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Services / What I Do --}}
    @if($services->count())
    <section id="services" class="mt-10">
        <div class="flex flex-col md:flex-row justify-between md:items-end border-b-2 border-black dark:border-white pb-3 mb-6 gap-4">
            <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter leading-none">What I Do</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
            <article class="group border-2 border-black dark:border-white p-6 relative hover:-translate-y-2 hover:shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] dark:hover:shadow-[8px_8px_0px_0px_rgba(255,255,255,1)] transition bg-transparent">
                @if($service->icon_path)
                <div class="mb-4 h-10 w-10 text-[#FEA201]"><img src="{{ image_url($service->icon_path) }}" alt="{{ $service->title }}" class="w-full h-full object-contain"></div>
                @elseif($service->svg_icon)
                <div class="mb-4 h-10 w-10 [&>svg]:w-full [&>svg]:h-full text-[#FEA201]">{!! $service->svg_icon !!}</div>
                @endif
                <h3 class="text-xl font-black uppercase tracking-tighter mb-3">{{ $service->title }}</h3>
                <p class="text-sm font-medium opacity-80 leading-relaxed">{{ $service->description }}</p>
            </article>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Footer / Extra Portfolios -->
    <section id="portfolio" class="mt-10">
        <div class="flex flex-col md:flex-row justify-between md:items-end border-b-2 border-black dark:border-white pb-3 mb-6 gap-4">
            <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter leading-none">Index of Work</h2>
            <a href="{{ route('portfolio.index') }}" class="text-sm font-black uppercase border-2 border-black dark:border-white px-4 py-2 hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition">View Directory &rarr;</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-10">
            @foreach($latestWorks as $work)
            <article class="group flex flex-col gap-4">
                <a href="{{ route('portfolio.show', $work->public_id) }}" class="block overflow-hidden border-2 border-black dark:border-white aspect-[16/10] relative">
                    @php [$pw, $ph] = image_dims($work->image_path); @endphp
                    <img src="{{ image_url($work->image_path) }}" alt="{{ $work->title }}" @if($pw) width="{{ $pw }}" height="{{ $ph }}" @endif loading="lazy" decoding="async" class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition duration-700" />
                </a>
                <div>
                    <div class="flex gap-2 mb-2">
                        <span class="bg-black text-white dark:bg-white dark:text-black text-[10px] font-black uppercase px-2 py-1 tracking-widest">{{ $work->category }}</span>
                        @foreach(explode(',', $work->tags) as $tag)
                        <span class="border border-black dark:border-white text-[10px] font-black uppercase px-2 py-1 tracking-widest">{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                    <h3 class="text-2xl lg:text-3xl font-black uppercase leading-tight hover:underline underline-offset-4 decoration-2"><a href="{{ route('portfolio.show', $work->public_id) }}">{{ $work->title }}</a></h3>
                </div>
            </article>
            @endforeach
        </div>
    </section>

    {{-- Testimonials --}}
    @if($testimonials->count())
    <section id="testimonials" class="mt-10 mb-10">
        <div class="flex flex-col md:flex-row justify-between md:items-end border-b-2 border-black dark:border-white pb-3 mb-6 gap-4">
            <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter leading-none">Testimonials</h2>
        </div>
        <div class="swiper testimonials-swiper">
            <div class="swiper-wrapper">
                @foreach($testimonials as $t)
                <div class="swiper-slide h-auto">
                    <article class="border-2 border-black dark:border-white p-6 flex flex-col justify-between h-full">
                        <div>
                            <div class="mb-4 text-[#FEA201] tracking-widest">{{ str_repeat('★', $t->rating) }}</div>
                            <p class="font-medium leading-relaxed opacity-90 italic">&ldquo;{{ $t->quote }}&rdquo;</p>
                        </div>
                        <div class="mt-6 pt-4 border-t-2 border-black dark:border-white flex items-center gap-3">
                            @if($t->avatar_path)
                            <img src="{{ image_url($t->avatar_path) }}" alt="{{ $t->name }}" class="w-10 h-10 object-cover border-2 border-black dark:border-white">
                            @else
                            <div class="w-10 h-10 border-2 border-black dark:border-white flex items-center justify-center text-xs font-black uppercase">{{ substr($t->name, 0, 2) }}</div>
                            @endif
                            <div>
                                <p class="font-black uppercase tracking-wider text-sm">{{ $t->name }}</p>
                                <p class="text-xs font-medium opacity-60">{{ $t->role }}</p>
                            </div>
                        </div>
                    </article>
                </div>
                @endforeach
            </div>
            <div class="testimonials-pagination mt-6 flex justify-center"></div>
        </div>
    </section>
    @endif

    </div>

<!-- Info Modal -->
<div id="info-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto bg-black/50 backdrop-blur-sm pointer-events-none opacity-0 transition-all duration-300 hs-overlay-open:opacity-100 hs-overlay-open:pointer-events-auto">
  <div class="hs-overlay-open:opacity-100 hs-overlay-open:duration-500 opacity-0 transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto min-h-[calc(100%-3.5rem)] flex items-center justify-center">
     <div class="w-full flex flex-col bg-[#F8F8F5] dark:bg-[#0A0A0A] border-4 border-black dark:border-white shadow-xl pointer-events-auto p-6 md:p-8">
        <div class="flex justify-between items-center border-b-4 border-black dark:border-white pb-4 mb-6">
            <h3 id="modal-title" class="font-black text-2xl md:text-3xl uppercase tracking-tighter">Title</h3>
            <button type="button" class="text-black dark:text-white hover:opacity-70 transition border-2 border-black dark:border-white p-1 shrink-0" onclick="closeModal()">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="flex items-center gap-6 mb-6">
            <img id="modal-img" alt="Logo" style="display:none" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" onerror="this.style.display='none'" class="w-20 h-20 object-contain p-2 border-2 border-black dark:border-white bg-white" />
            <div class="flex-1">
                <p id="modal-subtitle" class="text-sm font-black uppercase tracking-widest opacity-80 mb-1">Subtitle</p>
                <p id="modal-desc" class="text-sm font-medium italic">Description</p>
            </div>
        </div>
        <div class="border-t-2 border-black dark:border-white pt-4">
            <p id="modal-content" class="text-sm font-medium leading-relaxed">
                Detail content here...
            </p>
        </div>
        {{-- 2026.12.09 daftar posisi di modal by msafei --}}
        <div id="modal-positions-wrap" class="hidden border-t-2 border-black dark:border-white pt-4 mt-4">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-50 mb-3">Positions</p>
            <div id="modal-positions" class="space-y-3"></div>
        </div>
     </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
    // Modal Logic
    // 2026.12.09 render daftar posisi experience by msafei
    function openModal(title, subtitle, desc, img, content, positions) {
        document.getElementById('modal-title').textContent = title;
        document.getElementById('modal-subtitle').textContent = subtitle;
        document.getElementById('modal-desc').textContent = desc;

        const modalImg = document.getElementById('modal-img');
        if (img) {
            modalImg.src = img;
            modalImg.style.display = '';
        } else {
            modalImg.removeAttribute('src');
            modalImg.style.display = 'none';
        }

        document.getElementById('modal-content').textContent = content;

        const positionsWrap = document.getElementById('modal-positions-wrap');
        const positionsList = document.getElementById('modal-positions');
        if (positionsList) positionsList.innerHTML = '';

        if (positionsWrap && positionsList && Array.isArray(positions) && positions.length) {
            positions.forEach(function (position) {
                var row = document.createElement('div');
                row.className = 'relative border-l-2 border-black/20 dark:border-white/20 pl-4 pb-3 last:pb-0';

                var dot = document.createElement('span');
                dot.className = 'absolute -left-[5px] top-1 h-2 w-2 bg-black dark:bg-white';
                row.appendChild(dot);

                var role = document.createElement('p');
                role.className = 'text-sm font-black uppercase tracking-tight';
                role.textContent = position.role || '';
                row.appendChild(role);

                var meta = document.createElement('p');
                meta.className = 'text-[11px] font-medium opacity-60';
                meta.textContent = [position.year_range, position.location].filter(Boolean).join(' · ');
                row.appendChild(meta);

                positionsList.appendChild(row);
            });
            positionsWrap.classList.remove('hidden');
        } else if (positionsWrap) {
            positionsWrap.classList.add('hidden');
        }

        const modal = document.getElementById('info-modal');
        const modalDialog = modal.querySelector('.sm\\:max-w-lg');
        
        // Remove hidden
        modal.classList.remove('hidden');
        
        // Force reflow
        void modal.offsetWidth;
        
        // Add visible classes
        modal.classList.remove('pointer-events-none', 'opacity-0');
        modal.classList.add('pointer-events-auto', 'opacity-100');
        
        if(modalDialog) {
            modalDialog.classList.remove('opacity-0', 'scale-95');
            modalDialog.classList.add('opacity-100', 'scale-100');
        }
    }

    function closeModal() {
        const modal = document.getElementById('info-modal');
        const modalDialog = modal.querySelector('.sm\\:max-w-lg');
        
        // Remove visible classes
        modal.classList.remove('pointer-events-auto', 'opacity-100');
        modal.classList.add('pointer-events-none', 'opacity-0');
        
        if(modalDialog) {
            modalDialog.classList.remove('opacity-100', 'scale-100');
            modalDialog.classList.add('opacity-0', 'scale-95');
        }
        
        // Add hidden after transition
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // (P0) Auto-scroll removed: lists are static and scrollable.
    // Open modal via data-* (no inline handlers)
    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('.js-open-modal');
        if (!trigger) return;
        // 2026.12.09 kirim daftar posisi dari data-positions by msafei
        var positions = [];
        try {
            positions = JSON.parse(trigger.dataset.positions || '[]');
        } catch (e) {
            positions = [];
        }

        openModal(
            trigger.dataset.title || '',
            trigger.dataset.subtitle || '',
            trigger.dataset.desc || '',
            trigger.dataset.img || '',
            trigger.dataset.content || '',
            positions
        );
    });

    // Auto-scroll rails (desktop only, honors prefers-reduced-motion)
    (function () {
        var scrollers = [
            { scrollId: 'experience-scroll', listId: 'experience-list' },
            { scrollId: 'expertise-scroll', listId: 'expertise-list' },
            { scrollId: 'certificates-scroll', listId: 'certificates-list' }
        ];
        scrollers.forEach(function (s) { s.originalHTML = null; s.interval = null; s.active = false; });

        function activate(s) {
            var scrollEl = document.getElementById(s.scrollId);
            var listEl = document.getElementById(s.listId);
            if (!scrollEl || !listEl || s.active) return;
            if (!s.originalHTML) s.originalHTML = listEl.innerHTML;
            if (listEl.scrollHeight <= scrollEl.clientHeight + 4) { s.active = true; return; }
            listEl.innerHTML = s.originalHTML;
            var cloneWrap = document.createElement('div');
            cloneWrap.innerHTML = s.originalHTML;
            while (cloneWrap.firstElementChild) {
                var cloned = cloneWrap.firstElementChild;
                cloned.setAttribute('aria-hidden', 'true');
                // 2026.12.09 clone tetap clickable (inert dihapus) by msafei
                listEl.appendChild(cloned);
            }
            scrollEl.scrollTop = 0;
            s.active = true;
            function start() {
                if (s.interval) return;
                s.interval = setInterval(function () {
                    scrollEl.scrollTop += 1;
                    if (scrollEl.scrollTop >= listEl.scrollHeight / 2) scrollEl.scrollTop = 0;
                }, 40);
            }
            function stop() { clearInterval(s.interval); s.interval = null; }
            s._start = start; s._stop = stop;
            scrollEl.addEventListener('mouseenter', stop);
            scrollEl.addEventListener('mouseleave', start);
            start();
        }

        function deactivate(s) {
            if (!s.active) return;
            var scrollEl = document.getElementById(s.scrollId);
            var listEl = document.getElementById(s.listId);
            clearInterval(s.interval); s.interval = null;
            if (scrollEl) {
                scrollEl.removeEventListener('mouseenter', s._stop);
                scrollEl.removeEventListener('mouseleave', s._start);
                scrollEl.scrollTop = 0;
            }
            if (listEl && s.originalHTML) listEl.innerHTML = s.originalHTML;
            s.active = false;
        }

        var resizeTimer;
        function handleResize() {
            var isDesktop = window.innerWidth >= 1024;
            scrollers.forEach(function (s) { if (isDesktop) activate(s); else deactivate(s); });
        }
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(handleResize, 150);
        });
        handleResize();
    })();
</script>
@endpush