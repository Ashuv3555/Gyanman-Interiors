@extends('layouts.admin')

@section('title', 'Services')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Services</h2>
            <p class="panel-subtitle">Drag rows to reorder. Order is reflected on the site.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn-admin btn-primary-admin">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Service
        </a>
    </div>

    <div class="table-wrap">
        <table class="admin-table sortable-table" id="servicesSortable">
            <thead>
                <tr>
                    <th style="width:40px">Order</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Timeline</th>
                    <th>Featured</th>
                    <th>Active</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                    <tr data-id="{{ $service->id }}">
                        <td>
                            <span class="drag-handle" style="cursor:move;color:#6b7280;padding:0 8px">☰</span>
                            <span style="font-size:0.8rem;color:#9ca3af">{{ $loop->iteration }}</span>
                        </td>
                        <td><strong>{{ $service->title }}</strong></td>
                        <td><span class="badge-admin badge-blue">{{ $service->category }}</span></td>
                        <td>{{ $service->timeline_text }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.services.toggle-featured', $service) }}" class="inline-form">
                                @csrf
                                <button type="submit" class="badge-admin {{ $service->is_featured ? 'badge-yellow' : 'badge-gray' }}" style="border:none;cursor:pointer">
                                    {{ $service->is_featured ? 'Featured' : 'Standard' }}
                                </button>
                            </form>
                        </td>
                        <td><span class="badge-admin {{ $service->is_active ? 'badge-green' : 'badge-gray' }}">{{ $service->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td style="text-align:right;white-space:nowrap">
                            <a href="{{ route('admin.services.edit', $service) }}" class="btn-admin btn-ghost-admin btn-sm-admin">Edit</a>
                            <form method="POST" action="{{ route('admin.services.duplicate', $service) }}" class="inline-form">
                                @csrf
                                <button type="submit" class="btn-admin btn-ghost-admin btn-sm-admin">Duplicate</button>
                            </form>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline-form" data-confirm="Delete this service?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-admin btn-danger-admin btn-sm-admin">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted" style="text-align:center;padding:2rem">No services yet. Add your first service.</td></tr>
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
        var el = document.getElementById('servicesSortable');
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

                fetch('{{ route('admin.services.reorder') }}', {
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
                        // Update order numbers visually
                        rows.forEach(function(row, idx) {
                            var numCell = row.querySelector('td span[style*="font-size:0.8rem"]');
                            if (numCell) numCell.textContent = idx + 1;
                        });
                    }
                }).catch(function(err) {
                    console.error('Reorder failed', err);
                    alert('Failed to save order. Please try again.');
                    sortable.sort(order); // revert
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
