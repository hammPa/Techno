<header class="sticky top-0 z-40 border-b border-ink/10 bg-paper/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-6 px-4 sm:px-6">
        <a href="{{ route('home') }}"
           class="rounded-sm font-display text-2xl font-medium tracking-tight text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
            TemuMUA
        </a>

        <nav class="hidden items-center gap-7 text-sm text-ink/65 md:flex" aria-label="Navigasi halaman">
            <a href="#katalog" class="rounded-sm transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">Katalog</a>
            <a href="#kenapa" class="rounded-sm transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">Kenapa TemuMUA</a>
            <a href="#pricing" class="rounded-sm transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">Harga</a>
            <a href="#cara-kerja" class="rounded-sm transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">Cara kerja</a>
        </nav>

        <nav class="flex items-center gap-2 sm:gap-3" aria-label="Akun">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="rounded-lg bg-ink px-4 py-2 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
                    Dashboard saya
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="rounded-md px-2.5 py-2 text-sm font-medium text-ink/70 transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-ink px-4 py-2 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
                    Daftar akun
                </a>
            @endauth
        </nav>
    </div>
</header>
