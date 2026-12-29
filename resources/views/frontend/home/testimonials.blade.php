{{-- Testimonials section (Page Builder + Design Studio) --}}
<section class="section {{ ($sectionAlt ?? false) ? 'section-alt' : '' }}" @include('components.section-styles', ['section' => $section ?? null])>
    <div class="container">
        @php
            $secTitle = $section ? ($section->title ?? $section->payload['title'] ?? '') : ($testimonialsSection->title ?? '');
            $secSubtitle = $section ? ($section->subtitle ?? $section->payload['subtitle'] ?? '') : ($testimonialsSection->subtitle ?? '');
            $secKicker = $section ? ($section->payload['kicker_title'] ?? 'Client Stories') : 'Client Stories';
        @endphp
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">{{ $secKicker }}</span></div>
            <h2 class="section-title reveal">{{ $secTitle ?: 'Client Stories' }}</h2>
            <p class="section-subhead reveal">{{ $secSubtitle }}</p>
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
