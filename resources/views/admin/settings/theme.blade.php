@extends('layouts.admin')

@section('title', 'Theme & Colors')

@section('content')

@php
    $colorLabels = [
        'canvas' => 'Canvas / Base Background',
        'alt' => 'Alternate Background',
        'border' => 'Border / Divider',
        'primary' => 'Primary Blue (Nav, Headings)',
        'primary_dark' => 'Primary Dark Blue',
        'cta' => 'CTA Burgundy (Buttons)',
        'cta_hover' => 'CTA Wine (Hover)',
        'terracotta' => 'Terracotta (Icons, Accents)',
        'mustard' => 'Mustard Yellow (Badges)',
        'mustard_text' => 'Text on Mustard',
        'ink' => 'Ink Primary (Body Text)',
        'ink_secondary' => 'Ink Secondary',
        'whatsapp' => 'WhatsApp Green',
        'whatsapp_hover' => 'WhatsApp Hover',
    ];
    $fonts = \App\Models\SiteSetting::get('typography', 'fonts', ['display' => 'Playfair Display', 'body' => 'Plus Jakarta Sans']);
@endphp

<form method="POST" action="{{ route('admin.settings.theme.update') }}">
    @csrf
    @method('PUT')

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Color Palette</h2>
                <p class="panel-subtitle">These colors apply site-wide via CSS variables. Changes take effect immediately on save.</p>
            </div>
            <a href="{{ route('admin.settings.theme') }}" class="btn-admin btn-ghost-admin btn-sm-admin">Reset view</a>
        </div>

        <div class="form-row cols-2">
            @foreach($colorLabels as $key => $label)
                <div class="color-row">
                    <label>{{ $label }}</label>
                    <input type="color" value="{{ $colors[$key] ?? '#000000' }}" data-target="colors[{{ $key }}]">
                    <input type="text" name="colors[{{ $key }}]" value="{{ $colors[$key] ?? '#000000' }}" pattern="#[0-9A-Fa-f]{6}">
                </div>
            @endforeach
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Typography</h2>
                <p class="panel-subtitle">Google Fonts used for display headings and body text.</p>
            </div>
        </div>
        <div class="form-row cols-2">
            <div class="form-field">
                <label>Display Font (Headings)</label>
                <input type="text" name="font_display" value="{{ $fonts['display'] ?? 'Playfair Display' }}">
                <div class="hint">e.g. Playfair Display, Cormorant Garamond</div>
            </div>
            <div class="form-field">
                <label>Body Font (UI)</label>
                <input type="text" name="font_body" value="{{ $fonts['body'] ?? 'Plus Jakarta Sans' }}">
                <div class="hint">e.g. Plus Jakarta Sans, Inter</div>
            </div>
        </div>
    </div>

    <div class="panel">
        <button type="submit" class="btn-admin btn-primary-admin">Save Theme</button>
        <a href="{{ route('home') }}" target="_blank" class="btn-admin btn-ghost-admin">Preview Live Site</a>
    </div>
</form>

@endsection
