{{-- Testimonials section (Design Studio partial) --}}
<section class="section {{ ($sectionAlt ?? false) ? 'section-alt' : '' }}">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Client Stories</span></div>
            <h2 class="section-title reveal">{{ $testimonialsSection->title ?? 'Client Stories' }}</h2>
            <p class="section-subhead reveal">{{ $testimonialsSection->subtitle ?? '' }}</p>
        </div>
        <div class="testimonial-list testimonial-list--wide">
            @foreach($testimonials as $testimonial)
                <div class="testimonial reveal">
                    <img src="{{ $testimonial->getAvatarUrl() }}" alt="{{ $testimonial->client_name }}" loading="lazy">
                    <div>
                        <div class="stars">{{ str_repeat('★', $testimonial->rating) }}{{ str_repeat('☆', 5 - $testimonial->rating) }}</div>
                        <p class="quote">"{{ $testimonial->quote }}"</p>
                        <span class="author">{{ $testimonial->client_name }}</span>
                        <span class="place"> · {{ $testimonial->location }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
