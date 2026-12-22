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
    @include('partials.analytics')
</head>
<body class="min-h-screen bg-[#f3ede2] pb-24 font-sans text-[#221a16] antialiased md:flex md:pb-0">

    <!-- Sidebar Desktop -->
    <aside class="hidden w-64 shrink-0 flex-col overflow-y-auto bg-[#221a16] px-6 py-8 text-[#f3ede2] md:sticky md:top-0 md:flex md:h-screen">
        <div class="flex items-baseline justify-between gap-3">
            <a href="{{ route('home') }}" class="self-start font-display text-2xl font-medium leading-none tracking-[-0.03em] text-[#f3ede2] transition-opacity hover:opacity-80 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50">
                TemuMUA
            </a>
            <span class="text-[9px] font-medium uppercase tracking-[0.22em] text-[#f3ede2]/35">Klien</span>
        </div>
        <p class="mt-2 text-[11px] uppercase tracking-[0.16em] text-[#f3ede2]/40">Ruang kerja klien</p>

        <div class="mt-9 flex items-center gap-3 border-y border-[#f3ede2]/10 py-6">
            <div class="flex size-10 shrink-0 items-center justify-center border border-[#f3ede2]/20 bg-[#f3ede2]/5 text-xs font-medium uppercase">
                {{ substr($user->name, 0, 2) }}
            </div>
            <div class="min-w-0 flex-1">
                <span class="block text-[10px] uppercase tracking-[0.14em] text-[#f3ede2]/40">Masuk sebagai klien</span>
                <span class="mt-1 block truncate text-sm font-medium">{{ $user->name }}</span>
            </div>
        </div>

        <nav class="mt-6 flex-1 space-y-1" aria-label="Navigasi utama">
            <button type="button" onclick="switchTab('marketplace')" id="btn-tab-marketplace" @if($initialTab === 'marketplace') aria-current="page" @endif
                class="tab-btn flex w-full items-center gap-3 border-l-2 border-transparent px-4 py-3 text-left text-sm font-medium text-[#f3ede2]/60 transition-colors hover:border-[#f3ede2]/30 hover:bg-[#f3ede2]/5 hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50 aria-[current=page]:border-[#f3ede2] aria-[current=page]:bg-[#f3ede2] aria-[current=page]:text-[#221a16]">
                <span class="font-display text-[11px] text-current opacity-50" aria-hidden="true">01</span>
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span>Katalog MUA</span>
            </button>

            <button type="button" onclick="switchTab('bookings')" id="btn-tab-bookings"
                class="tab-btn group flex w-full items-center gap-3 border-l-2 border-transparent px-4 py-3 text-left text-sm font-medium text-[#f3ede2]/60 transition-colors hover:border-[#f3ede2]/30 hover:bg-[#f3ede2]/5 hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50 aria-[current=page]:border-[#f3ede2] aria-[current=page]:bg-[#f3ede2] aria-[current=page]:text-[#221a16]" @if($initialTab === 'bookings') aria-current="page" @endif>
                <span class="font-display text-[11px] text-current opacity-50" aria-hidden="true">02</span>
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="flex-1 text-left">Reservasi saya</span>
                @if($myBookings->count() > 0)
                    <span class="bg-[#f3ede2]/10 px-2 py-0.5 text-[11px] font-medium group-aria-[current=page]:bg-[#221a16]/10 group-aria-[current=page]:text-[#221a16]">
                        {{ $myBookings->count() }}
                    </span>
                @endif
            </button>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="border-t border-[#f3ede2]/10 pt-4">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 border-l-2 border-transparent px-4 py-3 text-left text-sm font-medium text-[#f3ede2]/60 transition-colors hover:border-[#f3ede2]/30 hover:bg-[#f3ede2]/5 hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50">
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Keluar
            </button>
        </form>
    </aside>

    <!-- Konten Utama -->
    <main class="mx-auto w-full min-w-0 max-w-6xl flex-1 px-5 py-8 sm:px-8 lg:px-12 lg:py-12">

        <header class="mb-10 flex flex-col justify-between gap-6 border-b border-[#221a16]/15 pb-8 sm:flex-row sm:items-end">
            <div class="min-w-0">
                <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Dashboard Klien</span>
                <h1 class="mt-2.5 font-display text-[2.4rem] font-normal leading-[1.02] tracking-[-0.025em] lg:text-[3rem]">
                    Halo, {{ $user->name }}
                </h1>
                <p class="mt-3 max-w-xl text-sm leading-6 text-[#221a16]/60">
                    Pantau status reservasi, pembayaran, dan temukan makeup artist impianmu.
                </p>
            </div>
            <a href="{{ route('profile.edit') }}"
                class="inline-flex shrink-0 items-center justify-center gap-2 bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2] disabled:cursor-not-allowed disabled:opacity-40">
                Edit profil
            </a>
        </header>

        <!-- Pesan -->
        @if(session('success'))
            <div role="status" class="mb-6 border-l-2 border-[#3f5f44] bg-[#e3e9df] px-4 py-3 text-sm text-[#3f5f44]">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mb-6 border-l-2 border-[#8c3d26] bg-[#f2ddd1] px-4 py-3 text-sm text-[#8c3d26]">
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
    <nav aria-label="Navigasi utama" class="fixed inset-x-0 bottom-0 z-50 flex items-stretch border-t border-[#221a16]/15 bg-[#f3ede2]/95 px-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] pt-2 backdrop-blur md:hidden">
        <button type="button" onclick="switchTab('marketplace')" id="btn-mobile-marketplace" @if($initialTab === 'marketplace') aria-current="page" @endif
            class="mobile-tab-btn flex min-h-12 min-w-0 flex-1 flex-col items-center justify-center gap-1 border-t-2 border-transparent px-0.5 py-2 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 aria-[current=page]:border-[#221a16] aria-[current=page]:text-[#221a16]">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <span class="text-[11px]">Katalog</span>
        </button>

        <button type="button" onclick="switchTab('bookings')" id="btn-mobile-bookings"
            class="mobile-tab-btn flex min-h-12 min-w-0 flex-1 flex-col items-center justify-center gap-1 border-t-2 border-transparent px-0.5 py-2 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 aria-[current=page]:border-[#221a16] aria-[current=page]:text-[#221a16]" @if($initialTab === 'bookings') aria-current="page" @endif>
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="text-[11px]">Reservasi</span>
        </button>

        <a href="{{ route('profile.edit') }}" class="flex min-h-12 min-w-0 flex-1 flex-col items-center justify-center gap-1 border-t-2 border-transparent px-0.5 py-2 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 aria-[current=page]:border-[#221a16] aria-[current=page]:text-[#221a16]">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
            </svg>
            <span class="text-[11px]">Akun</span>
        </a>
    </nav>

    <script>
        const validTabs = ['marketplace', 'bookings'];

        function switchTab(tab, trackPageView = true) {
            if (!validTabs.includes(tab)) tab = 'marketplace';

            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            const activeContent = document.getElementById(`content-${tab}`);
            if (activeContent) activeContent.classList.remove('hidden');

            document.querySelectorAll('.tab-btn, .mobile-tab-btn').forEach(btn => {
                const on = btn.id === `btn-tab-${tab}` || btn.id === `btn-mobile-${tab}`;
                if (on) btn.setAttribute('aria-current', 'page'); else btn.removeAttribute('aria-current');
            });

            history.replaceState(null, null, `#${tab}`);

            if (trackPageView && typeof window.temuPageView === 'function') {
                const tabTitles = { marketplace: 'Katalog MUA', bookings: 'Reservasi Saya' };
                window.temuPageView(`Dashboard Klien: ${tabTitles[tab] || tab}`, tab);
            }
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

            switchTab(tab, false);
        });
    </script>

    @include('partials.modal-cancel-booking')
    @include('partials.modal-review')
    @include('partials.cookie-consent')
</body>
</html>
