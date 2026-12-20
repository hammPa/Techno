@php
    $initialTab = in_array(request('tab'), ['marketplace', 'bookings'], true) ? request('tab') : 'marketplace';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Dashboard Klien - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper pb-24 font-sans text-ink antialiased md:flex md:pb-0">

    <!-- Sidebar Desktop -->
    <aside class="hidden w-64 shrink-0 flex-col bg-ink px-6 py-8 text-paper md:sticky md:top-0 md:flex md:h-screen">
        <a href="{{ route('home') }}" class="self-start rounded-sm font-display text-2xl font-medium tracking-tight text-paper transition-opacity hover:opacity-80 focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/50">
            TemuMUA
        </a>
        <p class="mt-1 text-xs text-paper/45">Ruang kerja klien</p>

        <div class="mt-9 flex items-center gap-3 border-b border-paper/10 pb-6">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-full border border-paper/15 bg-paper/10 text-sm font-medium uppercase">
                {{ substr($user->name, 0, 2) }}
            </div>
            <div class="min-w-0 flex-1">
                <span class="block text-xs text-paper/45">Masuk sebagai klien</span>
                <span class="block truncate text-sm font-medium">{{ $user->name }}</span>
            </div>
        </div>

        <nav class="mt-6 flex-1 space-y-1" aria-label="Navigasi utama">
            <button type="button" onclick="switchTab('marketplace')" id="btn-tab-marketplace" @if($initialTab === 'marketplace') aria-current="page" @endif
                class="tab-btn side-link">
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span>Katalog MUA</span>
            </button>

            <button type="button" onclick="switchTab('bookings')" id="btn-tab-bookings"
                class="tab-btn side-link group" @if($initialTab === 'bookings') aria-current="page" @endif>
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="flex-1 text-left">Reservasi saya</span>
                @if($myBookings->count() > 0)
                    <span class="rounded-full bg-paper/10 px-2 py-0.5 text-xs font-medium group-aria-[current=page]:bg-ink/10 group-aria-[current=page]:text-ink">
                        {{ $myBookings->count() }}
                    </span>
                @endif
            </button>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="border-t border-paper/10 pt-4">
            @csrf
            <button type="submit" class="side-link">
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Keluar
            </button>
        </form>
    </aside>

    <!-- Konten Utama -->
    <main class="mx-auto w-full min-w-0 max-w-6xl flex-1 px-5 py-8 sm:px-8 lg:px-12 lg:py-12">

        <header class="mb-10 flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h1 class="font-display text-3xl font-normal leading-tight tracking-tight lg:text-[2.5rem]">
                    Halo, {{ $user->name }}
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink/60">
                    Pantau status reservasi, pembayaran, dan temukan makeup artist impianmu.
                </p>
            </div>
            <a href="{{ route('profile.edit') }}"
                class="btn-ink shrink-0 px-4 py-2.5">
                Edit profil
            </a>
        </header>

        <!-- Pesan -->
        @if(session('success'))
            <div role="status" class="mb-6 rounded-r-lg border-l-2 border-leaf bg-sage px-4 py-3 text-sm text-leaf">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mb-6 rounded-r-lg border-l-2 border-berry bg-blush px-4 py-3 text-sm text-berry">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Isi Tab -->
        <div id="content-marketplace" class="tab-content {{ $initialTab === 'bookings' ? 'hidden' : '' }}">
            @include('partials.client.marketplace')
        </div>

        <div id="content-bookings" class="tab-content {{ $initialTab === 'bookings' ? '' : 'hidden' }}">
            @include('partials.client.bookings')
        </div>
    </main>

    <!-- Navigasi Bawah (Mobile) -->
    <nav aria-label="Navigasi utama" class="fixed inset-x-0 bottom-0 z-50 flex items-stretch border-t border-ink/10 bg-paper/95 px-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] pt-2 backdrop-blur md:hidden">
        <button type="button" onclick="switchTab('marketplace')" id="btn-mobile-marketplace" @if($initialTab === 'marketplace') aria-current="page" @endif
            class="mobile-tab-btn mobile-tab">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <span class="text-[11px]">Katalog</span>
        </button>

        <button type="button" onclick="switchTab('bookings')" id="btn-mobile-bookings"
            class="mobile-tab-btn mobile-tab" @if($initialTab === 'bookings') aria-current="page" @endif>
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="text-[11px]">Reservasi</span>
        </button>

        <form action="{{ route('logout') }}" method="POST" class="flex flex-1">
            @csrf
            <button type="submit" class="mobile-tab">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="text-[11px]">Keluar</span>
            </button>
        </form>
    </nav>

    <script>
        const validTabs = ['marketplace', 'bookings'];

        function switchTab(tab) {
            if (!validTabs.includes(tab)) tab = 'marketplace';

            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            const activeContent = document.getElementById(`content-${tab}`);
            if (activeContent) activeContent.classList.remove('hidden');

            document.querySelectorAll('.tab-btn, .mobile-tab-btn').forEach(btn => {
                const on = btn.id === `btn-tab-${tab}` || btn.id === `btn-mobile-${tab}`;
                if (on) btn.setAttribute('aria-current', 'page'); else btn.removeAttribute('aria-current');
            });

            history.replaceState(null, null, `#${tab}`);
        }

        window.addEventListener('hashchange', () => {
            const hash = window.location.hash.replace('#', '');
            if (validTabs.includes(hash)) switchTab(hash);
        });

        document.addEventListener('DOMContentLoaded', () => {
            const hash = window.location.hash.replace('#', '');
            const requested = new URLSearchParams(window.location.search).get('tab');
            const tab = validTabs.includes(hash)
                ? hash
                : (validTabs.includes(requested) ? requested : @js($initialTab));

            switchTab(tab);
        });
    </script>

    @include('partials.modal-cancel-booking')
    @include('partials.modal-review')
</body>
</html>
