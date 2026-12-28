@extends('layouts.admin')

@section('title', 'Project Categories')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Project Categories</h2>
            <p class="panel-subtitle">These appear as filter tabs on the Projects page.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.categories.store') }}" style="display:flex;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap">
        @csrf
        <div class="form-field" style="flex:1;min-width:200px;margin:0">
            <input type="text" name="name" placeholder="New category name" required>
        </div>
        <button type="submit" class="btn-admin btn-primary-admin">Add Category</button>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>Name</th><th>Slug</th><th>Projects</th><th style="text-align:right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>
                            <form method="POST" action="{{ route('admin.categories.update', $category) }}" style="display:flex;gap:0.5rem">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $category->name }}" style="padding:0.4rem 0.6rem;border:1px solid var(--admin-border);border-radius:6px">
                                <button type="submit" class="btn-admin btn-ghost-admin btn-sm-admin">Save</button>
                            </form>
                        </td>
                        <td><code style="font-size:0.8rem">{{ $category->slug }}</code></td>
                        <td><span class="badge-admin badge-blue">{{ $category->projects_count }}</span></td>
                        <td style="text-align:right">
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline-form" data-confirm="Delete this category? Projects will keep their data but lose the category.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-admin btn-danger-admin btn-sm-admin">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted" style="text-align:center;padding:2rem">No categories.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
