@extends('layouts.frontend')

@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $hero = $page->section('hero');
    $phasesSection = $page->section('phases');
    $packagesSection = $page->section('packages');
    $faqSection = $page->section('faq');
@endphp

@section('content')

<section class="page-header">
    <div class="tint tint-4"></div><div class="fade"></div>
    <div class="container page-header-content">
        <div class="hero-badge reveal" style="justify-content:center">
            <svg width="40" height="40" viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/><path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/></svg>
            <span>{{ strtoupper($brand['name']) }}</span>
        </div>
        <h1 class="reveal">{{ $hero->title ?? 'Design Process & Packages' }}</h1>
        <p class="reveal">{{ $hero->subtitle ?? '' }}</p>
        <a href="{{ $whatsappService->url([], 'Hi Gyanman Interiors, I would like to request an interior design quote and understand your process.') }}" class="btn btn-cta reveal" target="_blank" rel="noopener noreferrer">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            Request Quote on WhatsApp
        </a>
    </div>
</section>

{{-- Phases --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $phasesSection->title ?? 'Phase by Phase' }}</h2>
            <p class="section-subhead reveal">{{ $phasesSection->subtitle ?? '' }}</p>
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

{{-- Packages --}}
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $packagesSection->title ?? 'Indicative Packages' }}</h2>
            <p class="section-subhead reveal">{{ $packagesSection->subtitle ?? '' }}</p>
        </div>
        <div class="tiers-grid">
            @foreach($packages as $package)
                <div class="tier-card reveal {{ $package->is_popular ? 'popular' : '' }}">
                    @if($package->badge_text)
                        <span class="tier-badge">{{ $package->badge_text }}</span>
                    @endif
                    <div class="tier-body">
                        <div style="display:flex;align-items:baseline;gap:0.5rem;margin-bottom:0.5rem">
                            <span class="tier-price">{{ $package->price_label }}</span>
                        </div>
                        <p class="tier-desc">{{ $package->audience_text }}</p>
                        @if($package->features)
                            <ul class="tier-features">
                                @foreach($package->features as $feature)
                                    <li>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        <a href="{{ $whatsappService->url(['package_name' => $package->name], $package->whatsapp_template) }}"
                           class="btn {{ $package->is_popular ? 'btn-cta' : 'btn-ghost' }} btn-full" target="_blank" rel="noopener noreferrer">
                            @if($package->is_popular)
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21l8-6.4L22 2c-.4-1.2-2-2-3.2-2L2 2c-.4 0-.8.1-1.1.3C0 2.8 0 4.4 0 6.6c0 5.5 4.5 10 10 10 2.2 0 4.3-.7 6-1.9l6.4 6.4c.2.2.3.4.3.7v.8c0 2.2-1.8 4-4 4h-.8c-1.2 0-2.4-.4-3.2-1.2"/></svg>
                            @else
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            @endif
                            {{ $package->is_popular ? 'Request Quote on WhatsApp' : 'Request Quote' }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        <p style="text-align:center;font-size:0.75rem;color:var(--color-ink-secondary);margin-top:2.5rem">* Indicative per-square-foot pricing excludes GST and site-specific factors. Final quote after measurement and design sign-off.</p>
    </div>
</section>

{{-- FAQ --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Help Center</span></div>
            <h2 class="section-title reveal">{{ $faqSection->title ?? 'Frequently Asked Questions' }}</h2>
            <p class="section-subhead reveal">{{ $faqSection->subtitle ?? '' }}</p>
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
