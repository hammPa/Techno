@php
    $ga4Id = trim((string) config('analytics.ga4_id', ''));
    $ga4Enabled = $ga4Id !== '' && (bool) config('analytics.enabled', true);
@endphp
@if ($ga4Enabled)
    {{-- Google tag (gtag.js) dengan Consent Mode v2. Cookie analitik baru aktif setelah pengguna menekan "Terima analitik". --}}
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4Id }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { window.dataLayer.push(arguments); }

        gtag('consent', 'default', {
            ad_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied',
            analytics_storage: 'denied',
            wait_for_update: 500
        });

        try {
            if (localStorage.getItem('temumua_cookie_consent') === 'granted') {
                gtag('consent', 'update', {
                    ad_storage: 'denied',
                    ad_user_data: 'denied',
                    ad_personalization: 'denied',
                    analytics_storage: 'granted'
                });
            }
        } catch (e) {}

        gtag('js', new Date());
        gtag('config', @json($ga4Id), {
            debug_mode: @json((bool) config('analytics.debug', false)),
            send_page_view: true
        });

        window.temuTrack = function (name, params) {
            if (typeof window.gtag === 'function') {
                window.gtag('event', name, params || {});
            }
        };

        window.temuPageView = function (title, slug) {
            if (typeof window.gtag !== 'function') return;

            const url = new URL(window.location.href);
            if (slug) url.searchParams.set('tab', slug);

            window.gtag('event', 'page_view', {
                page_title: title,
                page_location: url.toString(),
                page_referrer: document.referrer || undefined
            });
        };
    </script>
    @if (session('ga_event'))
        <script>
            window.temuTrack(@json(session('ga_event.name')), @json(session('ga_event.params', [])));
        </script>
    @endif
    @if (request()->routeIs('home') && filled(request('q')))
        <script>
            window.temuTrack('search', { search_term: @json((string) request('q')) });
        </script>
    @endif
@endif
