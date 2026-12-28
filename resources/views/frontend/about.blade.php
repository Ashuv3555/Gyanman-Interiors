@extends('layouts.frontend')

@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $hero = $page->section('hero');
    $philosophy = $page->section('philosophy');
    $principles = $page->section('principles');
    $vendors = $page->section('vendors');
    $founder = $page->section('founder_note');

    $principlesData = [
        ['title' => 'Context-First Design', 'desc' => 'Every space responds to its architecture, light, and the people who inhabit it.', 'icon' => 'M22 12H4l2 5 5-3 3 3 5-5 2 5z'],
        ['title' => 'Material Integrity', 'desc' => 'We source BIS-grade woods, laminates, stones, and hardware with transparent provenance.', 'icon' => 'M3 11h18v10H3zM7 11V7a5 5 0 0 1 10 0v4'],
        ['title' => 'Timeless Aesthetics', 'desc' => 'Editorial restraint — spaces that feel current today and classic tomorrow.', 'icon' => 'M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5'],
        ['title' => 'Honest Timelines', 'desc' => 'Realistic schedules with weekly site updates — no hidden delays or surprise costs.', 'icon' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zM12 6v6l4 2'],
    ];
    $vendorList = ['Asian Paints', 'Hettich', 'Blum', 'Greenply', 'Saint-Gobain', 'Jaquar', 'Kohler', 'Somany'];
@endphp

@section('content')

<section class="page-header">
    <div class="tint tint-1"></div><div class="fade"></div>
    <div class="container page-header-content">
        <div class="hero-badge reveal" style="justify-content:center">
            <svg width="40" height="40" viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/><path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/></svg>
            <span>{{ strtoupper($brand['name']) }}</span>
        </div>
        <h1 class="reveal">{{ $hero->title ?? 'Crafting Spaces That Feel Like Your Heaven Place' }}</h1>
        <p class="reveal">{{ $hero->subtitle ?? '' }}</p>
        <a href="{{ $whatsappService->url([], 'Hi Gyanman Interiors, I read your About page and would like to book a free design consultation.') }}" class="btn btn-wa reveal" target="_blank" rel="noopener noreferrer">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
            Start a Conversation
        </a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $philosophy->title ?? 'Our Philosophy' }}</h2>
            <p class="section-subhead reveal">{{ $philosophy->subtitle ?? '' }}</p>
        </div>
        <div class="philosophy-grid">
            <div class="philosophy-img reveal">
                <img src="https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1100&q=85&auto=format&fit=crop" alt="Studio philosophy" loading="lazy">
                <div class="caption">
                    <span class="tagline">"{{ $brand['tagline'] }}"</span>
                    <span class="brand">{{ $brand['name'] }}</span>
                </div>
            </div>
            <div class="reveal">
                <h3 style="font-size:1.5rem;font-weight:600;margin-bottom:1rem">Designing for how you live</h3>
                <p style="font-size:1.1rem;color:var(--color-ink-secondary);line-height:1.7;margin-bottom:1.75rem">We believe your home is your sanctuary — your heaven place. Our process begins by listening: to your routines, your memories, and the way you want each room to feel. From there, we shape layouts, choose materials, and direct execution so the finished space is unmistakably yours.</p>
                <p style="font-size:1.1rem;color:var(--color-ink-secondary);line-height:1.7;margin-bottom:2.25rem">Every project receives a dedicated design lead, transparent pricing, and weekly progress updates — because trust is built in the details.</p>
                <a href="{{ $whatsappService->url() }}" class="btn btn-cta" target="_blank" rel="noopener noreferrer">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    Book a Consultation
                </a>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $principles->title ?? 'Core Design Principles' }}</h2>
            <p class="section-subhead reveal">{{ $principles->subtitle ?? '' }}</p>
        </div>
        <div class="principles-grid">
            @foreach($principlesData as $p)
                <div class="principle-card reveal">
                    <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $p['icon'] }}"/></svg></div>
                    <h4>{{ $p['title'] }}</h4>
                    <p>{{ $p['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $vendors->title ?? 'Material & Vendor Standards' }}</h2>
            <p class="section-subhead reveal">{{ $vendors->subtitle ?? '' }}</p>
        </div>
        <div class="vendor-strip reveal">
            @foreach($vendorList as $vendor)
                <span class="vendor-chip">{{ $vendor }}</span>
            @endforeach
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container">
        <div class="founder-note reveal">
            <div class="section-kicker" style="margin-bottom:1rem"><span class="line"></span><span class="text" style="color:var(--color-terracotta)">In our own words</span></div>
            <h2 class="section-title" style="font-size:2rem;margin-bottom:1rem">{{ $founder->title ?? 'A Note from the Design Lead' }}</h2>
            <blockquote>"A room should never shout — it should welcome. At {{ $brand['name'] }}, we edit relentlessly so that every material, every proportion, and every detail serves the life you want to live. Your heaven place begins with a conversation."</blockquote>
            <a href="{{ $whatsappService->url([], 'Hi Gyanman Interiors, I read your About page and would like to book a free design consultation.') }}" class="cta-link" target="_blank" rel="noopener noreferrer">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                Message on WhatsApp
            </a>
        </div>
    </div>
</section>

@endsection
