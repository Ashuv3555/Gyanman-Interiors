@extends('layouts.admin')

@section('title', 'About Page Content')

@section('content')

@php
    $aboutContent = $content ?? '';
@endphp

<form method="POST" action="{{ route('admin.settings.about.update') }}">
    @csrf
    @method('PUT')

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">About Page Content</h2>
                <p class="panel-subtitle">Edit the full About Us page content. HTML is allowed.</p>
            </div>
        </div>

        <div class="form-field" style="margin-bottom:1rem">
            <label>About Page HTML Content</label>
            <textarea name="content" id="aboutContent" rows="24" style="width:100%;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:0.85rem;line-height:1.5">{!! $aboutContent !!}</textarea>
            <div class="hint">Use standard HTML tags (<code>&lt;h2&gt;</code>, <code>&lt;p&gt;</code>, <code>&lt;ul&gt;</code>, <code>&lt;br&gt;</code>, etc.). This replaces the entire About page body.</div>
        </div>

        <div style="margin-bottom:1rem">
            <button type="button" class="btn-admin btn-ghost-admin" onclick="loadDefaultContent()">Load Default Content</button>
            <button type="submit" class="btn-admin btn-primary-admin">Save About Content</button>
        </div>
    </div>

    <script>
        function loadDefaultContent() {
            if (confirm('This will replace the current content with the default About text. Continue?')) {
                document.getElementById('aboutContent').value = `SECTION_DEFAULT_ABOUT_PLACEHOLDER`;
            }
        }
    </script>
</form>

@endsection
