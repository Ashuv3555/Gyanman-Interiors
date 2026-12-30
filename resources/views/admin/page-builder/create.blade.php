@extends('layouts.admin')

@section('title', 'Create Section')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Create Section</h2>
            <p class="panel-subtitle">Add a new section to {{ $page->title }} page.</p>
        </div>
        <a href="{{ route('admin.pages.index') }}" class="btn-admin btn-ghost-admin">Back to List</a>
    </div>

    <form method="POST" action="{{ route('admin.pages.sections.store') }}">
        @csrf

        <div class="form-field" style="margin-bottom:1rem">
            <label>Section Key</label>
            <input type="text" name="section_key" value="{{ old('section_key') }}" required
                   placeholder="e.g. hero, featured_services, before_after"
                   hint="Unique key like hero, featured_services, before_after, selected_projects, timeline, testimonials, instagram">
        </div>

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Section Title</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="Section heading">
            </div>
            <div class="form-field">
                <label>Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle') }}" placeholder="Section subheading">
            </div>
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>Section Type</label>
            <input type="text" name="section_type" value="{{ old('section_type', 'block') }}"
                   placeholder="e.g. block, hero, grid, slider">
        </div>

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}">
            </div>
            <div class="checkbox-field">
                <input type="checkbox" id="is_visible" name="is_visible" value="1" {{ old('is_visible', true) ? 'checked' : '' }}>
                <label for="is_visible" style="margin:0;text-transform:none;letter-spacing:0">Visible</label>
            </div>
        </div>

        <div style="margin-top:1.5rem">
            <button type="submit" class="btn-admin btn-primary-admin">Create Section</button>
            <a href="{{ route('admin.pages.index') }}" class="btn-admin btn-ghost-admin">Cancel</a>
        </div>
    </form>
</div>

@endsection
