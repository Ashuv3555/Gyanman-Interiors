@php
    $payload = $section?->payload ?? [];
    $title = $section?->title ?? $payload['title'] ?? '';
    $subtitle = $section?->subtitle ?? $payload['subtitle'] ?? '';
    $content = $payload['content'] ?? '';
    $styles = $payload['styles'] ?? [];
    $isVisible = $section?->is_visible ?? true;
@endphp

@if(!$isVisible)
    {{-- Section hidden by admin --}}
@else
    @php
        $css = [];
        if (!empty($styles['font_family'])) $css[] = "font-family: {$styles['font_family']}";
        if (!empty($styles['font_size'])) $css[] = "font-size: {$styles['font_size']}";
        if (!empty($styles['font_weight'])) $css[] = "font-weight: {$styles['font_weight']}";
        if (!empty($styles['text_color'])) $css[] = "color: {$styles['text_color']}";
        if (!empty($styles['bg_color'])) $css[] = "background-color: {$styles['bg_color']}";
        $styleString = implode('; ', $css);
    @endphp

    <div class="section-header" @if($styleString) style="{{ $styleString }}" @endif>
        @if($title)
            <div class="section-kicker reveal"><span class="line"></span><span class="text">{{ $title }}</span></div>
        @endif
        @if(isset($payload['kicker_title']) && $payload['kicker_title'])
            <div class="section-kicker reveal"><span class="line"></span><span class="text">{{ $payload['kicker_title'] }}</span></div>
        @endif
        <h2 class="section-title reveal">{{ $payload['h2_title'] ?? $title ?? 'Section Title' }}</h2>
        @if($subtitle)
            <p class="section-subhead reveal">{{ $subtitle }}</p>
        @endif
        @if(isset($payload['h2_subtitle']) && $payload['h2_subtitle'])
            <p class="section-subhead reveal">{{ $payload['h2_subtitle'] }}</p>
        @endif
    </div>

    {!! $content !!}
@endif
