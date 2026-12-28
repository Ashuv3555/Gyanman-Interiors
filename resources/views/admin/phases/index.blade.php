@extends('layouts.admin')

@section('title', 'Process Phases')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Process Phases</h2>
            <p class="panel-subtitle">The step-by-step timeline shown on the Process page.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.phases.store') }}" class="mb-2">
        @csrf
        <div class="form-row cols-2">
            <div class="form-field" style="margin:0">
                <label>Step Number</label>
                <input type="number" name="step_number" min="1" value="{{ old('step_number', ($phases->max('step_number') ?? 0) + 1) }}" required>
            </div>
            <div class="form-field" style="margin:0">
                <label>Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
            </div>
        </div>
        <div class="form-field mt-1">
            <label>Description</label>
            <textarea name="description" rows="2">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn-admin btn-primary-admin mt-1">Add Phase</button>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Title</th><th>Description</th><th>Active</th><th style="text-align:right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($phases as $phase)
                    @php $formId = 'phase-edit-' . $phase->id; @endphp
                    <tr>
                        <td>
                            {{-- Hidden form definition (associated via form attribute) --}}
                            <form id="{{ $formId }}" method="POST" action="{{ route('admin.phases.update', $phase) }}" style="display:none">
                                @csrf
                                @method('PUT')
                            </form>
                            <input type="number" name="step_number" value="{{ $phase->step_number }}" form="{{ $formId }}" style="width:60px;padding:0.4rem;border:1px solid var(--admin-border);border-radius:6px">
                        </td>
                        <td>
                            <input type="text" name="title" value="{{ $phase->title }}" form="{{ $formId }}" style="width:100%;padding:0.4rem 0.6rem;border:1px solid var(--admin-border);border-radius:6px">
                        </td>
                        <td>
                            <textarea name="description" rows="1" form="{{ $formId }}" style="width:100%;padding:0.4rem 0.6rem;border:1px solid var(--admin-border);border-radius:6px">{{ $phase->description }}</textarea>
                        </td>
                        <td>
                            <label class="checkbox-field" style="margin:0">
                                <input type="checkbox" name="is_active" value="1" form="{{ $formId }}" {{ $phase->is_active ? 'checked' : '' }}>
                            </label>
                        </td>
                        <td style="text-align:right;white-space:nowrap">
                            <button type="submit" form="{{ $formId }}" class="btn-admin btn-ghost-admin btn-sm-admin">Save</button>
                            <form method="POST" action="{{ route('admin.phases.destroy', $phase) }}" class="inline-form" data-confirm="Delete this phase?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-admin btn-danger-admin btn-sm-admin">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted" style="text-align:center;padding:2rem">No phases.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
