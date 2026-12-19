<section id="katalog" class="mx-auto max-w-6xl scroll-mt-20 px-4 pb-20 sm:px-6">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="font-display text-2xl font-normal tracking-tight sm:text-[1.75rem]">
                @if(request('q') || request('category'))
                    Hasil pencarian
                @else
                    Daftar MUA teratas
                @endif
            </h2>
            <p class="mt-1.5 text-sm text-ink/60">
                @if(request('q') || request('category'))
                    {{ $muaList->total() }} MUA ditemukan.
                @endif
                Lihat portofolio rias, ulasan klien, dan estimasi harga paket.
            </p>
        </div>

        @if(request('q') || request('category'))
            <a href="{{ route('home') }}#katalog"
               class="shrink-0 rounded-md text-sm font-medium text-ink/60 underline decoration-ink/25 underline-offset-4 transition-colors hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">
                Reset filter
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($muaList as $mua)
            @include('welcome.mua-card', ['mua' => $mua])
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-ink/20 bg-white px-6 py-16 text-center">
                <h3 class="font-display text-xl font-normal text-ink">Tidak ada MUA yang sesuai</h3>
                <p class="mt-1.5 text-sm text-ink/60">Coba kata kunci atau kategori lain, atau reset filter pencarian.</p>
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
    <div class="mt-8">
        {{ $muaList->fragment('katalog')->links() }}
    </div>
</section>
