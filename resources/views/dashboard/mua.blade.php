<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MUA Dashboard - TemuMUA</title>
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
            <a href="{{ route('home') }}" class="self-start font-display text-2xl font-medium leading-none tracking-[-0.03em] text-[#f3ede2] transition-opacity hover:opacity-80 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50">TemuMUA</a>
            <span class="text-[9px] font-medium uppercase tracking-[0.22em] text-[#f3ede2]/35">Mitra</span>
        </div>
        <p class="mt-2 text-[11px] uppercase tracking-[0.16em] text-[#f3ede2]/40">Ruang kerja MUA</p>

        <div class="mt-8 border-y border-[#f3ede2]/10 py-6">
            <span class="block text-[10px] uppercase tracking-[0.14em] text-[#f3ede2]/40">Masuk sebagai mitra MUA</span>
            <span class="mt-1.5 block truncate text-sm font-medium">{{ $user->name }}</span>
        </div>

        <nav class="mt-6 flex-1 space-y-1" aria-label="Menu dashboard">
            <!-- Ringkasan -->
            <button type="button" data-tab="ringkasan" onclick="switchTab('ringkasan')" aria-current="page" class="flex w-full items-center gap-3 border-l-2 border-transparent px-4 py-3 text-left text-sm font-medium text-[#f3ede2]/60 transition-colors hover:border-[#f3ede2]/30 hover:bg-[#f3ede2]/5 hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50 aria-[current=page]:border-[#f3ede2] aria-[current=page]:bg-[#f3ede2] aria-[current=page]:text-[#221a16]">
                <span class="font-display text-[11px] opacity-50" aria-hidden="true">01</span>
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
                <span>Ringkasan</span>
            </button>

            <!-- Reservasi -->
            <button type="button" data-tab="reservasi" onclick="switchTab('reservasi')" class="flex w-full items-center gap-3 border-l-2 border-transparent px-4 py-3 text-left text-sm font-medium text-[#f3ede2]/60 transition-colors hover:border-[#f3ede2]/30 hover:bg-[#f3ede2]/5 hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50 aria-[current=page]:border-[#f3ede2] aria-[current=page]:bg-[#f3ede2] aria-[current=page]:text-[#221a16]">
                <span class="font-display text-[11px] opacity-50" aria-hidden="true">02</span>
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5M12 3.75v16.5M7.5 3.75V16.5M3.75 6h16.5a1.5 1.5 0 011.5 1.5v9a1.5 1.5 0 01-1.5 1.5H3.75A1.5 1.5 0 012.25 16.5v-9A1.5 1.5 0 013.75 6z" />
                </svg>
                <span>Reservasi</span>
            </button>

            <!-- Jadwal -->
            <button type="button" data-tab="jadwal" onclick="switchTab('jadwal')" class="flex w-full items-center gap-3 border-l-2 border-transparent px-4 py-3 text-left text-sm font-medium text-[#f3ede2]/60 transition-colors hover:border-[#f3ede2]/30 hover:bg-[#f3ede2]/5 hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50 aria-[current=page]:border-[#f3ede2] aria-[current=page]:bg-[#f3ede2] aria-[current=page]:text-[#221a16]">
                <span class="font-display text-[11px] opacity-50" aria-hidden="true">03</span>
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
                <span>Jadwal Kerja</span>
            </button>

            <!-- Saldo / Payout -->
            <button type="button" data-tab="saldo" onclick="switchTab('saldo')" class="flex w-full items-center gap-3 border-l-2 border-transparent px-4 py-3 text-left text-sm font-medium text-[#f3ede2]/60 transition-colors hover:border-[#f3ede2]/30 hover:bg-[#f3ede2]/5 hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50 aria-[current=page]:border-[#f3ede2] aria-[current=page]:bg-[#f3ede2] aria-[current=page]:text-[#221a16]">
                <span class="font-display text-[11px] opacity-50" aria-hidden="true">04</span>
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h16.5a1.5 1.5 0 011.5 1.5v9a1.5 1.5 0 01-1.5 1.5H3.75A1.5 1.5 0 012.25 15V6a1.5 1.5 0 011.5-1.5zm13.5 4.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                </svg>
                <span>Saldo &amp; Pencairan</span>
            </button>

            <!-- Layanan / Paket -->
            <button type="button" data-tab="paket" onclick="switchTab('paket')" class="flex w-full items-center gap-3 border-l-2 border-transparent px-4 py-3 text-left text-sm font-medium text-[#f3ede2]/60 transition-colors hover:border-[#f3ede2]/30 hover:bg-[#f3ede2]/5 hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50 aria-[current=page]:border-[#f3ede2] aria-[current=page]:bg-[#f3ede2] aria-[current=page]:text-[#221a16]">
                <span class="font-display text-[11px] opacity-50" aria-hidden="true">05</span>
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v1.287" />
                </svg>
                <span>Paket Layanan</span>
            </button>

            <!-- Profil MUA -->
            <button type="button" data-tab="profil" onclick="switchTab('profil')" class="flex w-full items-center gap-3 border-l-2 border-transparent px-4 py-3 text-left text-sm font-medium text-[#f3ede2]/60 transition-colors hover:border-[#f3ede2]/30 hover:bg-[#f3ede2]/5 hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50 aria-[current=page]:border-[#f3ede2] aria-[current=page]:bg-[#f3ede2] aria-[current=page]:text-[#221a16]">
                <span class="font-display text-[11px] opacity-50" aria-hidden="true">06</span>
                <svg class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                <span>Profil MUA</span>
            </button>
        </nav>

        <p class="mt-6 border-t border-[#f3ede2]/10 pt-5 text-[11px] leading-relaxed text-[#f3ede2]/40">
            TemuMUA &mdash; direktori makeup artist Indonesia.
        </p>
    </aside>

    <!-- Konten Utama -->
    <main class="mx-auto w-full min-w-0 max-w-6xl flex-1 px-5 py-8 sm:px-8 lg:px-12 lg:py-12">

        <!-- Header -->
        <header class="mb-10 flex flex-col justify-between gap-6 border-b border-[#221a16]/15 pb-8 sm:flex-row sm:items-end">
            <div class="min-w-0">
                <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Dashboard MUA</span>
                <h1 class="mt-2.5 font-display text-[2.4rem] font-normal leading-[1.02] tracking-[-0.025em] lg:text-[3rem]">
                    Halo, {{ $user->name }}
                </h1>
                <p class="mt-3 max-w-xl text-sm leading-6 text-[#221a16]/60">
                    Kelola reservasi, selesaikan job dan kelola portofolio.
                </p>
            </div>
            <a href="{{ route('profile.edit') }}" aria-label="Edit profil akun"
                class="flex size-12 shrink-0 items-center justify-center bg-[#221a16] text-sm font-medium uppercase text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                {{ substr($user->name, 0, 2) }}
            </a>
        </header>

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

        @include('partials.mua.verification-banner')

        <!-- Isi Tab -->
        <div id="content-ringkasan" class="tab-content">
            @include('partials.mua.overview')
        </div>

        <div id="content-reservasi" class="tab-content hidden">
            @include('partials.mua.reservations')
        </div>

        <div id="content-jadwal" class="tab-content hidden">
            @include('partials.mua.schedules')
        </div>

        <div id="content-saldo" class="tab-content hidden">
            @include('partials.mua.payout')
        </div>

        <div id="content-paket" class="tab-content hidden">
            @include('partials.mua.services')
        </div>

        <div id="content-profil" class="tab-content hidden">
            @include('partials.mua.profile')
        </div>
    </main>

    <!-- Navigasi Bawah (Mobile) -->
    <nav class="fixed inset-x-0 bottom-0 z-50 flex items-center border-t border-[#221a16]/15 bg-[#f3ede2]/95 px-1 py-1 backdrop-blur md:hidden" aria-label="Menu dashboard">
        <button type="button" data-tab="ringkasan" onclick="switchTab('ringkasan')" aria-current="page" class="flex min-h-12 min-w-0 flex-1 flex-col items-center justify-center gap-1 border-t-2 border-transparent px-0.5 py-2 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 aria-[current=page]:border-[#221a16] aria-[current=page]:text-[#221a16]">
            <svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            <span class="text-[10px] leading-tight sm:text-[11px]">Ringkasan</span>
        </button>

        <button type="button" data-tab="reservasi" onclick="switchTab('reservasi')" class="flex min-h-12 min-w-0 flex-1 flex-col items-center justify-center gap-1 border-t-2 border-transparent px-0.5 py-2 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 aria-[current=page]:border-[#221a16] aria-[current=page]:text-[#221a16]">
            <svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5M12 3.75v16.5M7.5 3.75V16.5M3.75 6h16.5a1.5 1.5 0 011.5 1.5v9a1.5 1.5 0 01-1.5 1.5H3.75A1.5 1.5 0 012.25 16.5v-9A1.5 1.5 0 013.75 6z" />
            </svg>
            <span class="text-[10px] leading-tight sm:text-[11px]">Reservasi</span>
        </button>

        <button type="button" data-tab="jadwal" onclick="switchTab('jadwal')" class="flex min-h-12 min-w-0 flex-1 flex-col items-center justify-center gap-1 border-t-2 border-transparent px-0.5 py-2 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 aria-[current=page]:border-[#221a16] aria-[current=page]:text-[#221a16]">
            <svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
            </svg>
            <span class="text-[10px] leading-tight sm:text-[11px]">Jadwal</span>
        </button>

        <button type="button" data-tab="saldo" onclick="switchTab('saldo')" class="flex min-h-12 min-w-0 flex-1 flex-col items-center justify-center gap-1 border-t-2 border-transparent px-0.5 py-2 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 aria-[current=page]:border-[#221a16] aria-[current=page]:text-[#221a16]">
            <svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h16.5a1.5 1.5 0 011.5 1.5v9a1.5 1.5 0 01-1.5 1.5H3.75A1.5 1.5 0 012.25 15V6a1.5 1.5 0 011.5-1.5zm13.5 4.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
            </svg>
            <span class="text-[10px] leading-tight sm:text-[11px]">Saldo</span>
        </button>

        <button type="button" data-tab="paket" onclick="switchTab('paket')" class="flex min-h-12 min-w-0 flex-1 flex-col items-center justify-center gap-1 border-t-2 border-transparent px-0.5 py-2 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 aria-[current=page]:border-[#221a16] aria-[current=page]:text-[#221a16]">
            <svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v1.287" />
            </svg>
            <span class="text-[10px] leading-tight sm:text-[11px]">Paket</span>
        </button>

        <button type="button" data-tab="profil" onclick="switchTab('profil')" class="flex min-h-12 min-w-0 flex-1 flex-col items-center justify-center gap-1 border-t-2 border-transparent px-0.5 py-2 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 aria-[current=page]:border-[#221a16] aria-[current=page]:text-[#221a16]">
            <svg class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span class="text-[10px] leading-tight sm:text-[11px]">Profil</span>
        </button>
    </nav>

    <!-- Kontrol Tab -->
    <script>
        const validTabs = ['ringkasan', 'reservasi', 'jadwal', 'saldo', 'paket', 'profil'];

        function switchTab(tab, trackPageView = true) {
            if (!validTabs.includes(tab)) tab = 'ringkasan';

            // Tampilkan konten tab yang dipilih saja
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            const activeContent = document.getElementById(`content-${tab}`);
            if (activeContent) activeContent.classList.remove('hidden');

            // Tandai tombol aktif (sidebar dan navigasi mobile) lewat aria-current
            document.querySelectorAll('[data-tab]').forEach(btn => {
                if (btn.dataset.tab === tab) {
                    btn.setAttribute('aria-current', 'page');
                } else {
                    btn.removeAttribute('aria-current');
                }
            });

            // Sinkronisasi hash URL
            history.replaceState(null, null, `#${tab}`);

            if (trackPageView && typeof window.temuPageView === 'function') {
                const tabTitles = {
                    ringkasan: 'Ringkasan',
                    reservasi: 'Reservasi Masuk',
                    jadwal: 'Jadwal Kerja',
                    saldo: 'Saldo & Pencairan',
                    paket: 'Paket Layanan',
                    profil: 'Profil Studio'
                };
                window.temuPageView(`Dashboard MUA: ${tabTitles[tab] || tab}`, tab);
            }
        }

        window.addEventListener('hashchange', () => {
            const hash = window.location.hash.replace('#', '');
            if (hash) switchTab(hash);
        });

        document.addEventListener('DOMContentLoaded', () => {
            const initialHash = window.location.hash.replace('#', '');
            if (validTabs.includes(initialHash)) {
                switchTab(initialHash, false);
            }
        });
    </script>

    @include('partials.modal-cancel-booking')
    @include('partials.cookie-consent')
</body>
</html>
