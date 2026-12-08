@extends('layouts.front')

@section('title', $project->title . ' — Project')

@section('body_class', 'relative h-screen overflow-y-auto overflow-x-hidden bg-[#F8F8F5] text-black dark:bg-[#0A0A0A] dark:text-white transition-colors duration-300 font-[\'Bricolage_Grotesque\'] antialiased')

@section('content')
<div class="mx-auto max-w-[1200px] p-6 lg:p-12 xl:p-16">
    
    <!-- Header Section (Text Only) -->
    <div class="mb-10 text-center lg:text-left flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6 mt-8">
        <div class="max-w-3xl">
            <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2 text-sm font-black uppercase tracking-widest hover:text-primary transition mb-8">
                &larr; Back to Portfolio
            </a>
            
            <h1 class="text-5xl md:text-7xl lg:text-[90px] font-black uppercase tracking-tighter leading-none mb-6">
                {{ $project->title }}
            </h1>

            <div class="flex gap-3 flex-wrap">
                <span class="bg-black text-white dark:bg-white dark:text-black text-sm font-black uppercase px-4 py-2 tracking-widest">{{ $project->category }}</span>
                @if($project->tags)
                    @foreach(explode(',', $project->tags) as $tag)
                        <span class="border-2 border-black dark:border-white text-sm font-black uppercase px-4 py-2 tracking-widest">{{ trim($tag) }}</span>
                    @endforeach
                @endif
            </div>
            @if($project->tech_stack)
            <div class="flex gap-2 flex-wrap mt-4">
                @foreach(explode(',', $project->tech_stack) as $tech)
                <span class="border-2 border-black dark:border-white text-xs font-black uppercase px-3 py-1 tracking-widest">{{ trim($tech) }}</span>
                @endforeach
            </div>
            @endif

            @if($project->url || $project->github_url)
            <div class="flex gap-3 flex-wrap mt-8">
                @if($project->url)
                <a href="{{ $project->url }}" target="_blank" rel="noopener noreferrer" class="bg-[#FEA201] text-black border-2 border-black px-6 py-3 font-black uppercase tracking-widest text-sm hover:invert transition">
                    Live Demo &#8599;
                </a>
                @endif
                @if($project->github_url)
                <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="border-2 border-black dark:border-white px-6 py-3 font-black uppercase tracking-widest text-sm hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition">
                    Repository &#8599;
                </a>
                @endif
            </div>
            @endif
        </div>

        <div class="text-left lg:text-right mt-6 lg:mt-0">
            <p class="text-sm font-bold uppercase tracking-widest opacity-50 mb-2">Share Project</p>
            <button type="button" class="js-clipboard border-2 border-black dark:border-white px-6 py-3 font-black uppercase tracking-widest text-sm hover:bg-black hover:text-white dark:hover:bg-white dark:hover:text-black transition" data-clipboard-text="{{ url()->current() }}">
                Copy Link
            </button>
        </div>
    </div>

    <!-- Main Project Image -->
    <div class="mb-16 max-w-4xl mx-auto border-4 border-black dark:border-white shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] dark:shadow-[12px_12px_0px_0px_rgba(255,255,255,0.1)] overflow-hidden" data-reveal>
        <a href="{{ image_url($project->image_path) }}" class="project-gallery-link block" data-gallery="project" title="{{ $project->title }}">
            <img src="{{ image_url($project->image_path) }}" alt="{{ $project->title }}" class="w-full h-auto object-cover grayscale hover:grayscale-0 transition duration-1000 block" />
        </a>
    </div>

    @if($project->gallery)
    <div class="max-w-4xl mx-auto mb-16 grid grid-cols-2 md:grid-cols-3 gap-4">
        @foreach($project->gallery as $image)
        <a href="{{ image_url($image) }}" class="project-gallery-link block border-2 border-black dark:border-white overflow-hidden" data-gallery="project" title="{{ $project->title }}">
            <img src="{{ image_url($image) }}" alt="{{ $project->title }}" loading="lazy" class="w-full h-40 md:h-48 object-cover grayscale hover:grayscale-0 transition duration-700">
        </a>
        @endforeach
    </div>
    @endif

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto border-t-4 border-black dark:border-white pt-12 mb-20">
        <article class="prose max-w-none dark:prose-invert prose-lg md:prose-xl prose-headings:font-black prose-headings:uppercase prose-headings:tracking-tighter prose-p:font-medium prose-p:leading-relaxed prose-a:text-primary hover:prose-a:text-black dark:hover:prose-a:text-white prose-img:border-4 prose-img:border-black dark:prose-img:border-white prose-blockquote:border-black dark:prose-blockquote:border-white prose-blockquote:font-black prose-blockquote:text-2xl prose-blockquote:uppercase">
            
            @if($project->full_description)
                {!! $project->full_description !!}
            @else
                <h2 class="text-3xl md:text-4xl font-black uppercase tracking-tighter mb-6">Project Overview</h2>
                <p class="font-medium leading-relaxed opacity-80">{{ $project->short_description }}</p>
            @endif

        </article>
    </div>

    @if($related->count())
    <div class="max-w-[1200px] mx-auto mt-16 border-t-4 border-black dark:border-white pt-10">
        <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter mb-8">More Projects</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($related as $item)
            <a href="{{ route('portfolio.show', $item->public_id) }}" class="group block border-2 border-black dark:border-white">
                <div class="aspect-[16/10] overflow-hidden border-b-2 border-black dark:border-white">
                    <img src="{{ image_url($item->image_path) }}" alt="{{ $item->title }}" loading="lazy" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                </div>
                <div class="p-4">
                    <span class="text-[10px] font-black uppercase tracking-widest opacity-60">{{ $item->category }}</span>
                    <h3 class="text-lg font-black uppercase tracking-tight mt-1">{{ $item->title }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
