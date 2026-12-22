@php
    $ga4Id = trim((string) config('analytics.ga4_id', ''));
    $ga4Enabled = $ga4Id !== '' && (bool) config('analytics.enabled', true);
@endphp
@if ($ga4Enabled)
    <div id="cookie-consent-banner" class="fixed inset-x-0 bottom-0 z-[70] hidden px-4 pb-4 sm:px-6 sm:pb-6" role="region" aria-labelledby="cookie-consent-title">
        <div class="mx-auto flex max-w-3xl flex-col gap-4 border border-[#221a16] bg-white p-5 shadow-[4px_4px_0_0_#221a16] sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="text-sm leading-6 text-[#221a16]/70">
                <p id="cookie-consent-title" class="font-display text-base tracking-[-0.01em] text-[#221a16]">Izinkan cookie analitik?</p>
                <p class="mt-1">
                    Kami memakai Google Analytics untuk melihat jumlah pengunjung, halaman yang paling sering dibuka,
                    dan durasi kunjungan. Cookie ini hanya aktif jika Anda mengizinkan.
                    <a href="{{ route('legal.privacy') }}#bagian-9" class="font-medium underline underline-offset-2 hover:text-[#221a16]">Pelajari di Kebijakan Privasi</a>.
                </p>
            </div>
            <div class="flex shrink-0 gap-2">
                <button type="button" id="cookie-consent-reject"
                    class="inline-flex flex-1 items-center justify-center border border-[#221a16]/20 px-4 py-2.5 text-sm font-medium text-[#221a16]/70 transition-colors hover:border-[#221a16] hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 sm:flex-none">
                    Tolak
                </button>
                <button type="button" id="cookie-consent-accept"
                    class="inline-flex flex-1 items-center justify-center bg-[#221a16] px-4 py-2.5 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 sm:flex-none">
                    Terima analitik
                </button>
            </div>
        </div>
    </div>
    <script>
        (function () {
            const KEY = 'temumua_cookie_consent';
            const banner = document.getElementById('cookie-consent-banner');
            if (!banner) return;

            let saved = null;
            try { saved = localStorage.getItem(KEY); } catch (e) {}
            if (!saved) banner.classList.remove('hidden');

            const apply = function (choice) {
                try { localStorage.setItem(KEY, choice); } catch (e) {}
                if (typeof window.gtag === 'function') {
                    window.gtag('consent', 'update', {
                        ad_storage: 'denied',
                        ad_user_data: 'denied',
                        ad_personalization: 'denied',
                        analytics_storage: choice === 'granted' ? 'granted' : 'denied'
                    });
                }
                banner.classList.add('hidden');
            };

            const accept = document.getElementById('cookie-consent-accept');
            const reject = document.getElementById('cookie-consent-reject');
            if (accept) accept.addEventListener('click', function () { apply('granted'); });
            if (reject) reject.addEventListener('click', function () { apply('denied'); });

            window.temuOpenConsent = function () {
                banner.classList.remove('hidden');
                if (accept) accept.focus();
            };
        })();
    </script>
@endif
