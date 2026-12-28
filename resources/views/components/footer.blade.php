@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $waUrl = $whatsappService->url();
    $waNumber = $whatsappService->displayNumber();
    $waRaw = \App\Models\SiteSetting::get('whatsapp', 'number', '919670309308');
@endphp

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            {{-- Column 1: Brand --}}
            <div class="footer-brand">
                <div style="display:flex;align-items:center;gap:0.625rem;margin-bottom:1.5rem">
                    @if($logoDark)
                        <img src="{{ asset('storage/' . $logoDark) }}" alt="{{ $brand['name'] }} logo" width="36" height="36">
                    @else
                        <svg width="36" height="36" viewBox="0 0 64 64" fill="none" style="color:#fff">
                            <circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="1" opacity="0.3" fill="none"/>
                            <path d="M32 18A14 14 0 0 0 18 32A14 14 0 0 0 32 46H40V34H26" stroke="currentColor" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="44" y="22" width="4" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" rx="2"/>
                        </svg>
                    @endif
                    <span style="font-family:var(--font-display);font-weight:600;font-size:0.9rem;letter-spacing:0.2em;text-transform:uppercase;color:#fff">{{ strtoupper($brand['name']) }}</span>
                </div>
                <p>{{ $footerConfig['bio'] }}</p>
                <div class="footer-socials">
                    <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="17.5" x2="17.51" y2="17.5"/></svg>
                    </a>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21l8-6.4L22 2c-.4-1.2-2-2-3.2-2L2 2c-.4 0-.8.1-1.1.3C0 2.8 0 4.4 0 6.6c0 5.5 4.5 10 10 10 2.2 0 4.3-.7 6-1.9l6.4 6.4c.2.2.3.4.3.7v.8c0 2.2-1.8 4-4 4h-.8c-1.2 0-2.4-.4-3.2-1.2"/></svg>
                    </a>
                </div>
            </div>

            {{-- Column 2: Quick Links --}}
            <div class="footer-col">
                <h4>Explore</h4>
                <ul>
                    @foreach($footerCol1 as $item)
                        <li><a href="{{ $item->url_or_route }}" target="{{ $item->target() }}" rel="{{ $item->rel() }}">{{ $item->label }}</a></li>
                    @endforeach
                </ul>
            </div>

            {{-- Column 3: Services & Legal --}}
            <div class="footer-col">
                <h4>Services &amp; Legal</h4>
                <ul>
                    @foreach($footerCol2 as $item)
                        <li><a href="{{ $item->url_or_route }}" target="{{ $item->target() }}" rel="{{ $item->rel() }}">{{ $item->label }}</a></li>
                    @endforeach
                    @foreach($footerCol3 as $item)
                        <li><a href="{{ $item->url_or_route }}" target="{{ $item->target() }}" rel="{{ $item->rel() }}">{{ $item->label }}</a></li>
                    @endforeach
                </ul>
            </div>

            {{-- Column 4: Direct Contact --}}
            <div class="footer-cta-box">
                <h4>Ready to begin?</h4>
                <p>Book your free design consultation on WhatsApp.</p>
                <a href="{{ $waUrl }}" class="btn btn-cta btn-full" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>
                <span class="phone-link">
                    Or call <a href="tel:+{{ preg_replace('/\D/', '', $waRaw) }}">{{ $waNumber }}</a>
                </span>
            </div>
        </div>

        {{-- Quick contact strip --}}
        <div class="footer-quick">
            <h3>Quick Contact</h3>
            <div class="footer-quick-grid">
                <a href="tel:+{{ preg_replace('/\D/', '', $waRaw) }}">
                    <span class="icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2.02 2.02 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .86 3.36 12.83 12.83 0 0 0 3.32.86 2 2 0 0 1 1.72 2v3a2 2 0 0 1-1.11 1.79c-1.12-.62-2.3-1.13-3.52-1.42C8.17 14.37 7 13.17 7 12c0-1.17.83-2.37 2-2.73 1.17-.36 2.4-.61 3.73-.78 1.33-.18 2.7-.22 4.06-.22 1.34 0 2.67.04 3.99.2 1.4.18 2.7.56 3.91 1.23.9.49 1.67 1.28 2.12 2.23.54 1.16.82 2.42.82 3.79v3c0 1.11-.89 2-2 2h-3c-1.11 0-2-.89-2-2v-3c0-1.11.89-2 2-2h3c1.11 0 2 .89 2 2v3c0 1.11-.89 2-2 2h-3c-1.11 0-2-.89-2-2v-3c0-1.11.89-2 2-2h3c1.11 0 2 .89 2 2z"/></svg></span>
                    <div><div class="label">Call Now</div><div class="sublabel">{{ $waNumber }}</div></div>
                </a>
                <a href="{{ $waUrl }}" class="wa-quick" target="_blank" rel="noopener noreferrer">
                    <span class="icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21l8-6.4L22 2c-.4-1.2-2-2-3.2-2L2 2c-.4 0-.8.1-1.1.3C0 2.8 0 4.4 0 6.6c0 5.5 4.5 10 10 10 2.2 0 4.3-.7 6-1.9l6.4 6.4c.2.2.3.4.3.7v.8c0 2.2-1.8 4-4 4h-.8c-1.2 0-2.4-.4-3.2-1.2"/></svg></span>
                    <div><div class="label" style="color:#fff">WhatsApp Chat</div><div class="sublabel">Open chat</div></div>
                </a>
                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer">
                    <span class="icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="17.5" x2="17.51" y2="17.5"/></svg></span>
                    <div><div class="label">Instagram</div><div class="sublabel">{{ $instagramHandle }}</div></div>
                </a>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="footer-bottom">
            <p>{{ $brand['copyright'] }}</p>
            <div class="links">
                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="17.5" x2="17.51" y2="17.5"/></svg>
                    {{ $instagramHandle }}
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2.02 2.02 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .86 3.36 12.83 12.83 0 0 0 3.32.86 2 2 0 0 1 1.72 2v3a2 2 0 0 1-1.11 1.79c-1.12-.62-2.3-1.13-3.52-1.42C8.17 14.37 7 13.17 7 12c0-1.17.83-2.37 2-2.73 1.17-.36 2.4-.61 3.73-.78 1.33-.18 2.7-.22 4.06-.22 1.34 0 2.67.04 3.99.2 1.4.18 2.7.56 3.91 1.23.9.49 1.67 1.28 2.12 2.23.54 1.16.82 2.42.82 3.79v3c0 1.11-.89 2-2 2h-3c-1.11 0-2-.89-2-2v-3c0-1.11.89-2 2-2h3c1.11 0 2 .89 2 2v3c0 1.11-.89 2-2 2h-3c-1.11 0-2-.89-2-2v-3c0-1.11.89-2 2-2h3c1.11 0 2 .89 2 2z"/></svg>
                    {{ $waNumber }}
                </a>
                @if($footerConfig['show_back_to_top'])
                    <a href="#top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">Back to Top ↑</a>
                @endif
            </div>
        </div>
        @if($footerConfig['credit_line'])
            <p style="text-align:center;margin-top:1rem;font-size:0.75rem;color:rgba(255,255,255,0.4)">{!! $footerConfig['credit_line'] !!}</p>
        @endif
    </div>
</footer>
