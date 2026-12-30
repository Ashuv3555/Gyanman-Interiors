@extends('layouts.admin')

@section('title', 'Navigation & Footer')

@section('content')

@php
    $footerConfig = \App\Models\SiteSetting::allGrouped()['footer'] ?? [];
    $menuDesign = app(\App\Services\SettingsService::class)->menuDesign();
    $locations = [
        'header' => ['label' => 'Header Menu', 'items' => $headerNav],
        'footer_col_1' => ['label' => 'Footer Column 1 (Explore)', 'items' => $footerCol1],
        'footer_col_2' => ['label' => 'Footer Column 2 (Services)', 'items' => $footerCol2],
        'footer_col_3' => ['label' => 'Footer Column 3 (Legal)', 'items' => $footerCol3],
    ];
@endphp

<form method="POST" action="{{ route('admin.settings.navigation.update') }}">
    @csrf
    @method('PUT')

    <!-- Menu Design Settings -->
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">Menu Design</h2>
            <p class="panel-subtitle">Customize menu font, colors, and styling for Header & Footer</p>
        </div>
        <div class="form-row cols-2">
            <div class="form-field">
                <label>Menu Font Family</label>
                <select name="menu[font_family]" style="width:100%;padding:0.5rem;border:1px solid var(--admin-border);border-radius:6px">
                    <option value="Plus Jakarta Sans" {{ $menuDesign['menu_font_family'] === 'Plus Jakarta Sans' ? 'selected' : '' }}>Plus Jakarta Sans</option>
                    <option value="Playfair Display" {{ $menuDesign['menu_font_family'] === 'Playfair Display' ? 'selected' : '' }}>Playfair Display (Serif)</option>
                    <option value="Inter" {{ $menuDesign['menu_font_family'] === 'Inter' ? 'selected' : '' }}>Inter</option>
                    <option value="Georgia" {{ $menuDesign['menu_font_family'] === 'Georgia' ? 'selected' : '' }}>Georgia</option>
                    <option value="Montserrat" {{ $menuDesign['menu_font_family'] === 'Montserrat' ? 'selected' : '' }}>Montserrat</option>
                </select>
            </div>
            <div class="form-field">
                <label>Menu Font Size</label>
                <input type="text" name="menu[font_size]" value="{{ $menuDesign['menu_font_size'] }}" placeholder="e.g. 0.875rem" style="padding:0.5rem;border:1px solid var(--admin-border);border-radius:6px">
            </div>
        </div>
        <div class="form-row cols-3">
            <div class="form-field">
                <label>Menu Text Color</label>
                <input type="color" name="menu[text_color]" value="{{ $menuDesign['menu_text_color'] }}">
            </div>
            <div class="form-field">
                <label>Menu Hover Color</label>
                <input type="color" name="menu[hover_color]" value="{{ $menuDesign['menu_hover_color'] }}">
            </div>
            <div class="form-field">
                <label>Menu Active Color</label>
                <input type="color" name="menu[active_color]" value="{{ $menuDesign['menu_active_color'] }}">
            </div>
        </div>
        <div class="form-row cols-2">
            <div class="form-field">
                <label>Menu Font Weight</label>
                <select name="menu[font_weight]" style="width:100%;padding:0.5rem;border:1px solid var(--admin-border);border-radius:6px">
                    <option value="400" {{ $menuDesign['menu_font_weight'] === '400' ? 'selected' : '' }}>400 Normal</option>
                    <option value="500" {{ $menuDesign['menu_font_weight'] === '500' ? 'selected' : '' }}>500 Medium</option>
                    <option value="600" {{ $menuDesign['menu_font_weight'] === '600' ? 'selected' : '' }}>600 Semi-bold</option>
                    <option value="700" {{ $menuDesign['menu_font_weight'] === '700' ? 'selected' : '' }}>700 Bold</option>
                </select>
            </div>
            <div class="form-field">
                <label>Menu Background Color</label>
                <input type="color" name="menu[bg_color]" value="{{ $menuDesign['menu_bg_color'] }}">
            </div>
        </div>
    </div>

    @foreach($locations as $locKey => $loc)
        <div class="panel">
            <div class="panel-header">
                <h2 class="panel-title">{{ $loc['label'] }}</h2>
            </div>
            <div id="{{ $locKey }}-items">
                @foreach($loc['items'] as $index => $item)
                    <div class="nav-item-row" style="display:grid;grid-template-columns:1fr 1fr auto auto;gap:0.5rem;margin-bottom:0.5rem;align-items:center">
                        <input type="text" name="nav[{{ $locKey }}][{{ $index }}][label]" value="{{ $item->label }}" placeholder="Label" style="padding:0.5rem;border:1px solid var(--admin-border);border-radius:6px">
                        <input type="text" name="nav[{{ $locKey }}][{{ $index }}][url_or_route]" value="{{ $item->url_or_route }}" placeholder="/url" style="padding:0.5rem;border:1px solid var(--admin-border);border-radius:6px">
                        <label class="checkbox-field" style="margin:0;white-space:nowrap">
                            <input type="checkbox" name="nav[{{ $locKey }}][{{ $index }}][open_new_tab]" value="1" {{ $item->open_new_tab ? 'checked' : '' }}>
                            <span style="font-size:0.75rem">New tab</span>
                        </label>
                        <button type="button" class="btn-admin btn-danger-admin btn-sm-admin" onclick="this.closest('.nav-item-row').remove()">Remove</button>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn-admin btn-ghost-admin btn-sm-admin mt-1" onclick="addNavItem('{{ $locKey }}')">+ Add Link</button>
        </div>
    @endforeach

    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">Footer Options</h2>
        </div>
        <div class="checkbox-field" style="margin-bottom:1rem">
            <input type="checkbox" id="show_back_to_top" name="show_back_to_top" value="1" {{ ($footerConfig['show_back_to_top'] ?? '1') == '1' ? 'checked' : '' }}>
            <label for="show_back_to_top" style="margin:0;text-transform:none;letter-spacing:0">Show "Back to Top" link</label>
        </div>
        <div class="form-field">
            <label>Credit Line (HTML allowed, shown at very bottom)</label>
            <input type="text" name="credit_line" value="{{ $footerConfig['credit_line'] ?? '' }}" placeholder="e.g. Designed with care">
        </div>
    </div>

    <div class="panel">
        <button type="submit" class="btn-admin btn-primary-admin">Save Navigation &amp; Footer</button>
    </div>
</form>

@endsection

@push('scripts')
<script>
function addNavItem(locKey) {
    const container = document.getElementById(locKey + '-items');
    const index = container.children.length;
    const row = document.createElement('div');
    row.className = 'nav-item-row';
    row.style.cssText = 'display:grid;grid-template-columns:1fr 1fr auto auto;gap:0.5rem;margin-bottom:0.5rem;align-items:center';
    row.innerHTML =
        '<input type="text" name="nav[' + locKey + '][' + index + '][label]" placeholder="Label" style="padding:0.5rem;border:1px solid var(--admin-border);border-radius:6px">' +
        '<input type="text" name="nav[' + locKey + '][' + index + '][url_or_route]" placeholder="/url" style="padding:0.5rem;border:1px solid var(--admin-border);border-radius:6px">' +
        '<label class="checkbox-field" style="margin:0;white-space:nowrap"><input type="checkbox" name="nav[' + locKey + '][' + index + '][open_new_tab]" value="1"> <span style="font-size:0.75rem">New tab</span></label>' +
        '<button type="button" class="btn-admin btn-danger-admin btn-sm-admin" onclick="this.closest(\'.nav-item-row\').remove()">Remove</button>';
    container.appendChild(row);
}
</script>
<style>
    .menu-design-preview {
        background: #f8fafc;
        border: 1px solid var(--admin-border);
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
    }
    .menu-preview-links {
        display: flex;
        gap: 1rem;
        margin-top: 0.5rem;
    }
    .menu-preview-link {
        padding: 0.5rem 1rem;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        text-decoration: none;
        color: var(--ink);
        font-size: 0.875rem;
        font-weight: 500;
    }
</style>
@endpush
