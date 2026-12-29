{{-- Featured Services section (Page Builder + Design Studio) --}}
<section class="section {{ ($sectionAlt ?? false) ? 'section-alt' : '' }}" @include('components.section-styles', ['section' => $section ?? null])>
    <div class="container">
        @php
            $secTitle = $section ? ($section->title ?? $section->payload['title'] ?? '') : ($featuredServicesSection->title ?? '');
            $secSubtitle = $section ? ($section->subtitle ?? $section->payload['subtitle'] ?? '') : ($featuredServicesSection->subtitle ?? '');
            $secKicker = $section ? ($section->payload['kicker_title'] ?? 'Editorial Story') : 'Editorial Story';
        @endphp
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">{{ $secKicker }}</span></div>
            <h2 class="section-title reveal">{{ $secTitle ?: 'Featured Services' }}</h2>
            <p class="section-subhead reveal">{{ $secSubtitle }}</p>
        </div>
        <div class="services-grid">
            @foreach($featuredServices as $service)
                <div class="card reveal" data-wa-service="{{ $service->title }}">
                    <div class="card-img">
                        <img src="{{ $service->getImageUrl() }}" alt="{{ $service->title }}" loading="lazy">
                        <div class="hover-overlay"><div><span>{{ $service->title }}</span><span class="sub">Tap to view</span></div></div>
                    </div>
                    <div class="card-body">
                        <div class="card-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/></svg>
                        </div>
                        <h3 class="card-title">{{ $service->title }}</h3>
                        <p class="card-desc">{{ $service->short_description }}</p>
                        <a href="{{ $whatsappService->url(['service_name' => $service->title], $service->whatsapp_template) }}" class="card-link" target="_blank" rel="noopener noreferrer">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            Enquire on WhatsApp
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
