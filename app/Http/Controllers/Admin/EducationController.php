<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Education;
use Illuminate\Support\Facades\Storage;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.educations.index', compact('educations'));
    }

    public function create()
    {
        return view('admin.educations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'year_range' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_present' => 'boolean',
            'sort_order' => 'nullable|integer',
            'logo_file' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ]);

        $validated['is_present'] = $request->has('is_present');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('logo_file')) {
            $path = \App\Support\WebpUpload::store($request->file('logo_file'), 'educations');
            $validated['logo_path'] = 'storage/' . $path;
        }

        unset($validated['logo_file']);

        Education::create($validated);

        return redirect()->route('admin.educations.index')->with('success', 'Education created successfully.');
    }

    public function edit(Education $education)
    {
        return view('admin.educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'year_range' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_present' => 'boolean',
            'sort_order' => 'nullable|integer',
            'logo_file' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ]);

        $validated['is_present'] = $request->has('is_present');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('logo_file')) {
            if ($education->logo_path && !str_starts_with($education->logo_path, 'assets/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $education->logo_path));
            }
            $path = \App\Support\WebpUpload::store($request->file('logo_file'), 'educations');
            $validated['logo_path'] = 'storage/' . $path;
        }

        unset($validated['logo_file']);

        $education->update($validated);

        return redirect()->route('admin.educations.index')->with('success', 'Education updated successfully.');
    }

    public function destroy(Education $education)
    {
        if ($education->logo_path && !str_starts_with($education->logo_path, 'assets/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $education->logo_path));
        }

        $education->delete();

        return redirect()->route('admin.educations.index')->with('success', 'Education deleted successfully.');
    }
}