{{-- Timeline / Process section (Design Studio partial) --}}
<section class="section {{ ($sectionAlt ?? false) ? 'section-alt' : '' }}">
    <div class="container">
        <div class="section-header">
            <div class="section-kicker reveal"><span class="line"></span><span class="text">Editorial Story</span></div>
            <h2 class="section-title reveal">{{ $timelineSection->title ?? 'Our Design & Execution Process' }}</h2>
            <p class="section-subhead reveal">{{ $timelineSection->subtitle ?? '' }}</p>
        </div>
        <div class="timeline reveal">
            <div class="timeline-line"></div>
            @foreach($timelinePhases as $phase)
                <div class="timeline-step">
                    <div class="timeline-num">{{ str_pad($phase->step_number, 2, '0', STR_PAD_LEFT) }}</div>
                    <h4>{{ $phase->title }}</h4>
                    <p>{{ $phase->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
