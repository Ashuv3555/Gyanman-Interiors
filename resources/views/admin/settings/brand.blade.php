@extends('layouts.admin')

@section('title', 'Brand Settings')

@section('content')

@php
    $brand = \App\Models\SiteSetting::allGrouped();
    $logoLight = \App\Models\SiteSetting::get('brand', 'logo_light', '');
    $logoDark = \App\Models\SiteSetting::get('brand', 'logo_dark', '');
    $favicon = \App\Models\SiteSetting::get('brand', 'favicon', '');
@endphp

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Brand Settings</h2>
            <p class="panel-subtitle">Brand name, tagline, copyright, social links &amp; logos.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.brand.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="panel">
            <div class="panel-header">
                <h2 class="panel-title">Brand Details</h2>
            </div>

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
        </div>

        <div class="panel">
            <div class="panel-header">
                <h2 class="panel-title">Logo &amp; Favicon</h2>
                <p class="panel-subtitle">Upload light (header), dark/inverted (footer) SVG/PNG logos, and favicon SVG.</p>
            </div>

            <div class="form-row cols-3">
                <div class="form-field">
                    <label>Light Logo (Header)</label>
                    <input type="file" name="logo_light" accept="image/svg+xml,image/png,image/jpeg">
                    @if($logoLight)
                        <div style="margin-top:0.5rem">
                            <img src="{{ asset('storage/' . $logoLight) }}" alt="Current light logo" style="max-height:44px;border:1px solid var(--admin-border);border-radius:4px">
                        </div>
                    @endif
                </div>
                <div class="form-field">
                    <label>Dark Logo (Footer)</label>
                    <input type="file" name="logo_dark" accept="image/svg+xml,image/png,image/jpeg">
                    @if($logoDark)
                        <div style="margin-top:0.5rem">
                            <img src="{{ asset('storage/' . $logoDark) }}" alt="Current dark logo" style="max-height:38px;border:1px solid var(--admin-border);border-radius:4px">
                        </div>
                    @endif
                </div>
                <div class="form-field">
                    <label>Favicon (SVG)</label>
                    <input type="file" name="favicon" accept="image/svg+xml">
                    @if($favicon)
                        <div style="margin-top:0.5rem">
                            <img src="{{ asset('storage/' . $favicon) }}" alt="Current favicon" style="width:32px;height:32px;border:1px solid var(--admin-border);border-radius:4px">
                        </div>
                    @endif
                </div>
            </div>
            <div class="text-muted mt-1" style="font-size:0.75rem">Recommended: Thin-stroke GI geometric monogram SVG, 44×44px logo, 16×16px favicon.</div>
        </div>

        <div class="mt-2">
            <button type="submit" class="btn-admin btn-primary-admin">Save Brand Settings</button>
        </div>
    </form>
</div>

@endsection
