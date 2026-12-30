@extends('layouts.admin')

@section('title', 'Page Builder')

@section('content')

<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Page Builder</h2>
            <p class="panel-subtitle">हर पेज का हर सेक्शन एडिट करें — टेक्स्ट, फॉन्ट, साइज़, कलर सब बैकएंड से कंट्रोल करें।</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="btn-admin btn-ghost-admin">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            Live Site
        </a>
        <a href="{{ route('admin.pages.sections.create') }}" class="btn-admin btn-primary-admin">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Section
        </a>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Page</th>
                    <th>Section</th>
                    <th>Type</th>
                    <th>Preview</th>
                    <th>Visible</th>
                    <th style="text-align:right">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $page)
                    @foreach($page->sections as $section)
                        <tr>
                            <td>
                                <strong>{{ $page->title }}</strong><br>
                                <small class="text-muted">{{ $page->slug }}</small>
                            </td>
                            <td>
                                <span class="badge-admin badge-gray">{{ $section->section_key }}</span>
                            </td>
                            <td>{{ $section->section_type }}</td>
                            <td>
                                @if(isset($section->payload['content']) && $section->payload['content'])
                                    <span class="text-muted" style="font-size:0.75rem">{{ \Illuminate\Support\Str::limit($section->payload['content'], 30) }}</span>
                                @elseif($section->title)
                                    <span class="text-muted" style="font-size:0.75">{{ \Illuminate\Support\Str::limit($section->title, 30) }}</span>
                                @else
                                    <span class="text-muted" style="font-size:0.75">—</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.pages.sections.update', $section) }}" class="inline-form" style="display:inline">
                                    @csrf @method('PUT')
                                    <select name="is_visible" onchange="this.form.submit()" style="padding:0.25rem 0.5rem;border:1px solid var(--admin-border);border-radius:6px;font-size:0.75rem;background:transparent">
                                        <option value="1" {{ $section->is_visible ? 'selected' : '' }}>✓ Show</option>
                                        <option value="0" {{ !$section->is_visible ? 'selected' : '' }}>✗ Hide</option>
                                    </select>
                                    <input type="hidden" name="title" value="{{ old('title', $section->title ?? '') }}">
                                    <input type="hidden" name="subtitle" value="{{ old('subtitle', $section->subtitle ?? '') }}">
                                    <input type="hidden" name="content" value="{{ old('content', $section->payload['content'] ?? '') }}">
                                    <input type="hidden" name="font_family" value="{{ old('font_family', $section->payload['styles']['font_family'] ?? '') }}">
                                    <input type="hidden" name="font_size" value="{{ old('font_size', $section->payload['styles']['font_size'] ?? '') }}">
                                    <input type="hidden" name="font_weight" value="{{ old('font_weight', $section->payload['styles']['font_weight'] ?? '') }}">
                                    <input type="hidden" name="text_color" value="{{ old('text_color', $section->payload['styles']['text_color'] ?? '') }}">
                                    <input type="hidden" name="bg_color" value="{{ old('bg_color', $section->payload['styles']['bg_color'] ?? '') }}">
                                </form>
                            </td>
                            <td style="text-align:right">
                                <a href="{{ route('admin.pages.sections.edit', $section) }}" class="btn-admin btn-ghost-admin btn-sm-admin">Edit</a>
                                <form method="POST" action="{{ route('admin.pages.sections.destroy', $section) }}" class="inline-form inline-delete" data-confirm="Delete this section?" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-admin btn-danger-admin btn-sm-admin">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr><td colspan="6" class="text-muted" style="text-align:center;padding:2rem">No pages found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
