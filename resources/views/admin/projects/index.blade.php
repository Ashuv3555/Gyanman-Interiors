@extends('layouts.admin')

@section('title', 'Projects')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Projects</h2>
            <p class="panel-subtitle">Manage the portfolio projects shown on the site.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn-admin btn-primary-admin">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Project
        </a>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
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
                    <tr>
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
                    <tr><td colspan="7" class="text-muted" style="text-align:center;padding:2rem">No projects yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
