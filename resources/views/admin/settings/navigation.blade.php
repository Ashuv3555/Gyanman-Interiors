@extends('layouts.admin')

@section('title', 'Navigation & Footer')

@section('content')

@php
    $footerConfig = \App\Models\SiteSetting::allGrouped()['footer'] ?? [];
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
@endpush
