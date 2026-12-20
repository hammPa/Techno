<section id="katalog" class="mx-auto max-w-6xl scroll-mt-24 px-4 pb-20 sm:px-6">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-balance font-display text-3xl font-normal leading-tight tracking-tight sm:text-4xl">
                @if(request('q') || request('category'))
                    Hasil pencarian
                @else
                    Daftar MUA teratas
                @endif
            </h2>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink/70">
                @if(request('q') || request('category'))
                    {{ $muaList->total() }} MUA ditemukan. @endif
                Lihat portofolio rias, ulasan klien, dan estimasi harga paket.
            </p>
        </div>

        @if(request('q') || request('category'))
            <a href="{{ route('home') }}#katalog"
               class="shrink-0 rounded-md text-sm font-medium text-ink/70 underline decoration-ink/30 underline-offset-4 transition-colors hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">
                Reset filter
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($muaList as $mua)
            @include('welcome.mua-card', ['mua' => $mua])
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-ink/20 bg-white px-6 py-16 text-center">
                <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-blush text-berry" aria-hidden="true">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" /></svg>
                </span>
                <h3 class="mt-4 font-display text-xl font-normal text-ink">Tidak ada MUA yang sesuai</h3>
                <p class="mx-auto mt-1.5 max-w-sm text-sm leading-relaxed text-ink/70">Coba kata kunci atau kategori lain, atau tampilkan semua MUA yang tersedia.</p>
                @if(request('q') || request('category'))
                    <a href="{{ route('home') }}#katalog"
                       class="mt-5 inline-block rounded-lg border border-ink/20 px-4 py-2 text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">
                        Tampilkan semua MUA
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $muaList->fragment('katalog')->links() }}
    </div>
</section>
