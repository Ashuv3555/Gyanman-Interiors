<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;

class PageBuilderController extends Controller
{
    public function index()
    {
        $pages = Page::with('sections')->orderBy('sort_order')->get();
        return view('admin.page-builder.index', compact('pages'));
    }

    public function edit(PageSection $section)
    {
        $section->load('page');
        return view('admin.page-builder.edit', compact('section'));
    }

    public function update(Request $request, PageSection $section)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'font_family' => ['nullable', 'string', 'max:60'],
            'font_size' => ['nullable', 'string', 'max:20'],
            'font_weight' => ['nullable', 'string', 'max:10'],
            'text_color' => ['nullable', 'string', 'max:20'],
            'bg_color' => ['nullable', 'string', 'max:20'],
            'is_visible' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $payload = $section->payload;

        if (isset($validated['title'])) $payload['title'] = $validated['title'];
        if (isset($validated['subtitle'])) $payload['subtitle'] = $validated['subtitle'];
        if (isset($validated['content'])) $payload['content'] = $validated['content'];

        $payload['styles'] = array_filter([
            'font_family' => $validated['font_family'] ?? '',
            'font_size' => $validated['font_size'] ?? '',
            'font_weight' => $validated['font_weight'] ?? '',
            'text_color' => $validated['text_color'] ?? '',
            'bg_color' => $validated['bg_color'] ?? '',
        ], fn($v) => $v !== '' && $v !== null);

        $section->update([
            'title' => $validated['title'] ?? $section->title,
            'subtitle' => $validated['subtitle'] ?? $section->subtitle,
            'payload_json' => json_encode($payload),
            'is_visible' => $request->boolean('is_visible', $section->is_visible),
            'sort_order' => $validated['sort_order'] ?? $section->sort_order,
        ]);

        return back()->with('success', 'Section updated successfully.');
    }

    public function destroy(PageSection $section)
    {
        $section->delete();
        return back()->with('success', 'Section deleted.');
    }
}
