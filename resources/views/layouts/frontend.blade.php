<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="{{ $siteColors['canvas'] ?? '#FFFFFF' }}">

    @php
        $pageTitle = ($page->meta_title ?? null) ?: ($page->title . ($brand['name'] ? ' | ' . $brand['name'] : ''));
        $metaDesc = $page->meta_description ?? '';
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:image" content="{{ $page->og_image ?? \App\Models\SiteSetting::get('seo_defaults', 'og_image', '') }}">
    <meta property="og:site_name" content="{{ $brand['name'] }}">
    <meta property="og:locale" content="en_IN">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">

    <link rel="icon" type="image/svg+xml" href="{{ $faviconPath ? asset('storage/' . $faviconPath) : asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            {!! $cssVariables !!}
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/designs.css') }}">

    @stack('head')
</head>
<body>

    @include('components.floating-whatsapp')
    @include('components.design-float')
    @include('components.header')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
