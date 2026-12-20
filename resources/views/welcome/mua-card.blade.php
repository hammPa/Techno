@php
    $avgRating   = $mua->mua_reviews_avg_rating ? round($mua->mua_reviews_avg_rating, 1) : null;
    $reviewCount = $mua->mua_reviews_count ?? 0;
    $firstImg    = optional($mua->portfolios->first())->image_url;
    $imgSrc      = $firstImg ? (str_starts_with($firstImg, 'http') ? $firstImg : Storage::url($firstImg)) : null;
    $studioName  = $mua->muaProfile->studio_name ?? $mua->name;
    $initials    = strtoupper(substr($studioName, 0, 2));
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-ink/10 bg-white transition duration-200 hover:border-ink/30 hover:shadow-[0_20px_45px_-30px_rgba(44,26,36,0.4)]">
    <!-- Visual portofolio -->
    <a href="{{ route('mua.detail', $mua->id) }}" tabindex="-1" aria-hidden="true"
       class="relative block aspect-[4/3] overflow-hidden bg-blush">
        @if($imgSrc)
            <img src="{{ $imgSrc }}" alt="" loading="lazy"
                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]"
                 onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
            <div class="hidden h-full w-full items-center justify-center bg-gradient-to-br from-blush via-paper to-wheat/70" aria-hidden="true">
                <span class="font-display text-5xl text-berry/70">{{ $initials }}</span>
            </div>
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-blush via-paper to-wheat/70" aria-hidden="true">
                <span class="font-display text-5xl text-berry/70">{{ $initials }}</span>
            </div>
        @endif

        <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-white/95 px-2.5 py-1 text-xs font-medium text-leaf backdrop-blur">
            <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Terverifikasi
        </span>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <!-- Nama, kota, rating -->
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h3 class="truncate font-display text-xl font-normal leading-snug tracking-tight text-ink">
                    {{ $studioName }}
                </h3>
                <p class="mt-0.5 text-sm font-medium text-ink/75">{{ $mua->muaProfile->city ?? 'Padang' }}</p>
            </div>

            <div class="shrink-0 text-right text-sm">
                @if($avgRating)
                    <span class="inline-flex items-center gap-1 font-medium text-ink">
                        <span class="text-berry" aria-hidden="true">★</span> {{ $avgRating }}
                    </span>
                    <span class="block text-xs text-ink/65">{{ $reviewCount }} ulasan</span>
                @else
                    <span class="text-xs text-ink/65">Baru bergabung</span>
                @endif
            </div>
        </div>

        <p class="mt-2.5 line-clamp-2 text-sm leading-relaxed text-ink/70">
            {{ $mua->muaProfile->bio ?? 'Spesialisasi makeup' }}
        </p>

        <!-- Layanan -->
        <div class="mt-3.5 flex flex-wrap items-center gap-1.5">
            @forelse($mua->services->take(2) as $service)
                <span class="rounded-full border border-ink/10 bg-paper px-2.5 py-0.5 text-xs text-ink/75">{{ $service->title }}</span>
            @empty
                <span class="text-xs text-ink/65">Konsultasi custom</span>
            @endforelse
            @if($mua->services->count() > 2)
                <span class="text-xs text-ink/65">+{{ $mua->services->count() - 2 }}</span>
            @endif
        </div>

        <!-- Harga & aksi -->
        <div class="mt-auto pt-5">
            <div class="flex items-end justify-between gap-3 border-t border-ink/10 pt-4">
                <div>
                    <span class="block text-xs text-ink/65">Mulai dari</span>
                    <span class="mt-0.5 block font-display text-lg font-medium leading-tight text-ink">
                        @if($mua->services->isNotEmpty())
                            Rp {{ number_format($mua->services->min('price'), 0, ',', '.') }}
                        @else
                            Hubungi MUA
                        @endif
                    </span>
                </div>

                <a href="{{ route('mua.detail', $mua->id) }}"
                   class="shrink-0 rounded-lg bg-ink px-4 py-2 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                    Lihat portofolio
                </a>
            </div>
        </div>
    </div>
</article>
