@extends('layouts.admin')

@section('content')
<div class="mb-8 flex items-center gap-4">
    <a href="{{ route('admin.educations.index') }}" class="w-10 h-10 border-2 border-black flex items-center justify-center hover:bg-black hover:text-white transition">&larr;</a>
    <div>
        <h1 class="text-4xl font-black uppercase tracking-tighter">Edit Education</h1>
    </div>
</div>

<form action="{{ route('admin.educations.update', $education) }}" method="POST" enctype="multipart/form-data" class="space-y-8 bg-white border-2 border-black p-6 md:p-8 rounded-lg shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-black uppercase tracking-widest mb-2">Institution</label>
            <input type="text" name="institution" value="{{ old('institution', $education->institution) }}" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition" required>
            @error('institution') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-black uppercase tracking-widest mb-2">Degree</label>
            <input type="text" name="degree" value="{{ old('degree', $education->degree) }}" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition" required>
            @error('degree') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-black uppercase tracking-widest mb-2">Field of Study (Optional)</label>
            <input type="text" name="field_of_study" value="{{ old('field_of_study', $education->field_of_study) }}" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition">
            @error('field_of_study') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-black uppercase tracking-widest mb-2">Period (e.g. 2018 - 2022)</label>
            <input type="text" name="year_range" value="{{ old('year_range', $education->year_range) }}" placeholder="2018 - 2022" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition" required>
            @error('year_range') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
        </div>

        <div class="col-span-1 md:col-span-2 flex flex-wrap items-center gap-4 mt-2">
            <div class="flex items-center gap-4">
                <input type="checkbox" name="is_present" id="is_present" value="1" {{ old('is_present', $education->is_present) ? 'checked' : '' }} class="w-6 h-6 border-2 border-black text-black focus:ring-black rounded-none">
                <label for="is_present" class="text-sm font-black uppercase tracking-widest">Still studying here?</label>
            </div>
            <div class="flex items-center gap-4">
                <label for="sort_order" class="text-sm font-black uppercase tracking-widest">Sort Order</label>
                <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $education->sort_order) }}" class="w-24 border-2 border-black p-2 focus:ring-0 focus:outline-none focus:border-primary transition">
            </div>
            @error('is_present') <span class="text-red-500 text-xs font-bold w-full">{{ $message }}</span> @enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-black uppercase tracking-widest mb-2">Description (Optional)</label>
        <textarea name="description" rows="4" class="w-full border-2 border-black p-3 focus:ring-0 focus:outline-none focus:border-primary transition">{{ old('description', $education->description) }}</textarea>
        @error('description') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block text-sm font-black uppercase tracking-widest mb-2">Institution Logo (Optional)</label>
        <input type="file" name="logo_file" accept="image/*" class="w-full border-2 border-black p-2 focus:ring-0 focus:outline-none focus:border-primary transition">
        @if($education->logo_path)
            <div class="mt-2 flex items-center gap-4">
                <img src="{{ asset($education->logo_path) }}" class="h-12 border-2 border-black p-1" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                <div class="h-12 w-12 border-2 border-black p-1 bg-gray-200 flex items-center justify-center text-xs font-black text-black uppercase hidden">
                    {{ substr($education->institution, 0, 2) }}
                </div>
                <span class="text-xs font-bold text-gray-500">Current Logo</span>
            </div>
        @endif
        @error('logo_file') <span class="text-red-500 text-xs font-bold">{{ $message }}</span> @enderror
    </div>

    <div class="flex justify-end pt-4">
        <button type="submit" class="bg-black text-white px-8 py-3 text-sm font-black uppercase tracking-widest hover:bg-primary transition shadow-[4px_4px_0px_0px_#ea580c] hover:-translate-y-1 hover:shadow-[6px_6px_0px_0px_#ea580c]">
            Update Education
        </button>
    </div>
</form>
@endsection