@extends('layouts.admin')

@section('title', $project->exists ? 'Edit Project' : 'Add Project')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">{{ $project->exists ? 'Edit Project' : 'Add New Project' }}</h2>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="btn-admin btn-ghost-admin">Back to List</a>
    </div>

    <form method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" enctype="multipart/form-data">
        @csrf
        @if($project->exists) @method('PUT') @endif

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required>
            </div>
            <div class="form-field">
                <label>Category</label>
                <select name="category_id">
                    <option value="">— Select —</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (old('category_id', $project->category_id) == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row cols-2">
            <div class="form-field">
                <label>City</label>
                <input type="text" name="city" value="{{ old('city', $project->city) }}">
            </div>
            <div class="form-field">
                <label>Area (sq.ft.)</label>
                <input type="text" name="area_sqft" value="{{ old('area_sqft', $project->area_sqft) }}" placeholder="e.g. 3,200 sq.ft.">
            </div>
        </div>

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Style Tag</label>
                <input type="text" name="style_tag" value="{{ old('style_tag', $project->style_tag) }}" placeholder="e.g. Contemporary">
            </div>
            <div class="form-field">
                <label>Completion Time</label>
                <input type="text" name="completion_time" value="{{ old('completion_time', $project->completion_time) }}" placeholder="e.g. 5 months">
            </div>
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>Brief / Description</label>
            <textarea name="brief" rows="3">{{ old('brief', $project->brief) }}</textarea>
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>Cover Image (upload photo)</label>
            <input type="file" name="cover_image" accept="image/*">
            @if($project->exists && $project->cover_image_id)
                <div style="margin-top:0.5rem">
                    <img src="{{ asset('storage/' . $project->coverImage->path) }}" alt="Current cover" style="max-width:200px;max-height:150px;object-fit:cover;border:1px solid var(--border);border-radius:8px">
                    <p class="hint" style="margin-top:0.4rem;font-size:0.75rem">Current cover image. Upload a new one to replace.</p>
                </div>
            @else
                <div class="hint" style="margin-top:0.4rem;font-size:0.75rem">Upload a cover photo. If empty, a category default image is shown.</div>
            @endif
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>Materials (comma separated)</label>
            <input type="text" name="materials" value="{{ old('materials', implode(', ', $project->materials ?? [])) }}" placeholder="Italian marble, Teak veneer">
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>Gallery Image URLs (comma separated)</label>
            <textarea name="gallery" rows="2" placeholder="https://images.unsplash.com/...">{{ old('gallery', implode(', ', $project->gallery ?? [])) }}</textarea>
            <div class="hint">Paste Unsplash or hosted image URLs. Leave empty to use a category default.</div>
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>WhatsApp Template</label>
            <textarea name="whatsapp_template" rows="2">{{ old('whatsapp_template', $project->whatsapp_template) }}</textarea>
            <div class="hint">Variables: {project_title}, {project_city}</div>
        </div>

        <div style="display:flex;gap:1.5rem;margin-bottom:1.5rem;flex-wrap:wrap">
            <div class="checkbox-field">
                <input type="checkbox" id="is_published" name="is_published" value="1" {{ $project->is_published ?? true ? 'checked' : '' }}>
                <label for="is_published" style="margin:0;text-transform:none;letter-spacing:0">Published</label>
            </div>
            <div class="checkbox-field">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ $project->is_featured ?? false ? 'checked' : '' }}>
                <label for="is_featured" style="margin:0;text-transform:none;letter-spacing:0">Featured (show on Home)</label>
            </div>
        </div>

        <button type="submit" class="btn-admin btn-primary-admin">
            {{ $project->exists ? 'Update Project' : 'Create Project' }}
        </button>
    </form>
</div>

@endsection
