{{-- Selected Projects section (Page Builder + Design Studio) --}}
<section class="section {{ ($sectionAlt ?? false) ? 'section-alt' : '' }}" @include('components.section-styles', ['section' => $section ?? null])>
    <div class="container">
        @php
            $secTitle = $section ? ($section->title ?? $section->payload['title'] ?? '') : ($selectedProjects->title ?? '');
            $secSubtitle = $section ? ($section->subtitle ?? $section->payload['subtitle'] ?? '') : ($selectedProjects->subtitle ?? '');
            $secKicker = $section ? ($section->payload['kicker_title'] ?? 'Editorial Story') : 'Editorial Story';
        @endphp
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">{{ $secKicker }}</span></div>
            <h2 class="section-title reveal">{{ $secTitle ?: 'Selected Projects' }}</h2>
            <p class="section-subhead reveal">{{ $secSubtitle }}</p>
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
