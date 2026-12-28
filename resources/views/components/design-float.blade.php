{{--
    Design Studio — floating button (admins/editors only, homepage).
    Lets a logged-in admin pick any of 20 homepage / header / footer designs.
--}}
@auth
    @php
        $currentUser = auth()->user();
        $dsCanUse = $currentUser && $currentUser->isEditor();
        $dsOnHome = request()->routeIs('home');
        $dsActive = [
            'home'   => $design['home_id'] ?? 1,
            'header' => $design['header_id'] ?? 1,
            'footer' => $design['footer_id'] ?? 1,
        ];
        $dsTabs = [
            'home'   => ['label' => 'Homepage', 'num' => 20],
            'header' => ['label' => 'Header', 'num' => 20],
            'footer' => ['label' => 'Footer', 'num' => 20],
        ];
    @endphp

    @if($dsCanUse && $dsOnHome)
        <div class="ds-root" id="dsRoot">
            {{-- Floating action button --}}
            <button type="button" class="ds-fab" id="dsFab" aria-haspopup="dialog" aria-controls="dsModal" title="Design Studio">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22a10 10 0 1 1 10-10c0 2.5-2 3-3.5 3H16a2.5 2.5 0 0 0-2 4c.5 1.5-.5 3-2 3-1 0-1.5-.6-2-1z"/><circle cx="7.5" cy="11.5" r="1"/><circle cx="11" cy="7.5" r="1"/><circle cx="16" cy="9" r="1"/></svg>
                <span>Design Studio</span>
            </button>

            {{-- Modal --}}
            <div class="ds-overlay" id="dsOverlay" hidden></div>
            <div class="ds-modal" id="dsModal" role="dialog" aria-modal="true" aria-label="Design Studio" hidden>
                <div class="ds-head">
                    <div>
                        <h3>🎨 Design Studio</h3>
                        <p>Click any design to apply it instantly. Only you (admin) see this panel.</p>
                    </div>
                    <button type="button" class="ds-close" id="dsClose" aria-label="Close">×</button>
                </div>

                <div class="ds-tabs" role="tablist">
                    @foreach($dsTabs as $tabKey => $tab)
                        <button type="button" class="ds-tab {{ $tabKey === 'home' ? 'active' : '' }}" data-tab="{{ $tabKey }}" role="tab">
                            {{ $tab['label'] }} <span>{{ $tab['num'] }} designs</span>
                        </button>
                    @endforeach
                </div>

                <form method="POST" action="{{ route('admin.designs.save') }}" id="dsForm">
                    @csrf
                    <input type="hidden" name="type" id="dsType" value="home">
                    <input type="hidden" name="id" id="dsId" value="1">

                    @foreach(['home', 'header', 'footer'] as $dsType)
                        <div class="ds-panel {{ $dsType === 'home' ? 'active' : '' }}" data-panel="{{ $dsType }}" role="tabpanel">
                            <div class="ds-grid">
                                @foreach($designOptions[$dsType] as $dsNum => $dsOpt)
                                    <button type="button"
                                            class="ds-card {{ $dsActive[$dsType] === (int) $dsNum ? 'active' : '' }}"
                                            data-type="{{ $dsType }}" data-id="{{ (int) $dsNum }}">
                                        <span class="ds-num">{{ str_pad($dsNum, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="ds-card-body">
                                            <span class="ds-name">{{ $dsOpt['name'] }}</span>
                                            <span class="ds-desc">{{ $dsOpt['desc'] }}</span>
                                        </span>

                                        {{-- Mini wireframe preview --}}
                                        @if($dsType === 'home')
                                            <span class="ds-wire ds-wire--home">
                                                <i class="w-hero" style="height:{{ 34 + (($dsNum * 7) % 22) }}%"></i>
                                                <i style="width:{{ 62 + (($dsNum * 11) % 30) }}%"></i>
                                                <i style="width:{{ 48 + (($dsNum * 13) % 40) }}%"></i>
                                                <i style="width:{{ 70 + (($dsNum * 5) % 25) }}%"></i>
                                            </span>
                                        @elseif($dsType === 'header')
                                            <span class="ds-wire ds-wire--hdr">
                                                <i class="w-logo"></i><i class="w-nav"></i><i class="w-btn"></i>
                                            </span>
                                        @else
                                            <span class="ds-wire ds-wire--ftr">
                                                <i class="w-brand"></i><i></i><i></i><i class="w-cta"></i>
                                            </span>
                                        @endif

                                        @if($dsActive[$dsType] === (int) $dsNum)
                                            <span class="ds-check">✓ Active</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </form>

                <div class="ds-foot">
                    <span>20 homepage · 20 header · 20 footer designs — applied site-wide for every visitor.</span>
                    <button type="button" class="ds-done" id="dsDone">Done</button>
                </div>
            </div>

            {{-- Applied toast --}}
            @if(session('design_applied'))
                <div class="ds-toast" id="dsToast">✓ {{ session('design_applied') }}</div>
            @endif
        </div>

        <style>
            /* [hidden] must win over display:flex/block below — this was the close bug */
            .ds-overlay[hidden], .ds-modal[hidden] { display: none !important; }

            .ds-root { position: fixed; left: 1.25rem; bottom: 1.25rem; z-index: 9998; font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif); }
            .ds-fab {
                display: inline-flex; align-items: center; gap: 0.5rem;
                background: #111827; color: #fff; border: none; cursor: pointer;
                padding: 0.7rem 1.05rem; border-radius: 999px; font-weight: 700; font-size: 0.75rem;
                letter-spacing: 0.06em; text-transform: uppercase;
                box-shadow: 0 12px 30px -8px rgba(17,24,39,0.45); transition: transform .2s, background .2s;
            }
            .ds-fab:hover { background: #1D4ED8; transform: translateY(-2px); }
            .ds-root.ds-open .ds-fab { display: none; }
            .ds-overlay { position: fixed; inset: 0; background: rgba(17,24,39,0.55); backdrop-filter: blur(3px); z-index: 9998; }
            .ds-modal {
                position: fixed; z-index: 9999; left: 50%; top: 50%; transform: translate(-50%, -50%) scale(.96);
                width: min(620px, calc(100vw - 1.5rem)); max-height: min(86vh, 780px);
                background: #fff; border-radius: 14px; overflow: hidden;
                display: flex; flex-direction: column; box-shadow: 0 30px 70px -20px rgba(0,0,0,0.5);
                opacity: 0; transition: opacity .18s ease, transform .18s ease;
            }
            .ds-root.ds-open .ds-modal { opacity: 1; transform: translate(-50%, -50%) scale(1); }
            .ds-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 0.75rem; padding: 0.85rem 1rem; border-bottom: 1px solid #E2E8F0; flex-shrink: 0; }
            .ds-head h3 { margin: 0 0 0.15rem; font-size: 0.95rem; color: #111827; }
            .ds-head p { margin: 0; font-size: 0.7rem; color: #4B5563; }
            .ds-close { background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer; color: #4B5563; padding: 0 0.35rem; }
            .ds-close:hover { color: #9E1B32; }
            .ds-tabs { display: flex; gap: 0.4rem; padding: 0.7rem 1rem 0; flex-wrap: wrap; flex-shrink: 0; }
            .ds-tab {
                background: #F1F5F9; border: 1px solid #E2E8F0; border-radius: 999px; cursor: pointer;
                padding: 0.4rem 0.85rem; font-size: 0.72rem; font-weight: 700; color: #4B5563; transition: all .2s;
            }
            .ds-tab span { font-weight: 500; opacity: 0.65; margin-left: 0.3rem; font-size: 0.65rem; }
            .ds-tab.active { background: #111827; border-color: #111827; color: #fff; }
            /* Form must fill remaining modal height so the panel can scroll */
            #dsForm { flex: 1 1 auto; min-height: 0; display: flex; flex-direction: column; }
            .ds-panel { display: none; flex: 1 1 auto; min-height: 0; padding: 0.8rem 1rem; overflow-y: auto; -webkit-overflow-scrolling: touch; }
            .ds-panel.active { display: flex; flex-direction: column; }
            .ds-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(172px, 1fr)); gap: 0.6rem; align-content: start; }

            /* Visible scrollbar for the design list */
            .ds-panel::-webkit-scrollbar { width: 9px; }
            .ds-panel::-webkit-scrollbar-track { background: #F1F5F9; border-radius: 999px; margin: 0.4rem 0; }
            .ds-panel::-webkit-scrollbar-thumb { background: #94A3B8; border-radius: 999px; border: 2px solid #F1F5F9; }
            .ds-panel::-webkit-scrollbar-thumb:hover { background: #1D4ED8; }
            .ds-panel { scrollbar-width: thin; scrollbar-color: #94A3B8 #F1F5F9; }
            .ds-card {
                position: relative; text-align: left; background: #fff; border: 1.5px solid #E2E8F0; border-radius: 10px;
                padding: 0.6rem 0.65rem 0.55rem; cursor: pointer; transition: all .18s; display: flex; flex-direction: column; gap: 0.4rem;
            }
            .ds-card:hover { border-color: #1D4ED8; transform: translateY(-2px); box-shadow: 0 10px 24px -12px rgba(29,78,216,0.4); }
            .ds-card.active { border-color: #9E1B32; background: #FFF7F9; box-shadow: 0 0 0 3px rgba(158,27,50,0.12); }
            .ds-num { position: absolute; top: 0.45rem; right: 0.55rem; font-size: 0.62rem; font-weight: 800; color: #94A3B8; letter-spacing: 0.08em; }
            .ds-card-body { display: flex; flex-direction: column; gap: 0.1rem; }
            .ds-name { font-size: 0.76rem; font-weight: 800; color: #111827; }
            .ds-desc { font-size: 0.64rem; color: #4B5563; line-height: 1.3; }
            .ds-check { align-self: flex-start; font-size: 0.6rem; font-weight: 800; color: #9E1B32; background: #FDE7ED; padding: 0.12rem 0.45rem; border-radius: 999px; }
            .ds-wire { display: flex; gap: 3px; align-items: flex-end; height: 28px; background: #F8FAFC; border: 1px solid #EEF2F7; border-radius: 6px; padding: 4px 5px; }
            .ds-wire i { display: block; background: #CBD5E1; border-radius: 2px; flex: 1; height: 45%; }
            .ds-wire--home { flex-direction: column; align-items: stretch; justify-content: flex-start; gap: 3px; }
            .ds-wire--home i { flex: none; height: 6px; background: #CBD5E1; }
            .ds-wire--home .w-hero { background: linear-gradient(90deg, #1D4ED8, #9E1B32); height: 12px !important; border-radius: 3px; }
            .ds-wire--hdr .w-logo { width: 26%; background: #111827; }
            .ds-wire--hdr .w-nav { flex: 2.4; }
            .ds-wire--hdr .w-btn { width: 22%; background: #9E1B32; border-radius: 999px; }
            .ds-wire--ftr { background: #111827; border-color: #111827; }
            .ds-wire--ftr i { background: #4B5563; }
            .ds-wire--ftr .w-brand { width: 30%; background: #9E1B32; }
            .ds-wire--ftr .w-cta { background: #FACC15; }
            .ds-foot { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: 0.65rem 1rem; border-top: 1px solid #E2E8F0; background: #F8FAFC; font-size: 0.68rem; color: #4B5563; flex-shrink: 0; }
            .ds-done { background: #1D4ED8; color: #fff; border: none; border-radius: 999px; padding: 0.45rem 1.2rem; font-weight: 700; font-size: 0.75rem; cursor: pointer; }
            .ds-done:hover { background: #1E40AF; }
            .ds-toast {
                position: fixed; left: 1.25rem; bottom: 4.8rem; background: #111827; color: #fff;
                padding: 0.6rem 1rem; border-radius: 10px; font-size: 0.75rem; font-weight: 600;
                box-shadow: 0 16px 40px -12px rgba(0,0,0,0.5); animation: dsToastIn .3s ease;
            }
            @keyframes dsToastIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
            @media (max-width: 640px) {
                .ds-fab span { display: none; }
                .ds-fab { padding: 0.7rem; border-radius: 50%; }
                .ds-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
                .ds-foot span { display: none; }
                .ds-modal { max-height: calc(100vh - 2rem); }
            }
            @media (prefers-reduced-motion: reduce) {
                .ds-fab, .ds-card, .ds-modal { transition: none; }
                .ds-toast { animation: none; }
            }
        </style>

        <script>
            (function () {
                var root = document.getElementById('dsRoot');
                if (!root) return;
                var fab = document.getElementById('dsFab');
                var overlay = document.getElementById('dsOverlay');
                var modal = document.getElementById('dsModal');
                var closeBtn = document.getElementById('dsClose');
                var doneBtn = document.getElementById('dsDone');
                var form = document.getElementById('dsForm');
                var typeInput = document.getElementById('dsType');
                var idInput = document.getElementById('dsId');

                function open() {
                    root.classList.add('ds-open');
                    overlay.hidden = false; modal.hidden = false;
                    document.documentElement.style.overflow = 'hidden';
                    closeBtn.focus();
                }
                function close() {
                    root.classList.remove('ds-open');
                    overlay.hidden = true; modal.hidden = true;
                    document.documentElement.style.overflow = '';
                    fab.focus();
                }

                fab.addEventListener('click', open);
                overlay.addEventListener('click', close);
                closeBtn.addEventListener('click', close);
                doneBtn.addEventListener('click', close);
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && !modal.hidden) close();
                });

                // Tabs
                var tabs = root.querySelectorAll('.ds-tab');
                var panels = root.querySelectorAll('.ds-panel');
                tabs.forEach(function (tab) {
                    tab.addEventListener('click', function () {
                        tabs.forEach(function (t) { t.classList.remove('active'); });
                        panels.forEach(function (p) { p.classList.remove('active'); });
                        tab.classList.add('active');
                        root.querySelector('.ds-panel[data-panel="' + tab.dataset.tab + '"]').classList.add('active');
                        typeInput.value = tab.dataset.tab;
                    });
                });

                // Card click -> apply design
                root.querySelectorAll('.ds-card').forEach(function (card) {
                    card.addEventListener('click', function () {
                        typeInput.value = card.dataset.type;
                        idInput.value = card.dataset.id;
                        form.submit();
                    });
                });

                // Toast auto-hide
                var toast = document.getElementById('dsToast');
                if (toast) { setTimeout(function () { toast.style.display = 'none'; }, 4000); }
            })();
        </script>
    @endif
@endauth
