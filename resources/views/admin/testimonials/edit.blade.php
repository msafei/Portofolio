@extends('layouts.admin')

@section('content')
<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('admin.testimonials.index') }}" class="w-10 h-10 border-2 border-black flex items-center justify-center hover:bg-black hover:text-white transition">&larr;</a>
    <div>
        <h1 class="text-4xl font-black uppercase tracking-tighter">Edit Testimonial</h1>
    </div>
</div>

<form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="space-y-8 bg-white border-2 border-black p-6 md:p-8 rounded-lg shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-black uppercase tracking-widest mb-2">Name</label>
            <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition" required>
            @error('name') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-black uppercase tracking-widest mb-2">Role / Company</label>
            <input type="text" name="role" value="{{ old('role', $testimonial->role) }}" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition" required>
            @error('role') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-black uppercase tracking-widest mb-2">Rating</label>
            <select name="rating" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition">
                @foreach([5,4,3,2,1] as $r)
                    <option value="{{ $r }}" {{ old('rating', $testimonial->rating) == $r ? 'selected' : '' }}>{{ $r }} / 5</option>
                @endforeach
            </select>
            @error('rating') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center gap-4 pt-8">
            <div class="flex items-center gap-4">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $testimonial->is_featured) ? 'checked' : '' }} class="w-6 h-6 border-2 border-black text-black focus:ring-black rounded-none">
                <label for="is_featured" class="text-sm font-black uppercase tracking-widest">Featured?</label>
            </div>
            <div class="flex items-center gap-4">
                <label for="sort_order" class="text-sm font-black uppercase tracking-widest">Sort Order</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $testimonial->sort_order) }}" class="w-24 border-2 border-black p-2 focus:ring-0 focus:outline-none focus:border-primary transition">
            </div>
        </div>
    </div>

    <div>
        <label class="block text-sm font-black uppercase tracking-widest mb-2">Quote</label>
        <textarea name="quote" rows="4" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition" required>{{ old('quote', $testimonial->quote) }}</textarea>
        @error('quote') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block text-sm font-black uppercase tracking-widest mb-2">Avatar (Optional)</label>
        <input type="file" name="avatar_file" accept="image/*" class="w-full border-2 border-black p-2 focus:ring-0 focus:outline-none focus:border-primary transition">
        @if($testimonial->avatar_path)
            <div class="mt-2 flex items-center gap-4">
                <img src="{{ asset($testimonial->avatar_path) }}" class="h-12 border-2 border-black p-1" onerror="this.style.display='none';">
                <span class="text-xs font-bold text-gray-500">Current Avatar</span>
            </div>
        @endif
        @error('avatar_file') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
    </div>

    <div class="flex justify-end pt-4">
        <button type="submit" class="bg-black text-white px-8 py-3 text-sm font-black uppercase tracking-widest hover:bg-primary transition shadow-[4px_4px_0px_0px_#ea580c] hover:-translate-y-1 hover:shadow-[6px_6px_0px_0px_#ea580c]">
            Update Testimonial
        </button>
    </div>
</form>
@endsection