@extends('layouts.frontend')

@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $hero = $page->section('hero');
    $waRaw = \App\Models\SiteSetting::get('whatsapp', 'number', '919670309308');
@endphp

@section('content')

<section class="page-header">
    <div class="tint tint-3"></div><div class="fade"></div>
    <div class="container page-header-content">
        <div class="hero-badge reveal" style="justify-content:center">
            <svg width="40" height="40" viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/><path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/></svg>
            <span>{{ strtoupper($brand['name']) }}</span>
        </div>
        <h1 class="reveal">{{ $hero->title ?? 'Get in Touch' }}</h1>
        <p class="reveal">{{ $hero->subtitle ?? '' }}</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            {{-- Left: WhatsApp card + quick contacts --}}
            <div>
                <div class="wa-card reveal">
                    <div class="wa-card-header">
                        <div class="wa-card-icon">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21l8-6.4L22 2c-.4-1.2-2-2-3.2-2L2 2c-.4 0-.8.1-1.1.3C0 2.8 0 4.4 0 6.6c0 5.5 4.5 10 10 10 2.2 0 4.3-.7 6-1.9l6.4 6.4c.2.2.3.4.3.7v.8c0 2.2-1.8 4-4 4h-.8c-1.2 0-2.4-.4-3.2-1.2"/></svg>
                        </div>
                        <div>
                            <h3>Direct WhatsApp Consultation</h3>
                            <p style="font-size:0.875rem;color:var(--color-ink-secondary)">Chat with {{ $brand['name'] }} directly</p>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1.75rem">
                        <span class="phone">{{ $waDisplayNumber }}</span>
                        <a href="{{ $whatsappService->url([], 'Hi Gyanman Interiors, I would like to book a free interior design consultation.') }}" class="open-link" target="_blank" rel="noopener noreferrer">
                            Open Chat
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:0.75rem">
                        <div style="display:flex;align-items:center;gap:0.75rem;font-size:0.875rem;color:var(--color-ink-secondary)">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--color-terracotta)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            Pre-filled message ready to send
                        </div>
                        <div style="display:flex;align-items:center;gap:0.75rem;font-size:0.875rem;color:var(--color-ink-secondary)">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--color-terracotta)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            No call charges — WhatsApp only
                        </div>
                    </div>
                </div>

                <div style="margin-top:2rem">
                    <h3 style="font-size:1.125rem;font-weight:600;margin-bottom:1rem">Quick Contact</h3>
                    <div class="quick-contact">
                        <a href="tel:+{{ preg_replace('/\D/', '', $waRaw) }}">
                            <span class="icon-circle" style="background:rgba(232,93,63,0.1);color:var(--color-terracotta)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2.02 2.02 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .86 3.36 12.83 12.83 0 0 0 3.32.86 2 2 0 0 1 1.72 2v3a2 2 0 0 1-1.11 1.79c-1.12-.62-2.3-1.13-3.52-1.42C8.17 14.37 7 13.17 7 12c0-1.17.83-2.37 2-2.73 1.17-.36 2.4-.61 3.73-.78 1.33-.18 2.7-.22 4.06-.22 1.34 0 2.67.04 3.99.2 1.4.18 2.7.56 3.91 1.23.9.49 1.67 1.28 2.12 2.23.54 1.16.82 2.42.82 3.79v3c0 1.11-.89 2-2 2h-3c-1.11 0-2-.89-2-2v-3c0-1.11.89-2 2-2h3c1.11 0 2 .89 2 2v3c0 1.11-.89 2-2 2h-3c-1.11 0-2-.89-2-2v-3c0-1.11.89-2 2-2h3c1.11 0 2 .89 2 2z"/></svg>
                            </span>
                            <div><div class="label">Call Now</div><div class="sublabel">{{ $waDisplayNumber }}</div></div>
                        </a>
                        <a href="{{ $whatsappService->url() }}" class="primary" target="_blank" rel="noopener noreferrer">
                            <span class="icon-circle" style="background:#fff;color:var(--color-cta)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21l8-6.4L22 2c-.4-1.2-2-2-3.2-2L2 2c-.4 0-.8.1-1.1.3C0 2.8 0 4.4 0 6.6c0 5.5 4.5 10 10 10 2.2 0 4.3-.7 6-1.9l6.4 6.4c.2.2.3.4.3.7v.8c0 2.2-1.8 4-4 4h-.8c-1.2 0-2.4-.4-3.2-1.2"/></svg>
                            </span>
                            <div><div class="label" style="color:#fff">WhatsApp Chat</div><div class="sublabel">Open chat</div></div>
                        </a>
                        <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer">
                            <span class="icon-circle" style="background:rgba(232,93,63,0.1);color:var(--color-terracotta)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="17.5" x2="17.51" y2="17.5"/></svg>
                            </span>
                            <div><div class="label">Instagram</div><div class="sublabel">{{ $instagramHandle }}</div></div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right: Consultation form --}}
            <div>
                <div class="form-card reveal">
                    <div style="display:flex;align-items:flex-start;gap:0.75rem;margin-bottom:2rem">
                        <div style="width:2.75rem;height:2.75rem;border-radius:var(--radius-sm);background:rgba(250,204,21,0.1);display:flex;align-items:center;justify-content:center;color:var(--color-mustard);flex-shrink:0">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,13"/></svg>
                        </div>
                        <div>
                            <h3 style="font-size:1.5rem;font-weight:600;margin-bottom:0.25rem">Consultation Form</h3>
                            <p style="font-size:0.875rem;color:var(--color-ink-secondary)">Fill this in and we'll open WhatsApp with your details</p>
                        </div>
                    </div>

                    <form id="consultationForm">
                        @csrf
                        <input type="hidden" name="source_page" value="contact">

                        <div class="form-group">
                            <label class="form-label" for="full_name">Full Name</label>
                            <input id="full_name" name="full_name" type="text" class="form-input" placeholder="e.g. Neha Sharma" required>
                            <span class="form-error" data-error="full_name"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number</label>
                            <input id="phone" name="phone" type="tel" class="form-input" placeholder="e.g. 98765 43210" required>
                            <span class="form-error" data-error="phone"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="city">City</label>
                            <input id="city" name="city" type="text" class="form-input" placeholder="e.g. Mumbai" required>
                            <span class="form-error" data-error="city"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="property_type">Property Type</label>
                            <select id="property_type" name="property_type" class="form-input" required>
                                <option value="" disabled selected>Select property type</option>
                                @foreach($propertyTypes as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                            <span class="form-error" data-error="property_type"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="budget_range">Approx. Budget</label>
                            <select id="budget_range" name="budget_range" class="form-input" required>
                                <option value="" disabled selected>Select budget</option>
                                @foreach($budgets as $budget)
                                    <option value="{{ $budget }}">{{ $budget }}</option>
                                @endforeach
                            </select>
                            <span class="form-error" data-error="budget_range"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="timeline">Preferred Timeline</label>
                            <select id="timeline" name="timeline" class="form-input" required>
                                <option value="" disabled selected>Select timeline</option>
                                @foreach($timelines as $time)
                                    <option value="{{ $time }}">{{ $time }}</option>
                                @endforeach
                            </select>
                            <span class="form-error" data-error="timeline"></span>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="notes">Project Notes</label>
                            <textarea id="notes" name="notes" rows="4" class="form-input" placeholder="Any specific rooms, style, or requirements..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-cta btn-full btn-lg" id="submitBtn">
                            Send via WhatsApp
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </button>
                        <p style="font-size:0.7rem;color:var(--color-ink-secondary);text-align:center;text-transform:uppercase;letter-spacing:0.1em;margin-top:0.75rem">100% static — opens WhatsApp directly, no backend</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
(function() {
    const form = document.getElementById('consultationForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        document.querySelectorAll('.form-error').forEach(el => el.textContent = '');
        document.querySelectorAll('.form-input').forEach(el => el.classList.remove('error'));

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        // Client-side validation
        let valid = true;
        const required = ['full_name', 'phone', 'city', 'property_type', 'budget_range', 'timeline'];
        required.forEach(field => {
            if (!data[field] || !data[field].trim()) {
                const err = document.querySelector('[data-error="' + field + '"]');
                if (err) err.textContent = 'This field is required';
                const input = form.elements[field];
                if (input) input.classList.add('error');
                valid = false;
            }
        });

        // Phone validation
        const phoneDigits = (data.phone || '').replace(/\D/g, '');
        if (phoneDigits.length < 10) {
            const err = document.querySelector('[data-error="phone"]');
            if (err) err.textContent = 'Please enter a valid phone number';
            form.elements.phone.classList.add('error');
            valid = false;
        }

        if (!valid) return;

        submitBtn.disabled = true;
        submitBtn.textContent = 'Opening WhatsApp…';

        fetch(form.action || '{{ route('contact.submit') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success && result.redirect_url) {
                window.location.href = result.redirect_url;
            } else {
                throw new Error('No redirect URL');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Fallback: build URL client-side
            const message = buildMessage(data);
            window.location.href = 'https://wa.me/{{ $waRaw }}?text=' + encodeURIComponent(message);
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Send via WhatsApp <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>';
        });
    });

    function buildMessage(data) {
        let lines = [
            'Hello {{ $brand['name'] }},',
            'I would like to book a free interior design consultation.',
            '',
            '*Name:* ' + data.full_name,
            '*Phone:* ' + data.phone,
            '*City:* ' + data.city,
            '*Property Type:* ' + data.property_type,
            '*Approx. Budget:* ' + data.budget_range,
            '*Preferred Timeline:* ' + data.timeline
        ];
        if (data.notes) lines.push('*Project Notes:* ' + data.notes);
        lines.push('', 'Source: Website Contact Form');
        return lines.join('\n');
    }
})();
</script>
@endpush
