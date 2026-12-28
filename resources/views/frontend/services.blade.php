@extends('layouts.frontend')

@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $hero = $page->section('hero');
@endphp

@section('content')

<section class="page-header">
    <div class="tint tint-2"></div><div class="fade"></div>
    <div class="container page-header-content">
        <div class="hero-badge reveal" style="justify-content:center">
            <svg width="40" height="40" viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/><path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/></svg>
            <span>{{ strtoupper($brand['name']) }}</span>
        </div>
        <h1 class="reveal">{{ $hero->title ?? 'Our Interior Services' }}</h1>
        <p class="reveal">{{ $hero->subtitle ?? '' }}</p>
        <a href="{{ $whatsappService->url([], 'Hi Gyanman Interiors, I would like to discuss your interior design services and request a quote.') }}" class="btn btn-cta reveal" target="_blank" rel="noopener noreferrer">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            Talk on WhatsApp
        </a>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="services-grid">
            @foreach($services as $service)
                <div class="card reveal" data-wa-service="{{ $service->title }}">
                    <div class="card-body" style="padding:2rem">
                        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:1.5rem">
                            <div class="card-icon" style="margin-bottom:0">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12H4l2 5 5-3 3 3 5-5 2 5z"/></svg>
                            </div>
                            <span style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:var(--color-terracotta)">{{ $service->category }}</span>
                        </div>
                        <h3 class="card-title" style="font-size:1.5rem">{{ $service->title }}</h3>
                        <p class="card-desc">{{ $service->short_description }}</p>

                        <div style="display:flex;flex-direction:column;gap:0.75rem;margin-bottom:2rem">
                            @if($service->variants)
                                <div style="display:flex;align-items:flex-start;gap:0.5rem;font-size:0.875rem;color:var(--color-ink-secondary)">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--color-terracotta)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px"><polyline points="20 6 9 17 4 12"/></svg>
                                    {{ implode(' · ', $service->variants) }}
                                </div>
                            @endif
                            @if($service->timeline_text)
                                <div style="display:flex;align-items:flex-start;gap:0.5rem;font-size:0.875rem;color:var(--color-ink-secondary)">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--color-terracotta)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    Typical timeline: {{ $service->timeline_text }}
                                </div>
                            @endif
                        </div>

                        @if($service->deliverables)
                            <h5 style="font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.12em;color:var(--color-ink-secondary);margin-bottom:0.75rem">What you get</h5>
                            <ul style="display:flex;flex-direction:column;gap:0.5rem;margin-bottom:2rem">
                                @foreach($service->deliverables as $deliverable)
                                    <li style="display:flex;align-items:flex-start;gap:0.5rem;font-size:0.875rem;color:var(--color-ink)">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--color-terracotta)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px"><polyline points="20 6 9 17 4 12"/></svg>
                                        {{ $deliverable }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <a href="{{ $whatsappService->url(['service_name' => $service->title], $service->whatsapp_template) }}" class="btn btn-cta btn-full" target="_blank" rel="noopener noreferrer">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21l8-6.4L22 2c-.4-1.2-2-2-3.2-2L2 2c-.4 0-.8.1-1.1.3C0 2.8 0 4.4 0 6.6c0 5.5 4.5 10 10 10 2.2 0 4.3-.7 6-1.9l6.4 6.4c.2.2.3.4.3.7v.8c0 2.2-1.8 4-4 4h-.8c-1.2 0-2.4-.4-3.2-1.2"/></svg>
                            WhatsApp Enquiry — {{ $service->title }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="cta-band reveal">
            <h3>Not sure where to start?</h3>
            <p>Book a free discovery call. We'll listen to your brief, suggest the right service, and share an indicative timeline — all over WhatsApp.</p>
            <a href="{{ $whatsappService->url([], 'Hi Gyanman Interiors, I am not sure which interior service suits my home. Can you guide me and book a free discovery consultation?') }}" class="btn btn-wa btn-lg" target="_blank" rel="noopener noreferrer">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21l8-6.4L22 2c-.4-1.2-2-2-3.2-2L2 2c-.4 0-.8.1-1.1.3C0 2.8 0 4.4 0 6.6c0 5.5 4.5 10 10 10 2.2 0 4.3-.7 6-1.9l6.4 6.4c.2.2.3.4.3.7v.8c0 2.2-1.8 4-4 4h-.8c-1.2 0-2.4-.4-3.2-1.2"/></svg>
                Book Free Discovery Call
            </a>
            <p class="note">Or call <a href="tel:+{{ preg_replace('/\D/', '', \App\Models\SiteSetting::get('whatsapp', 'number', '919670309308')) }}">{{ $waDisplayNumber }}</a></p>
        </div>
    </div>
</section>

@endsection
