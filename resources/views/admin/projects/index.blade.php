@extends('layouts.admin')

@section('title', 'Projects')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Projects</h2>
            <p class="panel-subtitle">Drag rows to reorder. Order is reflected on the site.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn-admin btn-primary-admin">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Project
        </a>
    </div>

    <div class="table-wrap">
        <table class="admin-table sortable-table" id="projectsSortable">
            <thead>
                <tr>
                    <th style="width:40px">Order</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>City</th>
                    <th>Area</th>
                    <th>Style</th>
                    <th>Published</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    <tr data-id="{{ $project->id }}">
                        <td>
                            <span class="drag-handle" style="cursor:move;color:#6b7280;padding:0 8px">☰</span>
                            <span style="font-size:0.8rem;color:#9ca3af">{{ $loop->iteration }}</span>
                        </td>
                        <td><strong>{{ $project->title }}</strong></td>
                        <td><span class="badge-admin badge-blue">{{ $project->category?->name ?? '—' }}</span></td>
                        <td>{{ $project->city }}</td>
                        <td>{{ $project->area_sqft }}</td>
                        <td>{{ $project->style_tag }}</td>
                        <td><span class="badge-admin {{ $project->is_published ? 'badge-green' : 'badge-gray' }}">{{ $project->is_published ? 'Published' : 'Draft' }}</span></td>
                        <td style="text-align:right;white-space:nowrap">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="btn-admin btn-ghost-admin btn-sm-admin">Edit</a>
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="inline-form" data-confirm="Delete this project?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-admin btn-danger-admin btn-sm-admin">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-muted" style="text-align:center;padding:2rem">No projects yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    (function() {
        var el = document.getElementById('projectsSortable');
        if (!el) return;

        var sortable = Sortable.create(el.querySelector('tbody'), {
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            onEnd: function(evt) {
                var rows = el.querySelectorAll('tbody tr[data-id]');
                var order = [];
                rows.forEach(function(row) {
                    order.push(row.getAttribute('data-id'));
                });

                fetch('{{ route('admin.projects.reorder') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ order: order })
                }).then(function(res) {
                    return res.json();
                }).then(function(data) {
                    if (data.success) {
                        rows.forEach(function(row, idx) {
                            var numCell = row.querySelector('td span[style*="font-size:0.8rem"]');
                            if (numCell) numCell.textContent = idx + 1;
                        });
                    }
                }).catch(function(err) {
                    console.error('Reorder failed', err);
                    alert('Failed to save order. Please try again.');
                    sortable.sort(order);
                });
            }
        });
    })();
</script>
<style>
    .sortable-ghost { opacity: 0.4; background: #f3f4f6; border: 2px dashed #1d4ed8; }
    .sortable-chosen { background: #fef3c7; }
    .drag-handle { user-select: none; }
    .sortable-table tbody tr { cursor: default; }
    .sortable-table tbody tr td { cursor: default; }
    .sortable-table tbody tr .drag-handle { cursor: move; }
    .sortable-table tbody tr a, .sortable-table tbody tr button, .sortable-table tbody tr input, .sortable-table tbody tr select { cursor: pointer; }
</style>
@endpush