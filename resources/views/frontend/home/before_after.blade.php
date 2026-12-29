{{-- Before / After section (Page Builder + Design Studio) --}}
<section class="section {{ ($sectionAlt ?? false) ? 'section-alt' : '' }}" @include('components.section-styles', ['section' => $section ?? null])>
    <div class="container">
        @php
            $secTitle = $section ? ($section->title ?? $section->payload['title'] ?? '') : ($beforeAfter->title ?? '');
            $secSubtitle = $section ? ($section->subtitle ?? $section->payload['subtitle'] ?? '') : ($beforeAfter->subtitle ?? '');
            $secKicker = $section ? ($section->payload['kicker_title'] ?? 'Editorial Story') : 'Editorial Story';
        @endphp
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">{{ $secKicker }}</span></div>
            <h2 class="section-title reveal">{{ $secTitle ?: 'Space Transformations' }}</h2>
            <p class="section-subhead reveal">{{ $secSubtitle }}</p>
        </div>
        <div class="ba-slider reveal" id="baSlider">
            <div class="ba-before" id="baBefore">
                <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=1400&q=85&auto=format&fit=crop" alt="Before" loading="lazy">
            </div>
            <img src="https://images.unsplash.com/photo-1600210492486-942843b778dc?w=1400&q=85&auto=format&fit=crop" alt="After" loading="lazy">
            <div class="ba-label before">Before</div>
            <div class="ba-label after">After</div>
            <div class="ba-handle" id="baHandle" aria-label="Drag to compare" role="slider" aria-valuemin="0" aria-valuemax="100" aria-valuenow="50"></div>
            <div class="ba-hint">Drag to compare</div>
        </div>
    </div>
</section>
