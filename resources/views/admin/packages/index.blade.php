@extends('layouts.admin')

@section('title', 'Packages')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Packages</h2>
            <p class="panel-subtitle">Pricing tiers shown on the Process page.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.packages.store') }}" class="mb-2">
        @csrf
        <div class="form-row cols-2">
            <div class="form-field" style="margin:0">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Essential">
            </div>
            <div class="form-field" style="margin:0">
                <label>Price Label</label>
                <input type="text" name="price_label" value="{{ old('price_label') }}" placeholder="e.g. ₹ 800 / sq.ft.*">
            </div>
        </div>
        <div class="form-row cols-2">
            <div class="form-field" style="margin:0">
                <label>Audience Text</label>
                <input type="text" name="audience_text" value="{{ old('audience_text') }}" placeholder="Best for: 2–3 BHK apartments">
            </div>
            <div class="form-field" style="margin:0">
                <label>Badge Text (optional)</label>
                <input type="text" name="badge_text" value="{{ old('badge_text') }}" placeholder="e.g. Most Popular">
            </div>
        </div>
        <div class="form-field mt-1">
            <label>Features (comma separated)</label>
            <textarea name="features" rows="2" placeholder="3D renders, Modular kitchen, Site supervision">{{ old('features') }}</textarea>
        </div>
        <div class="checkbox-field mt-1">
            <input type="checkbox" id="is_popular" name="is_popular" value="1">
            <label for="is_popular" style="margin:0;text-transform:none;letter-spacing:0">Mark as Popular (highlight)</label>
        </div>
        <button type="submit" class="btn-admin btn-primary-admin mt-1">Add Package</button>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>Name</th><th>Price</th><th>Popular</th><th>Active</th><th style="text-align:right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($packages as $package)
                    <tr>
                        <td><strong>{{ $package->name }}</strong><br><small class="text-muted">{{ $package->audience_text }}</small></td>
                        <td>{{ $package->price_label }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.packages.update', $package) }}" class="inline-form">
                                @csrf @method('PUT')
                                <input type="hidden" name="name" value="{{ $package->name }}">
                                <input type="hidden" name="price_label" value="{{ $package->price_label }}">
                                <input type="hidden" name="audience_text" value="{{ $package->audience_text }}">
                                <input type="hidden" name="badge_text" value="{{ $package->badge_text }}">
                                <input type="hidden" name="features" value="{{ implode(', ', $package->features ?? []) }}">
                                <input type="hidden" name="whatsapp_template" value="{{ $package->whatsapp_template }}">
                                <input type="hidden" name="is_active" value="{{ $package->is_active ? 1 : 0 }}">
                                <input type="hidden" name="is_popular" value="{{ $package->is_popular ? '' : 1 }}">
                                <button type="submit" class="badge-admin {{ $package->is_popular ? 'badge-burgundy' : 'badge-gray' }}" style="border:none;cursor:pointer">
                                    {{ $package->is_popular ? 'Popular' : 'Make Popular' }}
                                </button>
                            </form>
                        </td>
                        <td><span class="badge-admin {{ $package->is_active ? 'badge-green' : 'badge-gray' }}">{{ $package->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td style="text-align:right">
                            <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" class="inline-form" data-confirm="Delete this package?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-admin btn-danger-admin btn-sm-admin">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted" style="text-align:center;padding:2rem">No packages.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
