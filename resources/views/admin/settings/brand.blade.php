@extends('layouts.admin')

@section('title', 'Brand Settings')

@section('content')

@php
    $brand = \App\Models\SiteSetting::allGrouped();
@endphp

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Brand Settings</h2>
            <p class="panel-subtitle">Brand name, tagline, copyright, and social links.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.brand.update') }}">
        @csrf
        @method('PUT')

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Brand Name</label>
                <input type="text" name="name" value="{{ old('name', $brand['brand']['name'] ?? 'Gyanman Interiors') }}" required>
            </div>
            <div class="form-field">
                <label>Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $brand['brand']['tagline'] ?? 'Key to your Heaven Place') }}">
            </div>
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>Copyright Text</label>
            <input type="text" name="copyright" value="{{ old('copyright', $brand['brand']['copyright'] ?? '© 2026 Gyanman Interiors. All rights reserved.') }}">
        </div>

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Instagram URL</label>
                <input type="url" name="instagram_url" value="{{ old('instagram_url', $brand['brand']['instagram_url'] ?? '') }}">
            </div>
            <div class="form-field">
                <label>Instagram Handle</label>
                <input type="text" name="instagram_handle" value="{{ old('instagram_handle', $brand['brand']['instagram_handle'] ?? '@gyanman_interiors') }}">
            </div>
        </div>

        <button type="submit" class="btn-admin btn-primary-admin">Save Brand Settings</button>
    </form>
</div>

@endsection
