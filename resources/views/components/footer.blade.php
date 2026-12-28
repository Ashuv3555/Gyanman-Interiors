@php
    $whatsappService = app(\App\Services\WhatsAppService::class);
    $waUrl = $whatsappService->url();
    $waNumber = $whatsappService->displayNumber();
    $waRaw = \App\Models\SiteSetting::get('whatsapp', 'number', '919670309308');
    $fk = $design['footer']['key'] ?? 'classic';
@endphp

<footer class="site-footer footer--{{ $fk }}">
    {{-- Optional top bands (CTA On Top / WhatsApp Band designs) --}}
    @if(in_array($fk, ['ctatop', 'newsletter']))
        <div class="footer-band footer-band--{{ $fk }}">
            <div class="container footer-band-inner">
                <div>
                    <h3>{{ $fk === 'ctatop' ? 'Ready to begin your space?' : 'Design tips & offers on WhatsApp' }}</h3>
                    <p>{{ $fk === 'ctatop' ? 'Book a free consultation — we reply in minutes.' : 'Follow ' . $instagramHandle . ' and chat with us directly.' }}</p>
                </div>
                <a href="{{ $waUrl }}" class="btn btn-wa" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>
            </div>
        </div>
    @endif

    {{-- Editorial statement (Editorial Statement design) --}}
    @if($fk === 'editorial')
        <div class="footer-statement">
            <div class="container">
                <p>{{ $brand['tagline'] }}</p>
            </div>
        </div>
    @endif

    {{-- Oversized social row (Big Socials design) --}}
    @if($fk === 'bigsocial')
        <div class="footer-social-row">
            <div class="container">
                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="17.5" x2="17.51" y2="17.5"/></svg>
                    Instagram
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                    WhatsApp
                </a>
                <a href="tel:+{{ preg_replace('/\D/', '', $waRaw) }}" aria-label="Call">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2.02 2.02 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .86 3.36 12.83 12.83 0 0 0 3.32.86 2 2 0 0 1 1.72 2v3a2 2 0 0 1-1.11 1.79c-1.12-.62-2.3-1.13-3.52-1.42C8.17 14.37 7 13.17 7 12"/></svg>
                    Call
                </a>
            </div>
        </div>
    @endif

    <div class="container">
        <div class="footer-grid{{ $fk === 'fivecol' ? ' footer-grid--5' : '' }}">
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
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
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

            {{-- Column 3: Services & Legal (split into two columns for the Five Columns design) --}}
            @if($fk === 'fivecol')
                <div class="footer-col">
                    <h4>Services</h4>
                    <ul>
                        @foreach($footerCol2 as $item)
                            <li><a href="{{ $item->url_or_route }}" target="{{ $item->target() }}" rel="{{ $item->rel() }}">{{ $item->label }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Legal</h4>
                    <ul>
                        @foreach($footerCol3 as $item)
                            <li><a href="{{ $item->url_or_route }}" target="{{ $item->target() }}" rel="{{ $item->rel() }}">{{ $item->label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @else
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
            @endif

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
                    <span class="icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" stroke="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg></span>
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
