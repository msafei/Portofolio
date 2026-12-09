@extends('layouts.front')

@section('title', ($profile->name ?? 'About') . ' — About')

@section('content')
<div class="mx-auto max-w-[1200px] px-4 lg:px-6 pb-6">

    <header class="mt-4 mb-8 border-b-2 border-black dark:border-white pb-6 text-center">
        <p class="text-xs font-black uppercase tracking-[0.3em] opacity-50 mb-3">{{ $profile->title ?? '' }}</p>
        <h1 class="text-4xl md:text-6xl lg:text-8xl font-black uppercase tracking-tighter leading-none text-black dark:text-white">
            About Me
        </h1>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 mb-16">
        {{-- Media / portrait --}}
        @php
            $media = $profile->media_path ?? null;
            if ($media && !file_exists(public_path($media))) $media = null;
            $isVideo = $media && \Illuminate\Support\Str::endsWith($media, ['.mp4', '.webm', '.ogg']);
        @endphp
        <div class="lg:col-span-5">
            <figure class="relative border-2 border-black dark:border-white aspect-[3/4] overflow-hidden">
                @if($media)
                    @if($isVideo)
                        <video src="{{ asset($media) }}" autoplay loop muted playsinline class="w-full h-full object-cover"></video>
                    @else
                        <img src="{{ asset($media) }}" alt="{{ $profile->name ?? '' }}" class="w-full h-full object-cover object-top transition duration-700">
                    @endif
                @else
                    <div class="w-full h-full flex items-center justify-center text-6xl font-black uppercase opacity-20">SVEI</div>
                @endif
                <figcaption class="absolute bottom-0 left-0 right-0 bg-black text-white dark:bg-white dark:text-black p-4 border-t-2 border-black dark:border-white">
                    <p class="text-sm font-black uppercase tracking-tighter">{{ $profile->name ?? '' }}</p>
                    <p class="text-xs font-medium uppercase tracking-widest opacity-70">{{ $profile->title ?? '' }} · Since {{ $profile->start_year ?? '—' }}</p>
                </figcaption>
            </figure>
        </div>

        {{-- Bio --}}
        <div class="lg:col-span-7 flex flex-col justify-center">
            <h2 class="text-3xl md:text-4xl font-black uppercase tracking-tighter mb-6">{{ $profile->name ?? '' }}</h2>
            <p class="text-base md:text-lg font-medium leading-relaxed opacity-80 mb-8">{{ $profile->bio ?? '' }}</p>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('portfolio.index') }}" class="border-2 border-black dark:border-white px-6 py-3 text-sm font-black uppercase tracking-widest hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition">View Work</a>
                <a href="mailto:{{ $profile->email ?? 'msafei.ti@gmail.com' }}" class="bg-black text-white dark:bg-white dark:text-black px-6 py-3 text-sm font-black uppercase tracking-widest hover:invert transition">Get In Touch</a>
            </div>
        </div>
    </div>

    {{-- Expertise --}}
    @if($expertises->count())
    <section class="mb-16">
        <h2 class="text-2xl md:text-3xl font-black uppercase tracking-tighter mb-6 border-b-2 border-black dark:border-white pb-3">Expertise</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($expertises as $expertise)
            <article class="border-2 border-black dark:border-white p-5 flex items-start gap-4">
                @if($expertise->logo_path)
                <img src="{{ image_url($expertise->logo_path) }}" alt="{{ $expertise->name }}" class="w-8 h-8 object-contain shrink-0">
                @endif
                <div class="min-w-0">
                    <h3 class="font-black uppercase tracking-tight text-sm">{{ $expertise->name }}</h3>
                    <p class="text-xs font-medium italic opacity-60">{{ $expertise->category }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @endif

    {{-- 2026.12.09 experience multi-posisi ala LinkedIn by msafei --}}
    @if($experiences->count())
    <section class="mb-16">
        <h2 class="text-2xl md:text-3xl font-black uppercase tracking-tighter mb-6 border-b-2 border-black dark:border-white pb-3">Experience</h2>
        <div class="flex flex-col">
            @foreach($experiences as $experience)
            <article class="flex items-start gap-4 py-6 border-b border-black/15 dark:border-white/15 last:border-b-0">
                <div class="shrink-0">
                    @if($experience->logo_path)
                        <img src="{{ image_url($experience->logo_path) }}" alt="{{ $experience->company }}" class="w-12 h-12 object-contain border-2 border-black dark:border-white bg-white p-1" />
                    @else
                        <div class="w-12 h-12 border-2 border-black dark:border-white flex items-center justify-center text-xs font-black uppercase">{{ substr($experience->company, 0, 2) }}</div>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                        <h3 class="font-black uppercase tracking-tight">{{ $experience->company }}</h3>
                        <span class="text-xs font-black uppercase tracking-widest opacity-50">{{ $experience->year_only_range }}</span>
                    </div>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-40 mt-1">{{ $experience->position_count }} {{ $experience->position_count === 1 ? 'position' : 'positions' }}</p>
                    <div class="mt-4">
                        @foreach($experience->position_list as $position)
                        <div class="relative border-l-2 border-black/15 dark:border-white/15 pl-5 pb-4 last:pb-0">
                            <span class="absolute -left-[5px] top-1.5 h-2 w-2 bg-black dark:bg-white"></span>
                            <h4 class="text-sm font-black uppercase tracking-tight">{{ $position['role'] }}</h4>
                            <p class="text-xs font-medium opacity-60">{{ $position['year_range'] }}{{ !empty($position['location']) ? ' · ' . $position['location'] : '' }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Education --}}
    @if($educations->count())
    <section class="mb-16">
        <h2 class="text-2xl md:text-3xl font-black uppercase tracking-tighter mb-6 border-b-2 border-black dark:border-white pb-3">Education</h2>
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

</div>
@endsection