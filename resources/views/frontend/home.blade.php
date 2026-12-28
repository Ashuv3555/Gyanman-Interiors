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

    // Active Design Studio homepage design (#1–#20)
    $homeDesign = $design['home'];

    $metricsData = [
        ['value' => '150', 'suffix' => '+', 'label' => 'Spaces Transformed'],
        ['value' => '45', 'suffix' => ' Days', 'label' => 'Delivery Promise'],
        ['value' => '10', 'suffix' => ' Years', 'label' => 'Material Warranty'],
        ['value' => '4.9', 'suffix' => '★', 'label' => 'Client Rating'],
    ];
@endphp

@section('content')

<div class="home-design home-design--{{ $homeDesign['style'] }}" data-home-design="{{ $homeDesign['key'] }}">

    {{-- Hero (design-driven style: split | full | centered | minimal | reverse | panel) --}}
    @include('frontend.home.hero')

    {{-- Sections rendered in the design's configured order --}}
    @foreach($homeDesign['order'] as $i => $sectionKey)
        @include('frontend.home.' . $sectionKey, ['sectionAlt' => $i % 2 === 1])
    @endforeach

</div>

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
