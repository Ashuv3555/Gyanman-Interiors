@extends('layouts.frontend')

@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $hero = $page->section('hero');
    $phasesSection = $page->section('phases');
    $faqSection = $page->section('faq');
@endphp

@section('content')

<section class="page-header">
    <div class="tint tint-4"></div><div class="fade"></div>
    <div class="container page-header-content" @include('components.section-styles', ['section' => $hero])>
        <div class="hero-badge reveal" style="justify-content:center">
            <svg width="40" height="40" viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/><path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/></svg>
            <span>{{ strtoupper($brand['name']) }}</span>
        </div>
        <h1 class="reveal">{{ $hero->payload['title'] ?? $hero->title ?? 'Design Process' }}</h1>
        <p class="reveal">{{ $hero->payload['subtitle'] ?? $hero->subtitle ?? '' }}</p>
        <a href="{{ $whatsappService->url([], 'Hi Gyanman Interiors, I would like to request an interior design quote and understand your process.') }}" class="btn btn-cta reveal" target="_blank" rel="noopener noreferrer">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            Request Quote on WhatsApp
        </a>
    </div>
</section>

{{-- Phases --}}
<section class="section">
    <div class="container">
        <div class="section-header" @include('components.section-styles', ['section' => $phasesSection])>
            <div class="section-kicker reveal"><span class="line"></span><span class="text">{{ $phasesSection->payload['kicker_title'] ?? 'Editorial Story' }}</span></div>
            <h2 class="section-title reveal">{{ $phasesSection->payload['h2_title'] ?? $phasesSection->title ?? 'Phase by Phase' }}</h2>
            <p class="section-subhead reveal">{{ $phasesSection->payload['h2_subtitle'] ?? $phasesSection->subtitle ?? '' }}</p>
        </div>
        <div class="timeline reveal">
            <div class="timeline-line"></div>
            @foreach($phases as $phase)
                <div class="timeline-step">
                    <div class="timeline-num">{{ str_pad($phase->step_number, 2, '0', STR_PAD_LEFT) }}</div>
                    <h4>{{ $phase->title }}</h4>
                    <p>{{ $phase->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="section">
    <div class="container">
        <div class="section-header" @include('components.section-styles', ['section' => $faqSection])>
            <div class="section-kicker reveal"><span class="line"></span><span class="text">{{ $faqSection->payload['kicker_title'] ?? 'Help Center' }}</span></div>
            <h2 class="section-title reveal">{{ $faqSection->payload['h2_title'] ?? $faqSection->title ?? 'Frequently Asked Questions' }}</h2>
            <p class="section-subhead reveal">{{ $faqSection->payload['h2_subtitle'] ?? $faqSection->subtitle ?? '' }}</p>
        </div>
        <div class="faq-group">
            @foreach($faqs as $index => $faq)
                <div class="faq-item reveal">
                    <button class="faq-btn" aria-expanded="false">
                        <span class="qnum">{{ $index + 1 }}</span>
                        {{ $faq->question }}
                        <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-panel"><p>{{ $faq->answer }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection