<section id="katalog" class="mx-auto max-w-6xl scroll-mt-28 px-5 pb-24 sm:px-8">
    <div class="mb-12 grid gap-5 border-t border-[#221a16]/20 pt-6 lg:grid-cols-[1fr_auto] lg:items-end">
        <div>
            <h2 class="text-balance font-display text-3xl font-normal leading-[1.05] tracking-[-0.025em] sm:text-5xl">
                @if(request('q') || request('category'))
                    Hasil pencarian
                @else
                    Daftar MUA teratas
                @endif
            </h2>
            <p class="mt-3 max-w-xl text-[15px] leading-7 text-[#221a16]/65">
                @if(request('q') || request('category'))
                    {{ $muaList->total() }} MUA ditemukan. @endif
                Lihat portofolio rias, ulasan klien, dan estimasi harga paket.
            </p>
        </div>

        @if(request('q') || request('category'))
            <a href="{{ route('home') }}#katalog"
               class="shrink-0 text-[13px] font-medium text-[#221a16]/65 underline decoration-[#221a16]/30 underline-offset-4 transition-colors hover:text-[#221a16] hover:decoration-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">
                Reset filter
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($muaList as $mua)
            @include('welcome.mua-card', ['mua' => $mua])
        @empty
            <div class="col-span-full border border-dashed border-[#221a16]/25 bg-white px-6 py-20 text-center">
                <span class="mx-auto flex size-12 items-center justify-center border border-[#221a16]/15 text-[#8c3d26]" aria-hidden="true">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" /></svg>
                </span>
                <h3 class="mt-5 font-display text-2xl font-normal text-[#221a16]">Tidak ada MUA yang sesuai</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#221a16]/65">Coba kata kunci atau kategori lain, atau tampilkan semua MUA yang tersedia.</p>
                @if(request('q') || request('category'))
                    <a href="{{ route('home') }}#katalog"
                       class="mt-6 inline-block border border-[#221a16]/25 px-5 py-2.5 text-sm font-medium text-[#221a16] transition-colors hover:border-[#221a16] hover:bg-[#221a16] hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">
                        Tampilkan semua MUA
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-14">
        {{ $muaList->fragment('katalog')->links() }}
    </div>
</section>
