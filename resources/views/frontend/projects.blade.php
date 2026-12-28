@extends('layouts.frontend')

@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $hero = $page->section('hero');
@endphp

@section('content')

<section class="page-header">
    <div class="tint tint-3"></div><div class="fade"></div>
    <div class="container page-header-content" @include('components.section-styles', ['section' => $hero])>
        <div class="hero-badge reveal" style="justify-content:center">
            <svg width="40" height="40" viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/><path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/></svg>
            <span>{{ strtoupper($brand['name']) }}</span>
        </div>
        <h1 class="reveal">{{ $hero->payload['title'] ?? $hero->title ?? 'Our Projects' }}</h1>
        <p class="reveal">{{ $hero->payload['subtitle'] ?? $hero->subtitle ?? '' }}</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="projects-toolbar">
            <div class="section-kicker reveal" style="margin-bottom:0">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.3-4.3"/></svg>
                <span class="text">Filter by style</span>
            </div>
            <div class="filter-tabs reveal" id="projectFilterTabs">
                <button class="filter-tab active" data-filter="all">All</button>
                @foreach($categories as $category)
                    <button class="filter-tab" data-filter="{{ $category->slug }}">{{ $category->name }}</button>
                @endforeach
            </div>
        </div>

        <div class="projects-grid" id="projectGrid">
            @foreach($projects as $project)
                <div class="project-card reveal" data-category="{{ $project->category?->slug }}"
                     data-project='@json($project->toArray())'
                     data-gallery='@json($project->getGalleryUrls())'
                     data-cover="{{ $project->getCoverUrl() }}"
                     data-wa="{{ $whatsappService->url(['project_title' => $project->title, 'project_city' => $project->city], $project->whatsapp_template) }}">
                    <div class="project-card-img">
                        <img src="{{ $project->getCoverUrl() }}" alt="{{ $project->title }}" loading="lazy">
                        <div class="overlay"><div><span class="title">{{ $project->title }}</span><span class="city">{{ $project->city }}</span></div></div>
                    </div>
                    <div class="project-card-body">
                        <div class="project-card-meta"><span class="style">{{ $project->style_tag }}</span><span class="area">{{ $project->area_sqft }}</span></div>
                        <p class="project-card-title">{{ $project->title }}</p>
                        <p class="project-card-sub">{{ $project->city }} · {{ $project->completion_time }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Project Detail Modal --}}
<div class="modal-backdrop" id="modalBackdrop"></div>
<div class="modal" id="projectModal">
    <div class="modal-content">
        <div class="modal-card">
            <button class="modal-close" id="modalClose" aria-label="Close">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
            <div class="modal-gallery">
                <div class="main-img" id="modalMainImg"></div>
                <div class="grad"></div>
                <div class="thumbs" id="modalThumbs"></div>
            </div>
            <div class="modal-details">
                <div>
                    <span class="cat" id="modalCat"></span>
                    <h2 id="modalTitle"></h2>
                    <div class="modal-stats">
                        <div class="modal-stat"><span class="lbl">Area</span><span class="val serif" id="modalArea"></span></div>
                        <div class="modal-stat"><span class="lbl">Style</span><span class="val" id="modalStyle"></span></div>
                        <div class="modal-stat"><span class="lbl">City</span><span class="val" id="modalCity"></span></div>
                        <div class="modal-stat"><span class="lbl">Completed</span><span class="val" id="modalTime"></span></div>
                    </div>
                    <div class="modal-section"><h4>Materials &amp; Finishes</h4><p id="modalMaterials"></p></div>
                    <div class="modal-section"><h4>The Brief</h4><p id="modalDesc"></p></div>
                </div>
                <div class="modal-cta">
                    <a id="modalWaBtn" href="#" class="btn btn-cta btn-full btn-lg" target="_blank" rel="noopener noreferrer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" stroke="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                        Get This Look on WhatsApp
                    </a>
                    <p class="note">Opens a chat with {{ $brand['name'] }} ({{ $waDisplayNumber }})</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function() {
    const tabs = document.querySelectorAll('#projectFilterTabs .filter-tab');
    const cards = document.querySelectorAll('#projectGrid .project-card');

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

    // Modal
    const backdrop = document.getElementById('modalBackdrop');
    const modal = document.getElementById('projectModal');
    const closeBtn = document.getElementById('modalClose');

    function openModal(card) {
        const p = JSON.parse(card.dataset.project);
        const gallery = JSON.parse(card.dataset.gallery || '[]');
        const materials = p.materials || [];

        document.getElementById('modalCat').textContent = p.category ? p.category.name : '';
        document.getElementById('modalTitle').textContent = p.title;
        document.getElementById('modalArea').textContent = p.area_sqft || '';
        document.getElementById('modalStyle').textContent = p.style_tag || '';
        document.getElementById('modalCity').textContent = p.city || '';
        document.getElementById('modalTime').textContent = p.completion_time || '';
        document.getElementById('modalMaterials').textContent = materials.join(', ');
        document.getElementById('modalDesc').textContent = p.brief || '';
        document.getElementById('modalWaBtn').href = card.dataset.wa;

        const mainImg = document.getElementById('modalMainImg');
        mainImg.style.backgroundImage = "url('" + (gallery[0] || card.dataset.cover) + "')";

        const thumbs = document.getElementById('modalThumbs');
        thumbs.innerHTML = '';
        gallery.forEach((src, i) => {
            const t = document.createElement('div');
            t.className = 'thumb' + (i === 0 ? ' active' : '');
            t.style.backgroundImage = "url('" + src + "')";
            t.addEventListener('click', function() {
                mainImg.style.backgroundImage = "url('" + src + "')";
                thumbs.querySelectorAll('.thumb').forEach(th => th.classList.remove('active'));
                t.classList.add('active');
            });
            thumbs.appendChild(t);
        });

        backdrop.classList.add('open');
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        backdrop.classList.remove('open');
        modal.classList.remove('open');
        document.body.style.overflow = '';
    }

    cards.forEach(card => card.addEventListener('click', () => openModal(card)));
    closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
})();
</script>
@endpush
