@php
    $payload = $section?->payload ?? [];
    $styles = $payload['styles'] ?? [];
    $css = [];

    if (!empty($styles['font_family'])) {
        $css[] = "font-family: {$styles['font_family']}";
    }
    if (!empty($styles['font_size'])) {
        $css[] = "font-size: {$styles['font_size']}";
    }
    if (!empty($styles['font_weight'])) {
        $css[] = "font-weight: {$styles['font_weight']}";
    }
    if (!empty($styles['text_color'])) {
        $css[] = "color: {$styles['text_color']}";
    }
    if (!empty($styles['bg_color'])) {
        $css[] = "background-color: {$styles['bg_color']}";
    }

    $styleString = implode('; ', $css);
@endphp

{{ $styleString }}
