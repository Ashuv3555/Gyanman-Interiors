@extends('layouts.frontend')

@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $hero = $page->section('hero');

    // Active Design Studio homepage design (#1–#20)
    $homeDesign = $design['home'];

    $metricsData = [
        ['value' => '150', 'suffix' => '+', 'label' => 'Spaces Transformed'],
        ['value' => '45', 'suffix' => ' Days', 'label' => 'Delivery Promise'],
        ['value' => '10', 'suffix' => ' Years', 'label' => 'Material Warranty'],
        ['value' => '4.9', 'suffix' => '★', 'label' => 'Client Rating'],
    ];

    // Sections from Page Builder (DB-driven). Fallback to design order if none exist.
    $pageSections = $page->visibleSections()->get()->keyBy('section_key');
    $designOrder = $homeDesign['order'];
@endphp

@section('content')

<div class="home-design home-design--{{ $homeDesign['style'] }}" data-home-design="{{ $homeDesign['key'] }}">

    {{-- Hero (design-driven style: split | full | centered | minimal | reverse | panel) --}}
    @include('frontend.home.hero')

    {{-- Sections: use Page Builder sections if they exist, else design order --}}
    @php
        $renderedKeys = [];
    @endphp

    @foreach($pageSections as $sectionKey => $section)
        @if(in_array($sectionKey, $designOrder))
            @include('frontend.home.' . $sectionKey, ['section' => $section, 'sectionAlt' => true])
            @php $renderedKeys[] = $sectionKey; @endphp
        @endif
    @endforeach

    {{-- Render remaining design-order sections that have no DB section (fallback) --}}
    @foreach($designOrder as $i => $sectionKey)
        @if(!in_array($sectionKey, $renderedKeys))
            @include('frontend.home.' . $sectionKey, ['section' => null, 'sectionAlt' => $i % 2 === 1])
        @endif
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
