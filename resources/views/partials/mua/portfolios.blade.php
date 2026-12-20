{{--
    partials/mua/portfolios.blade.php
    Variabel: $portfolios (field: title, image_url).
--}}

<section class="panel p-6 sm:p-7">
    <div class="mb-5 flex items-baseline justify-between gap-4">
        <div>
            <h2 class="font-display text-2xl font-normal tracking-tight">Foto portofolio</h2>
            <p class="mt-1 text-sm leading-relaxed text-ink/70">Unggah hasil rias terbaik untuk menarik calon klien.</p>
        </div>
        <span class="shrink-0 text-sm text-ink/65">{{ $portfolios->count() }} foto</span>
    </div>

    <!-- Form upload -->
    <form action="{{ route('mua.portfolio.store') }}" method="POST" enctype="multipart/form-data"
        class="panel-soft mb-6 grid grid-cols-1 gap-4 p-4 sm:grid-cols-3 sm:p-5">
        @csrf
        <div>
            <label for="pf-title" class="field-label">Judul riasan</label>
            <input id="pf-title" type="text" name="title" required placeholder="Contoh: Wisuda flawless glowing" class="field">
        </div>
        <div>
            <label for="pf-image" class="field-label">File foto (maks. 3 MB)</label>
            <input id="pf-image" type="file" name="image" accept="image/*" required
                class="block w-full cursor-pointer text-sm text-ink/70 file:mr-3 file:rounded-lg file:border-0 file:bg-ink file:px-3 file:py-2 file:text-sm file:font-medium file:text-paper hover:file:bg-berry">
        </div>
        <div class="sm:self-end">
            <button type="submit" class="btn-ink w-full">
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
                    <div class="aspect-[4/5] overflow-hidden rounded-xl bg-blush">
                        <img src="{{ $src }}" alt="{{ $p->title }}" loading="lazy" class="h-full w-full object-cover"
                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                        <div class="hidden h-full w-full items-center justify-center bg-gradient-to-br from-blush via-paper to-wheat/70 font-display text-2xl text-berry/70" aria-hidden="true">
                            {{ strtoupper(substr($p->title, 0, 1)) }}
                        </div>
                    </div>

                    <form action="{{ route('mua.portfolio.destroy', $p->id) }}" method="POST"
                        class="absolute right-2 top-2" onsubmit="return confirm('Hapus foto ini dari portofolio?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Hapus foto {{ $p->title }}"
                            class="flex size-7 items-center justify-center rounded-lg border border-ink/10 bg-white/95 text-berry transition-colors hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/40">
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </form>

                    <figcaption class="mt-2 truncate text-sm">{{ $p->title }}</figcaption>
                </figure>
            @endforeach
        </div>
    @else
        <div class="rounded-xl border border-dashed border-ink/20 px-6 py-12 text-center">
            <p class="text-sm text-ink/70">Belum ada foto portofolio. Unggah foto pertama lewat form di atas.</p>
        </div>
    @endif
</section>
