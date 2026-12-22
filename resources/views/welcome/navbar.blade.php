<header class="sticky top-0 z-40 border-b border-[#221a16]/15 bg-[#f3ede2]/90 backdrop-blur">
    <div class="mx-auto flex h-20 max-w-6xl items-center justify-between gap-6 px-5 sm:px-8">
        <a href="{{ route('home') }}"
           class="font-display text-[1.7rem] font-medium leading-none tracking-[-0.03em] text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-4 focus-visible:ring-offset-[#f3ede2]">
            TemuMUA
        </a>

        <nav class="hidden items-center gap-8 text-[13px] font-medium text-[#221a16]/60 md:flex" aria-label="Navigasi halaman">
            <a href="#katalog" class="underline decoration-transparent underline-offset-[6px] transition-colors hover:text-[#221a16] hover:decoration-[#221a16]/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">Katalog</a>
            <a href="#cara-kerja" class="underline decoration-transparent underline-offset-[6px] transition-colors hover:text-[#221a16] hover:decoration-[#221a16]/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">Cara kerja</a>
            <a href="#kenapa" class="underline decoration-transparent underline-offset-[6px] transition-colors hover:text-[#221a16] hover:decoration-[#221a16]/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">Kenapa TemuMUA</a>
            <a href="#pricing" class="underline decoration-transparent underline-offset-[6px] transition-colors hover:text-[#221a16] hover:decoration-[#221a16]/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">Harga</a>
        </nav>

        <nav class="flex items-center gap-3 sm:gap-5" aria-label="Akun">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="bg-[#221a16] px-5 py-2.5 text-[13px] font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                    Dashboard saya
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="text-[13px] font-medium text-[#221a16]/70 underline decoration-transparent underline-offset-[6px] transition-colors hover:text-[#221a16] hover:decoration-[#221a16]/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="bg-[#221a16] px-5 py-2.5 text-[13px] font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                    Daftar akun
                </a>
            @endauth
        </nav>
    </div>

    <!-- Navigasi anchor untuk layar kecil -->
    <nav class="border-t border-[#221a16]/10 md:hidden" aria-label="Navigasi halaman">
        <div class="mx-auto flex max-w-6xl items-center gap-6 overflow-x-auto px-5 py-3 text-xs font-medium text-[#221a16]/60 sm:px-8">
            <a href="#katalog" class="shrink-0 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">Katalog</a>
            <a href="#cara-kerja" class="shrink-0 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">Cara kerja</a>
            <a href="#kenapa" class="shrink-0 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">Kenapa TemuMUA</a>
            <a href="#pricing" class="shrink-0 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">Harga</a>
        </div>
    </nav>
</header>
