@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    if ($whatsappService->floatingEnabled()) {
        $waUrl = $whatsappService->url([], \App\Models\SiteSetting::get('whatsapp', 'default_template'));
        $position = $whatsappService->floatingPosition();
        $label = \App\Models\SiteSetting::get('whatsapp', 'floating_label', 'WhatsApp');
        $pulse = \App\Models\SiteSetting::get('whatsapp', 'pulse_animation', '1');
    }
@endphp

@if($whatsappService->floatingEnabled())
    <a href="{{ $waUrl }}"
       class="floating-wa {{ $position === 'bottom-left' ? 'floating-wa-left' : '' }} {{ $pulse ? '' : 'no-pulse' }}"
       target="_blank" rel="noopener noreferrer"
       aria-label="Message on WhatsApp"
       style="z-index: {{ \App\Models\SiteSetting::get('whatsapp', 'z_index', 9999) }};">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21l8-6.4L22 2c-.4-1.2-2-2-3.2-2L2 2c-.4 0-.8.1-1.1.3C0 2.8 0 4.4 0 6.6c0 5.5 4.5 10 10 10 2.2 0 4.3-.7 6-1.9l6.4 6.4c.2.2.3.4.3.7v.8c0 2.2-1.8 4-4 4h-.8c-1.2 0-2.4-.4-3.2-1.2"/></svg>
        {{ $label }}
    </a>
@endif
