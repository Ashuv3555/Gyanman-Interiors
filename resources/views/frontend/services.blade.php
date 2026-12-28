@extends('layouts.frontend')

@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $hero = $page->section('hero');
@endphp

@section('content')

<section class="page-header">
    <div class="tint tint-2"></div><div class="fade"></div>
    <div class="container page-header-content" @include('components.section-styles', ['section' => $hero])>
        <div class="hero-badge reveal" style="justify-content:center">
            <svg width="40" height="40" viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/><path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/></svg>
            <span>{{ strtoupper($brand['name']) }}</span>
        </div>
        <h1 class="reveal">{{ $hero->payload['title'] ?? $hero->title ?? 'Our Interior Services' }}</h1>
        <p class="reveal">{{ $hero->payload['subtitle'] ?? $hero->subtitle ?? '' }}</p>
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
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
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
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" stroke="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                Book Free Discovery Call
            </a>
            <p class="note">Or call <a href="tel:+{{ preg_replace('/\D/', '', \App\Models\SiteSetting::get('whatsapp', 'number', '919670309308')) }}">{{ $waDisplayNumber }}</a></p>
        </div>
    </div>
</section>

@endsection
