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
    <div class="container page-header-content" @include('components.section-styles', ['section' => $hero])>
        <div class="hero-badge reveal" style="justify-content:center">
            <svg width="40" height="40" viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/><path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/></svg>
            <span>{{ strtoupper($brand['name']) }}</span>
        </div>
        <h1 class="reveal">{{ $hero->payload['title'] ?? $hero->title ?? 'Design Process & Packages' }}</h1>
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

{{-- Packages --}}
<section class="section section-alt">
    <div class="container">
        <div class="section-header" @include('components.section-styles', ['section' => $packagesSection])>
            <div class="section-kicker reveal"><span class="line"></span><span class="text">{{ $packagesSection->payload['kicker_title'] ?? 'Editorial Story' }}</span></div>
            <h2 class="section-title reveal">{{ $packagesSection->payload['h2_title'] ?? $packagesSection->title ?? 'Indicative Packages' }}</h2>
            <p class="section-subhead reveal">{{ $packagesSection->payload['h2_subtitle'] ?? $packagesSection->subtitle ?? '' }}</p>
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
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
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
