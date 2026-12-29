{{-- Instagram section (Page Builder + Design Studio) --}}
<section class="section {{ ($sectionAlt ?? false) ? 'section-alt' : '' }}" @include('components.section-styles', ['section' => $section ?? null])>
    <div class="container">
        @php
            $secTitle = $section ? ($section->title ?? $section->payload['title'] ?? '') : ($instagramSection->title ?? '');
            $secSubtitle = $section ? ($section->subtitle ?? $section->payload['subtitle'] ?? '') : ($instagramSection->subtitle ?? '');
            $secKicker = $section ? ($section->payload['kicker_title'] ?? 'Editorial Story') : 'Editorial Story';
        @endphp
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">{{ $secKicker }}</span></div>
            <h2 class="section-title reveal">{{ $secTitle ?: 'Instagram Preview' }}</h2>
            <p class="section-subhead reveal">{{ $secSubtitle ?: 'Follow ' . $instagramHandle }}</p>
        </div>
        <div class="insta-grid reveal">
            @foreach(['photo-1600210492486-942843b778dc','photo-1586023492125-27b2c045efd7','photo-1600585154340-be6161a56a0c','photo-1512918787808-63b2f91a9f35','photo-1497366216548-37526070297c','photo-1556912143-4be9e0a1c0b6'] as $i => $imgId)
                <div><img src="https://images.unsplash.com/{{ $imgId }}?w=300&q=70&auto=format&fit=crop&seed={{ 100 + $i }}" alt="Instagram preview" loading="lazy"></div>
            @endforeach
        </div>
        <div style="text-align:center;margin-top:2rem">
            <a href="{{ $instagramUrl }}" class="card-link" target="_blank" rel="noopener noreferrer">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z\"/><line x1="17.5" y1="17.5" x2="17.51" y2="17.5\"/></svg>
                View Instagram Feed
            </a>
        </div>
    </div>
</section>
