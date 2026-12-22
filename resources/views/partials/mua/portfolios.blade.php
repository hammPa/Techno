{{--
    partials/mua/portfolios.blade.php
    Variabel: $portfolios (field: title, image_url).
--}}

<section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
    <div class="mb-6 flex items-baseline justify-between gap-4 border-b border-[#221a16]/15 pb-4">
        <div class="flex items-baseline gap-3">
            <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">02</span>
            <div>
                <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Foto portofolio</h2>
                <p class="mt-1 text-sm leading-relaxed text-[#221a16]/60">Unggah hasil rias terbaik untuk menarik calon klien.</p>
            </div>
        </div>
        <span class="shrink-0 text-xs uppercase tracking-[0.14em] text-[#221a16]/45">{{ $portfolios->count() }} foto</span>
    </div>

    <!-- Form upload -->
    <form action="{{ route('mua.portfolio.store') }}" method="POST" enctype="multipart/form-data"
        class="mb-7 grid grid-cols-1 gap-4 border border-[#221a16]/15 bg-[#f3ede2] p-4 sm:grid-cols-3 sm:p-5">
        @csrf
        <div>
            <label for="pf-title" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Judul riasan</label>
            <input id="pf-title" type="text" name="title" required placeholder="Contoh: Wisuda flawless glowing" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
        </div>
        <div>
            <label for="pf-image" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">File foto (maks. 3 MB)</label>
            <input id="pf-image" type="file" name="image" accept="image/*" required
                class="block w-full cursor-pointer text-sm text-[#221a16]/60 file:mr-3 file:rounded-none file:border-0 file:bg-[#221a16] file:px-3 file:py-2 file:text-sm file:font-medium file:text-[#f3ede2] hover:file:bg-[#8c3d26]">
        </div>
        <div class="sm:self-end">
            <button type="submit" class="inline-flex w-full items-center justify-center bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                Unggah foto
            </button>
        </div>
    </form>

    <!-- Galeri -->
    @if($portfolios->isNotEmpty())
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach($portfolios as $p)
                @php
                    $src = str_starts_with($p->image_url, 'http') ? $p->image_url : Storage::url($p->image_url);
                @endphp
                <figure class="relative">
                    <div class="aspect-[4/5] overflow-hidden bg-[#f2ddd1]">
                        <img src="{{ $src }}" alt="{{ $p->title }}" loading="lazy" class="h-full w-full object-cover"
                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                        <div class="hidden h-full w-full items-center justify-center bg-[#f2ddd1] font-display text-2xl text-[#8c3d26]/70" aria-hidden="true">
                            {{ strtoupper(substr($p->title, 0, 1)) }}
                        </div>
                    </div>

                    <form action="{{ route('mua.portfolio.destroy', $p->id) }}" method="POST"
                        class="absolute right-2 top-2" onsubmit="return confirm('Hapus foto ini dari portofolio?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Hapus foto {{ $p->title }}"
                            class="flex size-7 items-center justify-center border border-[#221a16]/10 bg-white/95 text-[#8c3d26] transition-colors hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/40">
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </form>

                    <figcaption class="mt-2 truncate text-xs text-[#221a16]/60">{{ $p->title }}</figcaption>
                </figure>
            @endforeach
        </div>
    @else
        <div class="border border-dashed border-[#221a16]/20 px-6 py-12 text-center">
            <p class="text-sm text-[#221a16]/60">Belum ada foto portofolio. Unggah foto pertama lewat form di atas.</p>
        </div>
    @endif
</section>
