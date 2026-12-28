@extends('layouts.admin')

@section('title', 'WhatsApp Settings')

@section('content')

@php
    $wa = \App\Models\SiteSetting::allGrouped()['whatsapp'] ?? [];
@endphp

<form method="POST" action="{{ route('admin.settings.whatsapp.update') }}">
    @csrf
    @method('PUT')

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">WhatsApp Number &amp; Floating Button</h2>
                <p class="panel-subtitle">Controls every WhatsApp redirect across the site.</p>
            </div>
        </div>

        <div class="form-row cols-2">
            <div class="form-field">
                <label>WhatsApp Number (digits only, with country code)</label>
                <input type="text" name="number" value="{{ $wa['number'] ?? '919670309308' }}" required placeholder="919670309308">
                <div class="hint">Used to build wa.me links. No +, spaces, or dashes.</div>
            </div>
            <div class="form-field">
                <label>Display Number (shown to visitors)</label>
                <input type="text" name="display_number" value="{{ $wa['display_number'] ?? '+91 96703 09308' }}" required>
            </div>
        </div>

        <div class="form-row cols-2">
            <div class="form-field">
                <label>Floating Button Position</label>
                <select name="floating_position">
                    <option value="bottom-right" {{ ($wa['floating_position'] ?? 'bottom-right') === 'bottom-right' ? 'selected' : '' }}>Bottom Right</option>
                    <option value="bottom-left" {{ ($wa['floating_position'] ?? '') === 'bottom-left' ? 'selected' : '' }}>Bottom Left</option>
                </select>
            </div>
            <div class="form-field">
                <label>Floating Button Label</label>
                <input type="text" name="floating_label" value="{{ $wa['floating_label'] ?? 'WhatsApp' }}">
            </div>
        </div>

        <div style="display:flex;gap:1.5rem;flex-wrap:wrap;margin-top:0.5rem">
            <div class="checkbox-field">
                <input type="checkbox" id="floating_enabled" name="floating_enabled" value="1" {{ ($wa['floating_enabled'] ?? '1') == '1' ? 'checked' : '' }}>
                <label for="floating_enabled" style="margin:0;text-transform:none;letter-spacing:0">Show floating WhatsApp button</label>
            </div>
            <div class="checkbox-field">
                <input type="checkbox" id="pulse_animation" name="pulse_animation" value="1" {{ ($wa['pulse_animation'] ?? '1') == '1' ? 'checked' : '' }}>
                <label for="pulse_animation" style="margin:0;text-transform:none;letter-spacing:0">Pulse animation</label>
            </div>
            <div class="checkbox-field">
                <input type="checkbox" id="log_leads" name="log_leads" value="1" {{ ($wa['log_leads'] ?? '1') == '1' ? 'checked' : '' }}>
                <label for="log_leads" style="margin:0;text-transform:none;letter-spacing:0">Log consultation leads to database</label>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Message Templates</h2>
                <p class="panel-subtitle">Pre-filled WhatsApp messages. Use {variables} for dynamic content.</p>
            </div>
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>Default / Floating Button Template</label>
            <textarea name="default_template" rows="2">{{ $wa['default_template'] ?? '' }}</textarea>
        </div>
        <div class="form-field" style="margin-bottom:1rem">
            <label>Service Enquiry Template</label>
            <textarea name="service_template" rows="2">{{ $wa['service_template'] ?? '' }}</textarea>
            <div class="hint">Variables: {service_name}</div>
        </div>
        <div class="form-field" style="margin-bottom:1rem">
            <label>Project Enquiry Template</label>
            <textarea name="project_template" rows="2">{{ $wa['project_template'] ?? '' }}</textarea>
            <div class="hint">Variables: {project_title}, {project_city}</div>
        </div>
        <div class="form-field" style="margin-bottom:1rem">
            <label>Package Quote Template</label>
            <textarea name="package_template" rows="2">{{ $wa['package_template'] ?? '' }}</textarea>
            <div class="hint">Variables: {package_name}</div>
        </div>
        <div class="form-field">
            <label>Consultation Form Template</label>
            <textarea name="consultation_template" rows="6">{{ $wa['consultation_template'] ?? '' }}</textarea>
            <div class="hint">Variables: {brand}, {name}, {phone}, {city}, {property_type}, {budget}, {timeline}, {notes}, {source_page}</div>
        </div>
    </div>

    <div class="panel">
        <button type="submit" class="btn-admin btn-primary-admin">Save WhatsApp Settings</button>
    </div>
</form>

@endsection
