@extends('layouts.admin')

@section('content')
<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('admin.services.index') }}" class="w-10 h-10 border-2 border-black flex items-center justify-center hover:bg-black hover:text-white transition">&larr;</a>
    <div>
        <h1 class="text-4xl font-black uppercase tracking-tighter">Edit Service</h1>
    </div>
</div>

<form action="{{ route('admin.services.update', $service) }}" method="POST" class="space-y-8 bg-white border-2 border-black p-6 md:p-8 rounded-lg shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="md:col-span-2">
            <label class="block text-sm font-black uppercase tracking-widest mb-2">Title</label>
            <input type="text" name="title" value="{{ old('title', $service->title) }}" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition" required>
            @error('title') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center gap-4">
            <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $service->is_featured) ? 'checked' : '' }} class="w-6 h-6 border-2 border-black text-black focus:ring-black rounded-none">
            <label for="is_featured" class="text-sm font-black uppercase tracking-widest">Featured?</label>
        </div>
        <div class="flex items-center gap-4">
            <label for="sort_order" class="text-sm font-black uppercase tracking-widest">Sort Order</label>
            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $service->sort_order) }}" class="w-24 border-2 border-black p-2 focus:ring-0 focus:outline-none focus:border-primary transition">
        </div>
    </div>

    <div>
        <label class="block text-sm font-black uppercase tracking-widest mb-2">Description (Optional)</label>
        <textarea name="description" rows="3" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition">{{ old('description', $service->description) }}</textarea>
        @error('description') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block text-sm font-black uppercase tracking-widest mb-2">SVG Icon (Optional, raw inline SVG)</label>
        <textarea name="svg_icon" rows="4" class="w-full border-2 border-black p-3 font-mono text-xs focus:ring-0 focus:outline-none focus:border-primary transition">{{ old('svg_icon', $service->svg_icon) }}</textarea>
        @if($service->svg_icon)
            <div class="mt-2 flex items-center gap-4">
                <div class="w-10 h-10 border-2 border-black p-1 [&>svg]:w-full [&>svg]:h-full">{!! $service->svg_icon !!}</div>
                <span class="text-xs font-bold text-gray-500">Current Icon</span>
            </div>
        @endif
        @error('svg_icon') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
    </div>

    <div class="flex justify-end pt-4">
        <button type="submit" class="bg-black text-white px-8 py-3 text-sm font-black uppercase tracking-widest hover:bg-primary transition shadow-[4px_4px_0px_0px_#ea580c] hover:-translate-y-1 hover:shadow-[6px_6px_0px_0px_#ea580c]">
            Update Service
        </button>
    </div>
</form>
@endsection