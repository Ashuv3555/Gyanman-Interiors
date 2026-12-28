@extends('layouts.frontend')

@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $hero = $page->section('hero');
    $metrics = $page->section('metrics');
    $featuredServicesSection = $page->section('featured_services');
    $beforeAfter = $page->section('before_after');
    $selectedProjects = $page->section('selected_projects');
    $timelineSection = $page->section('timeline');
    $testimonialsSection = $page->section('testimonials');
    $instagramSection = $page->section('instagram');

    $metricsData = [
        ['value' => '150', 'suffix' => '+', 'label' => 'Spaces Transformed'],
        ['value' => '45', 'suffix' => ' Days', 'label' => 'Delivery Promise'],
        ['value' => '10', 'suffix' => ' Years', 'label' => 'Material Warranty'],
        ['value' => '4.9', 'suffix' => '★', 'label' => 'Client Rating'],
    ];
@endphp

@section('content')

{{-- ===== HERO ===== --}}
<section class="hero">
    <div class="hero-bg">
        <img src="https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1920&q=85&auto=format&fit=crop" alt="Luxury interior architecture" loading="eager" decoding="async">
        <div class="overlay"></div>
        <div class="tint"></div>
    </div>
    <div class="container hero-content">
        <div class="hero-grid">
            <div>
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
            </div>

            <div class="hero-img-card">
                <img src="https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1100&q=85&auto=format&fit=crop" alt="Interior architecture" loading="lazy">
                <div class="hero-img-overlay"></div>
                <div class="hero-img-stats">
                    <div class="hero-img-stat"><span class="val">₹50L+</span><span class="lbl">Projects delivered</span></div>
                    <div class="hero-img-divider"></div>
                    <div class="hero-img-stat"><span class="val">4.9★</span><span class="lbl">Client rating</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== FEATURED SERVICES ===== --}}
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $featuredServicesSection->title ?? 'Featured Services' }}</h2>
            <p class="section-subhead reveal">{{ $featuredServicesSection->subtitle ?? '' }}</p>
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

{{-- ===== BEFORE / AFTER ===== --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $beforeAfter->title ?? 'Space Transformations' }}</h2>
            <p class="section-subhead reveal">{{ $beforeAfter->subtitle ?? '' }}</p>
        </div>
        <div class="ba-slider reveal" id="baSlider">
            <div class="ba-before" id="baBefore">
                <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=1400&q=85&auto=format&fit=crop" alt="Before" loading="lazy">
            </div>
            <img src="https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1400&q=85&auto=format&fit=crop" alt="After" loading="lazy">
            <div class="ba-label before">Before</div>
            <div class="ba-label after">After</div>
            <div class="ba-handle" id="baHandle" aria-label="Drag to compare" role="slider" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50"></div>
            <div class="ba-hint">Drag to compare</div>
        </div>
    </div>
</section>

{{-- ===== SELECTED PROJECTS ===== --}}
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $selectedProjects->title ?? 'Selected Projects' }}</h2>
            <p class="section-subhead reveal">{{ $selectedProjects->subtitle ?? '' }}</p>
        </div>
        <div class="projects-toolbar">
            <div class="section-kicker reveal" style="margin-bottom:0">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                <span class="text">Filter by style</span>
            </div>
            <div class="filter-tabs reveal" id="homeFilterTabs">
                <button class="filter-tab active" data-filter="all">All</button>
                @foreach($allCategories as $category)
                    <button class="filter-tab" data-filter="{{ $category->slug }}">{{ $category->name }}</button>
                @endforeach
            </div>
        </div>
        <div class="projects-grid" id="homeProjectsGrid">
            @foreach($featuredProjects as $project)
                <div class="project-card reveal" data-category="{{ $project->category?->slug }}">
                    <div class="project-card-img">
                        <img src="{{ $project->getCoverUrl() }}" alt="{{ $project->title }}" loading="lazy">
                        <div class="overlay"><div><span class="title">{{ $project->title }}</span><span class="city">{{ $project->city }}</span></div></div>
                    </div>
                    <div class="project-card-body">
                        <div class="project-card-meta"><span class="style">{{ $project->style_tag }}</span><span class="area">{{ $project->area_sqft }}</span></div>
                        <p class="project-card-title">{{ $project->title }}</p>
                        <p class="project-card-sub">{{ $project->city }} · {{ $project->completion_time }}</p>
                        <a href="{{ $whatsappService->url(['project_title' => $project->title, 'project_city' => $project->city], $project->whatsapp_template) }}" class="card-link" style="margin-top:0.75rem" target="_blank" rel="noopener noreferrer">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>Enquire Similar
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== TIMELINE ===== --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $timelineSection->title ?? 'Our Design & Execution Process' }}</h2>
            <p class="section-subhead reveal">{{ $timelineSection->subtitle ?? '' }}</p>
        </div>
        <div class="timeline reveal">
            <div class="timeline-line"></div>
            @foreach($timelinePhases as $phase)
                <div class="timeline-step">
                    <div class="timeline-num">{{ str_pad($phase->step_number, 2, '0', STR_PAD_LEFT) }}</div>
                    <h4>{{ $phase->title }}</h4>
                    <p>{{ $phase->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== TESTIMONIALS + INSTAGRAM ===== --}}
<section class="section section-alt">
    <div class="container">
        <div class="testimonials-grid">
            <div class="reveal">
                <div class="section-kicker" style="margin-bottom:1rem"><span class="line"></span><span class="text">Client Stories</span></div>
                <h2 class="section-title" style="font-size:2rem;margin-bottom:0.5rem">{{ $testimonialsSection->title ?? 'Client Stories' }}</h2>
                <p class="section-subhead" style="margin-bottom:2rem;text-align:left">{{ $testimonialsSection->subtitle ?? '' }}</p>
                <div class="testimonial-list">
                    @foreach($testimonials as $testimonial)
                        <div class="testimonial">
                            <img src="{{ $testimonial->getAvatarUrl() }}" alt="{{ $testimonial->client_name }}" loading="lazy">
                            <div>
                                <div class="stars">{{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}</div>
                                <p class="quote">"{{ $testimonial->quote }}"</p>
                                <span class="author">{{ $testimonial->client_name }}</span>
                                <span class="place"> · {{ $testimonial->location }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="hidden lg-block reveal">
                <div class="section-kicker" style="margin-bottom:1rem"><span class="line"></span><span class="text">Editorial Story</span></div>
                <h2 class="section-title" style="font-size:2rem;margin-bottom:0.5rem">{{ $instagramSection->title ?? 'Instagram Preview' }}</h2>
                <p class="section-subhead" style="margin-bottom:2rem;text-align:left">{{ $instagramSection->subtitle ?? 'Follow ' . $instagramHandle }}</p>
                <div class="insta-grid">
                    @foreach(['photo-1600210492486-942843b778dc','photo-1586023492125-27b2c045efd7','photo-1600585154340-be6161a56a0c','photo-1512918787808-63b2f91a9f35','photo-1497366216548-37526070297c','photo-1556912143-4be9e0a1c0b6'] as $i => $imgId)
                        <div><img src="https://images.unsplash.com/{{ $imgId }}?w=300&q=70&auto=format&fit=crop&seed={{ 100 + $i }}" alt="Instagram preview" loading="lazy"></div>
                    @endforeach
                </div>
                <a href="{{ $instagramUrl }}" class="card-link" target="_blank" rel="noopener noreferrer">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="17.5" x2="17.51" y2="17.5"/></svg>
                    View Instagram Feed
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Home page project filtering
    (function() {
        const tabs = document.querySelectorAll('#homeFilterTabs .filter-tab');
        const cards = document.querySelectorAll('#homeProjectsGrid .project-card');
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                const filter = this.dataset.filter;
                cards.forEach(card => {
                    const match = filter === 'all' || card.dataset.category === filter;
                    card.style.display = match ? '' : 'none';
                });
            });
        });
    })();
</script>
@endpush
