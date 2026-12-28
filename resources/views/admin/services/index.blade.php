@extends('layouts.admin')

@section('title', 'Services')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Services</h2>
            <p class="panel-subtitle">Manage the interior services shown on the site.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn-admin btn-primary-admin">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Service
        </a>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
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
                    <tr>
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
                    <tr><td colspan="6" class="text-muted" style="text-align:center;padding:2rem">No services yet. Add your first service.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
