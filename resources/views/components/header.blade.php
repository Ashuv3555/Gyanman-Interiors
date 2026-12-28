@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $waUrl = $whatsappService->url([], \App\Models\SiteSetting::get('whatsapp', 'default_template'));
@endphp

<nav class="site-nav" id="siteNav">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="nav-logo" aria-label="{{ $brand['name'] }} home">
            @if($logoLight)
                <img src="{{ asset('storage/' . $logoLight) }}" alt="{{ $brand['name'] }} logo" width="44" height="44">
            @else
                <svg width="44" height="44" viewBox="0 0 64 64" fill="none">
                    <circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/>
                    <path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/>
                </svg>
            @endif
            <span class="wordmark">{{ strtoupper($brand['name']) }}</span>
        </a>

        <ul class="nav-menu">
            @foreach($headerNav as $item)
                <li>
                    <a href="{{ $item->url_or_route }}" class="{{ request()->is(ltrim($item->url_or_route, '/')) || ($item->url_or_route === '/' && request()->is('/') ) ? 'active' : '' }}">
                        {{ $item->label }}
                    </a>
                </li>
            @endforeach
        </ul>

        <a href="{{ $waUrl }}" class="nav-wa-btn" target="_blank" rel="noopener noreferrer">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21l8-6.4L22 2c-.4-1.2-2-2-3.2-2L2 2c-.4 0-.8.1-1.1.3C0 2.8 0 4.4 0 6.6c0 5.5 4.5 10 10 10 2.2 0 4.3-.7 6-1.9l6.4 6.4c.2.2.3.4.3.7v.8c0 2.2-1.8 4-4 4h-.8c-1.2 0-2.4-.4-3.2-1.2"/></svg>
            WhatsApp
        </a>

        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu" aria-expanded="false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>

        <div class="mobile-menu" id="mobileMenu">
            @foreach($headerNav as $item)
                <a href="{{ $item->url_or_route }}">{{ $item->label }}</a>
            @endforeach
            <a href="{{ $waUrl }}" class="wa-link" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
        </div>
    </div>
</nav>
