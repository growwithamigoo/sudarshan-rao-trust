<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Initiative;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InitiativeController extends Controller
{
    public function index()
    {
        $initiatives = Initiative::orderBy('order')->get();
        return view('admin.initiatives.index', compact('initiatives'));
    }

    public function create()
    {
        return view('admin.initiatives.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'target_beneficiaries' => 'nullable|string|max:100',
            'short_description' => 'required|string',
            'full_description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads/initiatives', 'public');
            $validated['image_path'] = 'storage/' . $path;
        }

        Initiative::create($validated);

        return redirect()->route('admin.initiatives.index')->with('success', 'Initiative created successfully!');
    }

    public function edit($id)
    {
        $initiative = Initiative::findOrFail($id);
        return view('admin.initiatives.edit', compact('initiative'));
    }

    public function update(Request $request, $id)
    {
        $initiative = Initiative::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'target_beneficiaries' => 'nullable|string|max:100',
            'short_description' => 'required|string',
            'full_description' => 'nullable|string',
            'order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads/initiatives', 'public');
            $validated['image_path'] = 'storage/' . $path;
        }

        $initiative->update($validated);

        return redirect()->route('admin.initiatives.index')->with('success', 'Initiative updated successfully!');
    }

    public function destroy($id)
    {
        $initiative = Initiative::findOrFail($id);
        $initiative->delete();

        return redirect()->route('admin.initiatives.index')->with('success', 'Initiative deleted successfully!');
    }
}
