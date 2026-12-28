@extends('layouts.admin')

@section('title', 'Testimonials')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Testimonials</h2>
            <p class="panel-subtitle">Client reviews shown on the Home page.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.testimonials.store') }}" class="mb-2">
        @csrf
        <div class="form-row cols-2">
            <div class="form-field" style="margin:0">
                <label>Client Name</label>
                <input type="text" name="client_name" value="{{ old('client_name') }}" required>
            </div>
            <div class="form-field" style="margin:0">
                <label>Location</label>
                <input type="text" name="location" value="{{ old('location') }}" placeholder="e.g. Bandra, Mumbai">
            </div>
        </div>
        <div class="form-row cols-2">
            <div class="form-field" style="margin:0">
                <label>Rating (1–5)</label>
                <input type="number" name="rating" min="1" max="5" value="{{ old('rating', 5) }}" required>
            </div>
            <div class="form-field" style="margin:0">
                <label>Project Label</label>
                <input type="text" name="project_label" value="{{ old('project_label') }}" placeholder="e.g. 3BHK Apartment">
            </div>
        </div>
        <div class="form-field mt-1">
            <label>Quote</label>
            <textarea name="quote" rows="2" required>{{ old('quote') }}</textarea>
        </div>
        <button type="submit" class="btn-admin btn-primary-admin mt-1">Add Testimonial</button>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>Client</th><th>Rating</th><th>Quote</th><th>Active</th><th style="text-align:right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($testimonials as $testimonial)
                    @php $formId = 'testi-edit-' . $testimonial->id; @endphp
                    <tr>
                        <td>
                            <form id="{{ $formId }}" method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" style="display:none">
                                @csrf @method('PUT')
                            </form>
                            <strong>{{ $testimonial->client_name }}</strong><br>
                            <small class="text-muted">{{ $testimonial->location }}</small>
                        </td>
                        <td>
                            <input type="number" name="rating" min="1" max="5" value="{{ $testimonial->rating }}" form="{{ $formId }}" style="width:60px;padding:0.4rem;border:1px solid var(--admin-border);border-radius:6px">
                        </td>
                        <td>
                            <input type="hidden" name="client_name" value="{{ $testimonial->client_name }}" form="{{ $formId }}">
                            <input type="hidden" name="location" value="{{ $testimonial->location }}" form="{{ $formId }}">
                            <textarea name="quote" rows="2" form="{{ $formId }}" style="width:100%;padding:0.4rem 0.6rem;border:1px solid var(--admin-border);border-radius:6px">{{ $testimonial->quote }}</textarea>
                        </td>
                        <td>
                            <input type="hidden" name="project_label" value="{{ $testimonial->project_label }}" form="{{ $formId }}">
                            <input type="checkbox" name="is_active" value="1" form="{{ $formId }}" {{ $testimonial->is_active ? 'checked' : '' }}>
                        </td>
                        <td style="text-align:right;white-space:nowrap">
                            <button type="submit" form="{{ $formId }}" class="btn-admin btn-ghost-admin btn-sm-admin">Save</button>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" class="inline-form" data-confirm="Delete this testimonial?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-admin btn-danger-admin btn-sm-admin">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted" style="text-align:center;padding:2rem">No testimonials.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
