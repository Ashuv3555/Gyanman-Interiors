@extends('layouts.frontend')

@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $hero = $page->section('hero');
@endphp

@section('content')

<section class="page-header">
    <div class="tint tint-3"></div><div class="fade"></div>
    <div class="container page-header-content">
        <div class="hero-badge reveal" style="justify-content:center">
            <svg width="40" height="40" viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/><path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/></svg>
            <span>{{ strtoupper($brand['name']) }}</span>
        </div>
        <h1 class="reveal">{{ $hero->title ?? 'Our Projects' }}</h1>
        <p class="reveal">{{ $hero->subtitle ?? '' }}</p>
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
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21l8-6.4L22 2c-.4-1.2-2-2-3.2-2L2 2c-.4 0-.8.1-1.1.3C0 2.8 0 4.4 0 6.6c0 5.5 4.5 10 10 10 2.2 0 4.3-.7 6-1.9l6.4 6.4c.2.2.3.4.3.7v.8c0 2.2-1.8 4-4 4h-.8c-1.2 0-2.4-.4-3.2-1.2"/></svg>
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
