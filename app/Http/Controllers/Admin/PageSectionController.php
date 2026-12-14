<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageSectionController extends Controller
{
    public $pages = [
        'home' => 'Home Page',
        'about' => 'About Page',
        'founder' => 'Founder Page',
        'initiatives' => 'Initiatives Page',
        'events' => 'Events Page',
        'gallery' => 'Gallery Page',
        'donate' => 'Donate Page',
        'contact' => 'Contact Page',
    ];

    public function index(Request $request, $pageSlug = 'home')
    {
        if (!array_key_exists($pageSlug, $this->pages)) {
            $pageSlug = 'home';
        }

        $sections = PageSection::where('page_slug', $pageSlug)->orderBy('order')->get();
        $pages = $this->pages;

        return view('admin.pages.index', compact('sections', 'pageSlug', 'pages'));
    }

    public function edit($id)
    {
        $section = PageSection::findOrFail($id);
        $pages = $this->pages;

        return view('admin.pages.edit', compact('section', 'pages'));
    }

    public function update(Request $request, $id)
    {
        $section = PageSection::findOrFail($id);

        $validated = $request->validate([
            'badge' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:500',
            'subtitle' => 'nullable|string',
            'content' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads/sections', 'public');
            $section->image_path = 'storage/' . $path;
        }

        $section->badge = $validated['badge'] ?? null;
        $section->title = $validated['title'] ?? null;
        $section->subtitle = $validated['subtitle'] ?? null;
        $section->content = $validated['content'] ?? null;
        $section->button_text = $validated['button_text'] ?? null;
        $section->button_url = $validated['button_url'] ?? null;
        $section->is_active = $request->has('is_active');

        // Check if structured metadata is submitted
        if ($request->has('metadata_json')) {
            $decoded = json_decode($request->input('metadata_json'), true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $section->metadata = $decoded;
            }
        } elseif ($request->has('meta')) {
            $section->metadata = array_merge($section->metadata ?? [], $request->input('meta'));
        }

        $section->save();

        return redirect()->route('admin.pages.index', ['pageSlug' => $section->page_slug])
            ->with('success', "Section '{$section->section_key}' updated successfully!");
    }
}
