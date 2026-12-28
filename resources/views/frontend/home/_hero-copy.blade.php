{{-- Shared hero copy block (badge, tagline, title, desc, CTAs, stats) --}}
<div class="hero-badge reveal">
    <svg width="36" height="36" viewBox="0 0 64 64" fill="none">
        <circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/>
        <path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/>
    </svg>
    <span>{{ strtoupper($brand['name']) }}</span>
</div>
<span class="hero-tagline reveal">"{{ $brand['tagline'] }}"</span>
<h1 class="hero-title reveal">{{ $hero->title ?? 'Design Spaces That Feel Like Home' }}</h1>
<p class="hero-desc reveal">{{ $hero->subtitle ?? '' }}</p>
<div class="hero-ctas reveal">
    <a href="{{ route('contact') }}" class="btn btn-cta">Book Free Consultation</a>
    <a href="{{ $whatsappService->url() }}" class="btn btn-wa" target="_blank" rel="noopener noreferrer">WhatsApp Us Directly</a>
</div>

<div class="stats-strip reveal">
    @foreach($metricsData as $stat)
        <div class="stat-item">
            <span class="stat-value" data-count="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}">{{ $stat['value'] }}{{ $stat['suffix'] }}</span>
            <span class="stat-label">{{ $stat['label'] }}</span>
        </div>
    @endforeach
</div>
