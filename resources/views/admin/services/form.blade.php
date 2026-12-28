@extends('layouts.admin')

@section('title', $service->exists ? 'Edit Service' : 'Add Service')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">{{ $service->exists ? 'Edit Service' : 'Add New Service' }}</h2>
            <p class="panel-subtitle">Fields marked required must be filled.</p>
        </div>
        <a href="{{ route('admin.services.index') }}" class="btn-admin btn-ghost-admin">Back to List</a>
    </div>

    <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
        @csrf
        @if($service->exists) @method('PUT') @endif

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Title *</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" required>
            </div>
            <div class="form-field">
                <label>Category</label>
                <input type="text" name="category" value="{{ old('category', $service->category) }}" placeholder="e.g. Residential">
            </div>
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>Short Description</label>
            <textarea name="short_description" rows="2">{{ old('short_description', $service->short_description) }}</textarea>
        </div>

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Timeline Text</label>
                <input type="text" name="timeline_text" value="{{ old('timeline_text', $service->timeline_text) }}" placeholder="e.g. 8–12 weeks">
            </div>
            <div class="form-field">
                <label>Starting Price Text</label>
                <input type="text" name="starting_price_text" value="{{ old('starting_price_text', $service->starting_price_text) }}" placeholder="e.g. ₹800/sq.ft.*">
            </div>
        </div>

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Variants (comma separated)</label>
                <input type="text" name="variants" value="{{ old('variants', implode(', ', $service->variants ?? [])) }}" placeholder="2BHK, 3BHK, Villas">
            </div>
            <div class="form-field">
                <label>Deliverables (comma separated)</label>
                <input type="text" name="deliverables" value="{{ old('deliverables', implode(', ', $service->deliverables ?? [])) }}" placeholder="3D renders, Material palette">
            </div>
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>WhatsApp Template</label>
            <textarea name="whatsapp_template" rows="2" placeholder="Use {service_name} as placeholder">{{ old('whatsapp_template', $service->whatsapp_template) }}</textarea>
            <div class="hint">Variables: {service_name}</div>
        </div>

        <div style="display:flex;gap:1.5rem;margin-bottom:1.5rem;flex-wrap:wrap">
            <div class="checkbox-field">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ $service->is_active ?? true ? 'checked' : '' }}>
                <label for="is_active" style="margin:0;text-transform:none;letter-spacing:0">Active</label>
            </div>
            <div class="checkbox-field">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ $service->is_featured ?? false ? 'checked' : '' }}>
                <label for="is_featured" style="margin:0;text-transform:none;letter-spacing:0">Featured (show on Home)</label>
            </div>
        </div>

        <button type="submit" class="btn-admin btn-primary-admin">
            {{ $service->exists ? 'Update Service' : 'Create Service' }}
        </button>
    </form>
</div>

@endsection
