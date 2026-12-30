@extends('layouts.admin')

@section('title', 'Edit Section — {{ $section->section_key }}')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Edit Section</h2>
            <p class="panel-subtitle">
                <strong>{{ $section->page->title }}</strong> → <span class="badge-admin badge-gray">{{ $section->section_key }}</span> (type: {{ $section->section_type }})
            </p>
        </div>
        <a href="{{ route('admin.pages.index') }}" class="btn-admin btn-ghost-admin">Back to List</a>
    </div>

    <form method="POST" action="{{ route('admin.pages.sections.update', $section) }}">
        @csrf @method('PUT')

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Section Title</label>
                <input type="text" name="title" value="{{ old('title', $section->title ?? '') }}" placeholder="Section heading">
            </div>
            <div class="form-field">
                <label>Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $section->subtitle ?? '') }}" placeholder="Subheading text">
            </div>
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>Content (HTML allowed)</label>
            <textarea name="content" rows="6" style="width:100%;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:0.85rem">{{ old('content', $section->payload['content'] ?? '') }}</textarea>
            <div class="hint">You can use HTML tags like <code>&lt;h2&gt;</code>, <code>&lt;p&gt;</code>, <code>&lt;ul&gt;</code>, <code>&lt;br&gt;</code>.</div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3 class="panel-title" style="font-size:1rem">Typography &amp; Colors</h3>
                    <p class="panel-subtitle">Changes apply to this section only.</p>
                </div>
            </div>

            <div class="form-row cols-3">
                <div class="form-field">
                    <label>Font Family</label>
                    <select name="font_family">
                        <option value="">Default (theme)</option>
                        <option value="Playfair Display" {{ old('font_family', $section->payload['styles']['font_family'] ?? '') === 'Playfair Display' ? 'selected' : '' }}>Playfair Display (Serif)</option>
                        <option value="Plus Jakarta Sans" {{ old('font_family', $section->payload['styles']['font_family'] ?? '') === 'Plus Jakarta Sans' ? 'selected' : '' }}>Plus Jakarta Sans (Sans)</option>
                        <option value="Georgia" {{ old('font_family', $section->payload['styles']['font_family'] ?? '') === 'Georgia' ? 'selected' : '' }}>Georgia</option>
                        <option value="Inter" {{ old('font_family', $section->payload['styles']['font_family'] ?? '') === 'Inter' ? 'selected' : '' }}>Inter</option>
                    </select>
                </div>
                <div class="form-field">
                    <label>Font Size</label>
                    <input type="text" name="font_size" value="{{ old('font_size', $section->payload['styles']['font_size'] ?? '') }}" placeholder="e.g. 1.25rem or 20px">
                    <div class="hint">Use px, rem, or em units.</div>
                </div>
                <div class="form-field">
                    <label>Font Weight</label>
                    <select name="font_weight">
                        <option value="">Default</option>
                        <option value="400" {{ old('font_weight', $section->payload['styles']['font_weight'] ?? '') === '400' ? 'selected' : '' }}>400 Normal</option>
                        <option value="500" {{ old('font_weight', $section->payload['styles']['font_weight'] ?? '') === '500' ? 'selected' : '' }}>500 Medium</option>
                        <option value="600" {{ old('font_weight', $section->payload['styles']['font_weight'] ?? '') === '600' ? 'selected' : '' }}>600 Semi-bold</option>
                        <option value="700" {{ old('font_weight', $section->payload['styles']['font_weight'] ?? '') === '700' ? 'selected' : '' }}>700 Bold</option>
                        <option value="800" {{ old('font_weight', $section->payload['styles']['font_weight'] ?? '') === '800' ? 'selected' : '' }}>800 Extra-bold</option>
                    </select>
                </div>
            </div>

            <div class="form-row cols-2">
                <div class="form-field">
                    <label>Text Color</label>
                    <input type="color" name="text_color" value="{{ old('text_color', $section->payload['styles']['text_color'] ?? '#111827') }}">
                </div>
                <div class="form-field">
                    <label>Background Color</label>
                    <input type="color" name="bg_color" value="{{ old('bg_color', $section->payload['styles']['bg_color'] ?? '') }}" placeholder="Leave transparent">
                    <div class="hint">Leave empty for transparent.</div>
                </div>
            </div>
        </div>

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}">
            </div>
            <div class="checkbox-field">
                <input type="checkbox" id="is_visible" name="is_visible" value="1" {{ $section->is_visible ? 'checked' : '' }}>
                <label for="is_visible" style="margin:0;text-transform:none;letter-spacing:0">Section Visible</label>
            </div>
        </div>

        <div style="margin-top:1.5rem">
            <button type="submit" class="btn-admin btn-primary-admin">Save Section</button>
            <a href="{{ route('admin.pages.index') }}" class="btn-admin btn-ghost-admin">Cancel</a>
        </div>
    </form>
</div>

@endsection
