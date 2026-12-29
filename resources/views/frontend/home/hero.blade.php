@php
    $hs = $homeDesign['hero'] ?? 'split';
    $heroStyles = $hero ? $hero->payload['styles'] ?? [] : [];
    $heroCss = [];
    if (!empty($heroStyles['font_family'])) $heroCss[] = "font-family: {$heroStyles['font_family']}";
    if (!empty($heroStyles['font_size'])) $heroCss[] = "font-size: {$heroStyles['font_size']}";
    if (!empty($heroStyles['font_weight'])) $heroCss[] = "font-weight: {$heroStyles['font_weight']}";
    if (!empty($heroStyles['text_color'])) $heroCss[] = "color: {$heroStyles['text_color']}";
    if (!empty($heroStyles['bg_color'])) $heroCss[] = "background-color: {$heroStyles['bg_color']}";
    $heroStyleString = implode('; ', $heroCss);
@endphp

@if($hs === 'full')

    {{-- ===== HERO: Grand Full-Bleed ===== --}}
    <section class="hero hero--full" @if($heroStyleString) style="{{ $heroStyleString }}" @endif>
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1920&q=85&auto=format&fit=crop" alt="Luxury interior architecture" loading="eager" decoding="async">
            <div class="overlay"></div>
            <div class="tint"></div>
        </div>
        <div class="container hero-content">
            <div class="hero-full-inner">
                @include('frontend.home._hero-copy')
            </div>
        </div>
    </section>

@elseif($hs === 'centered')

    {{-- ===== HERO: Center Stage ===== --}}
    <section class="hero hero--centered" @if($heroStyleString) style="{{ $heroStyleString }}" @endif>
        <div class="hero-bg hero-bg--soft">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1920&q=85&auto=format&fit=crop" alt="Luxury interior architecture" loading="eager" decoding="async">
            <div class="overlay"></div>
        </div>
        <div class="container hero-content">
            <div class="hero-center-inner">
                @include('frontend.home._hero-copy')
            </div>
        </div>
    </section>

@elseif($hs === 'minimal')

    {{-- ===== HERO: Type First ===== --}}
    <section class="hero hero--minimal" @if($heroStyleString) style="{{ $heroStyleString }}" @endif>
        <div class="container hero-content">
            <div class="hero-grid">
                <div class="hero-minimal-copy">
                    @include('frontend.home._hero-copy')
                </div>
                <div class="hero-minimal-panel reveal">
                    <div class="panel-quote">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/></svg>
                        <p>Interiors that hold your story — measured, rendered, and delivered in 45 days.</p>
                    </div>
                    <div class="panel-rule"></div>
                    <div class="panel-cta">
                        <span>Talk to a designer</span>
                        <a href="{{ $whatsappService->url() }}" target="_blank" rel="noopener noreferrer">WhatsApp now →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@elseif($hs === 'reverse')

    {{-- ===== HERO: Gallery Reverse ===== --}}
    <section class="hero hero--reverse" @if($heroStyleString) style="{{ $heroStyleString }}" @endif>
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1920&q=85&auto=format&fit=crop" alt="Luxury interior architecture" loading="eager" decoding="async">
            <div class="overlay"></div>
            <div class="tint"></div>
        </div>
        <div class="container hero-content">
            <div class="hero-grid">
                <div class="hero-img-card">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=1100&q=85&auto=format&fit=crop" alt="Interior architecture" loading="lazy">
                    <div class="hero-img-overlay"></div>
                    <div class="hero-img-stats">
                        <div class="hero-img-stat"><span class="val">₹50L+</span><span class="lbl">Projects delivered</span></div>
                        <div class="hero-img-divider"></div>
                        <div class="hero-img-stat"><span class="val">4.9★</span><span class="lbl">Client rating</span></div>
                    </div>
                </div>
                <div>
                    @include('frontend.home._hero-copy')
                </div>
            </div>
        </div>
    </section>

@elseif($hs === 'panel')

    {{-- ===== HERO: Overlap Panel ===== --}}
    <section class="hero hero--panel" @if($heroStyleString) style="{{ $heroStyleString }}" @endif>
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1920&q=85&auto=format&fit=crop" alt="Luxury interior architecture" loading="eager" decoding="async">
            <div class="overlay"></div>
        </div>
        <div class="container hero-content">
            <div class="hero-panel-card reveal">
                @include('frontend.home._hero-copy')
            </div>
        </div>
    </section>

@else

    {{-- ===== HERO: Editorial Split (classic default) ===== --}}
    <section class="hero" @if($heroStyleString) style="{{ $heroStyleString }}" @endif>
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1920&q=85&auto=format&fit=crop" alt="Luxury interior architecture" loading="eager" decoding="async">
            <div class="overlay"></div>
            <div class="tint"></div>
        </div>
        <div class="container hero-content">
            <div class="hero-grid">
                <div>
                    @include('frontend.home._hero-copy')
                </div>

                <div class="hero-img-card">
                    <img src="https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1100&q=85&auto=format&fit=crop" alt="Interior architecture" loading="lazy">
                    <div class="hero-img-overlay"></div>
                    <div class="hero-img-stats">
                        <div class="hero-img-stat"><span class="val">₹50L+</span><span class="lbl">Projects delivered</span></div>
                        <div class="hero-img-divider"></div>
                        <div class="hero-img-stat"><span class="val">4.9★</span><span class="lbl">Client rating</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endif
