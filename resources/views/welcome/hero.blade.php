@php
    $categoryLabels = config('categories');
    $categories = ['' => 'Semua'] + collect($categoryLabels)
        ->except(['other'])
        ->all();

    // Warna swatch untuk tiap kategori rias
    $swatchColors = [
        ''           => '#c9a0ae',
        'wedding'    => '#c77f9b',
        'graduation' => '#e0b45f',
        'engagement' => '#e59a83',
        'photoshoot' => '#87b79d',
        'other'      => '#b9a5b0',
    ];

    // Ambil cuplikan portofolio MUA untuk kolase hero
    $muaItems = collect(method_exists($muaList, 'items') ? $muaList->items() : $muaList);

    $looks = $muaItems->flatMap(function ($mua) {
        return $mua->portfolios->map(function ($porto) use ($mua) {
            $raw = $porto->image_url;
            $src = $raw ? (str_starts_with($raw, 'http') ? $raw : Storage::url($raw)) : null;

            return [
                'src'     => $src,
                'initial' => strtoupper(substr($mua->muaProfile->studio_name ?? $mua->name, 0, 2)),
                'studio'  => $mua->muaProfile->studio_name ?? $mua->name,
            ];
        });
    })->filter(fn ($look) => ! empty($look['src']))->take(3)->values();

    // Lengkapi kolase dengan inisial studio jika foto belum tersedia
    foreach ($muaItems as $mua) {
        if ($looks->count() >= 3) {
            break;
        }

        $looks->push([
            'src'     => null,
            'initial' => strtoupper(substr($mua->muaProfile->studio_name ?? $mua->name, 0, 2)),
            'studio'  => $mua->muaProfile->studio_name ?? $mua->name,
        ]);
    }

    $placeholderLooks = [
        ['src' => null, 'initial' => 'B', 'studio' => 'Bridal'],
        ['src' => null, 'initial' => 'W', 'studio' => 'Wisuda'],
        ['src' => null, 'initial' => 'P', 'studio' => 'Photoshoot'],
    ];

    while ($looks->count() < 3) {
        $looks->push($placeholderLooks[$looks->count()]);
    }

    $fallbackTone = ['bg-blush', 'bg-wheat/70', 'bg-sage'];
@endphp

<section class="mx-auto max-w-6xl px-5 pb-20 pt-12 sm:px-8 sm:pb-24 sm:pt-16 lg:pt-20">
    <div class="grid items-center gap-14 lg:grid-cols-[1.08fr_0.92fr] lg:gap-16">
        <div>
            <h1 class="js-hero-item max-w-2xl text-balance font-display text-[2.75rem] font-normal leading-[0.98] tracking-[-0.03em] text-ink sm:text-6xl lg:text-[4.35rem]">
                Temukan sentuhan riasan sempurna untuk hari bahagiamu
            </h1>
            <p class="js-hero-item mt-6 max-w-lg text-base leading-7 text-ink/65">
                Jelajahi karya makeup artist yang identitasnya sudah terverifikasi, untuk wisuda, wedding, lamaran, hingga photoshoot.
            </p>

            <!-- Pencarian -->
            <form action="{{ route('home') }}#katalog" method="GET" role="search"
                class="js-hero-item mt-9 flex max-w-xl items-stretch border border-ink/25 bg-white transition-colors focus-within:border-ink">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <span class="flex items-center pl-4 text-ink/45" aria-hidden="true">
                    <svg class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                    </svg>
                </span>
                <label for="q" class="sr-only">Cari MUA</label>
                <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama MUA atau studio"
                    class="min-w-0 flex-1 border-0 bg-transparent px-3 py-3.5 text-sm text-ink placeholder:text-ink/40 focus:outline-none focus:ring-0">
                @if(request('q'))
                    <a href="{{ route('home', array_filter(['category' => request('category')])) }}#katalog" aria-label="Hapus kata kunci"
                       class="flex shrink-0 items-center px-2 text-ink/45 transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
                <button type="submit"
                    class="shrink-0 bg-ink px-6 py-3.5 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                    Cari
                </button>
            </form>

            <!-- Kategori cepat dengan swatch warna -->
            <div class="js-hero-item mt-6 flex flex-wrap items-center gap-x-5 gap-y-2.5">
                @foreach($categories as $key => $label)
                    @php $active = request('category', '') === $key; @endphp
                    <a href="{{ route('home', array_filter(['category' => $key, 'q' => request('q')])) }}#katalog"
                       @if($active) aria-current="true" @endif
                       class="inline-flex items-center gap-2 border-b-2 pb-1 text-[13px] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper
                              {{ $active ? 'border-ink text-ink' : 'border-transparent text-ink/55 hover:border-ink/30 hover:text-ink' }}">
                        <span class="size-2" style="background-color: {{ $swatchColors[$key] ?? '#c9a0ae' }};" aria-hidden="true"></span>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Kolase lookbook -->
        <div class="js-hero-item relative mx-auto hidden w-full max-w-md lg:block">
            <div class="grid grid-cols-2 gap-4">
                @php $firstLook = $looks[0]; @endphp
                <figure class="relative aspect-[3/4] overflow-hidden border border-ink/15 {{ $firstLook['src'] ? 'bg-blush' : $fallbackTone[0] }}">
                    @if($firstLook['src'])
                        <img src="{{ $firstLook['src'] }}" alt="Portofolio rias {{ $firstLook['studio'] }}" loading="lazy"
                             class="h-full w-full object-cover"
                             onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                        <div class="hidden h-full w-full flex-col items-center justify-center gap-1 {{ $fallbackTone[0] }}" aria-hidden="true">
                            <span class="font-display text-6xl text-ink/25">{{ $firstLook['initial'] }}</span>
                        </div>
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center gap-1 {{ $fallbackTone[0] }}" aria-hidden="true">
                            <span class="font-display text-6xl text-ink/25">{{ $firstLook['initial'] }}</span>
                        </div>
                    @endif
                    <figcaption class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-2 border-t border-ink/10 bg-paper/95 px-3 py-2 text-[11px] backdrop-blur">
                        <span class="truncate font-medium text-ink">{{ $firstLook['studio'] }}</span>
                        <span class="shrink-0 text-ink/50">Look</span>
                    </figcaption>
                </figure>

                <div class="flex flex-col gap-4 pt-10">
                    @foreach($looks->slice(1)->values() as $i => $look)
                        @php $tone = $fallbackTone[$i + 1]; $aspect = $i === 0 ? 'aspect-[4/5]' : 'aspect-square'; @endphp
                        <figure class="relative overflow-hidden border border-ink/15 {{ $aspect }} {{ $look['src'] ? 'bg-blush' : $tone }}">
                            @if($look['src'])
                                <img src="{{ $look['src'] }}" alt="Portofolio rias {{ $look['studio'] }}" loading="lazy"
                                     class="h-full w-full object-cover"
                                     onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                <div class="hidden h-full w-full items-center justify-center {{ $tone }}" aria-hidden="true">
                                    <span class="font-display text-4xl text-ink/25">{{ $look['initial'] }}</span>
                                </div>
                            @else
                                <div class="flex h-full w-full items-center justify-center {{ $tone }}" aria-hidden="true">
                                    <span class="font-display text-4xl text-ink/25">{{ $look['initial'] }}</span>
                                </div>
                            @endif
                            @if($i === 0)
                                <figcaption class="absolute inset-x-0 bottom-0 truncate border-t border-ink/10 bg-paper/95 px-2.5 py-1.5 text-[11px] font-medium text-ink backdrop-blur">
                                    {{ $look['studio'] }}
                                </figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            </div>

            <div class="absolute -bottom-7 left-4 flex items-center gap-3 border border-ink/15 bg-paper px-4 py-3">
                <span class="flex size-8 shrink-0 items-center justify-center bg-sage text-leaf" aria-hidden="true">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </span>
                <span class="block text-xs leading-snug text-ink/60">
                    <span class="block font-medium text-ink">Karya MUA terverifikasi</span>
                    Identitas lolos pemeriksaan admin
                </span>
            </div>
        </div>
    </div>
</section>
