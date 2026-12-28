{{-- Before / After section (Design Studio partial) --}}
<section class="section {{ ($sectionAlt ?? false) ? 'section-alt' : '' }}">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $beforeAfter->title ?? 'Space Transformations' }}</h2>
            <p class="section-subhead reveal">{{ $beforeAfter->subtitle ?? '' }}</p>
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
