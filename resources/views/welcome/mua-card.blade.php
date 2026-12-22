@php
    $avgRating   = $mua->mua_reviews_avg_rating ? round($mua->mua_reviews_avg_rating, 1) : null;
    $reviewCount = $mua->mua_reviews_count ?? 0;
    $firstImg    = optional($mua->portfolios->first())->image_url;
    $imgSrc      = $firstImg ? (str_starts_with($firstImg, 'http') ? $firstImg : Storage::url($firstImg)) : null;
    $studioName  = $mua->muaProfile->studio_name ?? $mua->name;
    $initials    = strtoupper(substr($studioName, 0, 2));
@endphp

<article class="group flex h-full flex-col">
    <!-- Visual portofolio -->
    <a href="{{ route('mua.detail', $mua->id) }}" tabindex="-1" aria-hidden="true"
       class="relative block aspect-[4/5] overflow-hidden border border-[#221a16]/15 bg-[#f2ddd1]">
        @if($imgSrc)
            <img src="{{ $imgSrc }}" alt="" loading="lazy"
                 class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
                 onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
            <div class="hidden h-full w-full items-center justify-center bg-[#f2ddd1]" aria-hidden="true">
                <span class="font-display text-6xl text-[#221a16]/25">{{ $initials }}</span>
            </div>
        @else
            <div class="flex h-full w-full items-center justify-center bg-[#f2ddd1]" aria-hidden="true">
                <span class="font-display text-6xl text-[#221a16]/25">{{ $initials }}</span>
            </div>
        @endif

        <span class="absolute left-3 top-3 inline-flex items-center gap-1 border border-[#221a16]/10 bg-[#f3ede2]/95 px-2 py-1 text-[11px] font-medium text-[#3f5f44] backdrop-blur">
            <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Terverifikasi
        </span>
    </a>

    <div class="flex flex-1 flex-col pt-4">
        <!-- Nama, kota, rating -->
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h3 class="truncate font-display text-2xl font-normal leading-tight tracking-[-0.02em] text-[#221a16]">
                    {{ $studioName }}
                </h3>
                <p class="mt-1 text-[13px] text-[#221a16]/55">{{ $mua->muaProfile->city ?? 'Padang' }}</p>
            </div>

            <div class="shrink-0 text-right text-sm">
                @if($avgRating)
                    <span class="inline-flex items-center gap-1 font-medium text-[#221a16]">
                        <span class="text-[#8c3d26]" aria-hidden="true">★</span> {{ $avgRating }}
                    </span>
                    <span class="block text-[11px] text-[#221a16]/50">{{ $reviewCount }} ulasan</span>
                @else
                    <span class="text-[11px] text-[#221a16]/50">Baru bergabung</span>
                @endif
            </div>
        </div>

        <p class="mt-3 line-clamp-2 text-sm leading-6 text-[#221a16]/65">
            {{ $mua->muaProfile->bio ?? 'Spesialisasi makeup' }}
        </p>

        <!-- Layanan -->
        <div class="mt-4 flex flex-wrap items-center gap-1.5">
            @forelse($mua->services->take(2) as $service)
                <span class="border border-[#221a16]/15 px-2 py-0.5 text-[11px] text-[#221a16]/65">{{ $service->title }}</span>
            @empty
                <span class="text-[11px] text-[#221a16]/50">Konsultasi custom</span>
            @endforelse
            @if($mua->services->count() > 2)
                <span class="text-[11px] text-[#221a16]/50">+{{ $mua->services->count() - 2 }}</span>
            @endif
        </div>

        <!-- Harga & aksi -->
        <div class="mt-auto pt-6">
            <div class="flex items-end justify-between gap-4 border-t border-[#221a16]/15 pt-4">
                <div>
                    <span class="block text-[11px] text-[#221a16]/50">Mulai dari</span>
                    <span class="mt-1 block font-display text-xl font-normal leading-none text-[#221a16]">
                        @if($mua->services->isNotEmpty())
                            Rp {{ number_format($mua->services->min('price'), 0, ',', '.') }}
                        @else
                            Hubungi MUA
                        @endif
                    </span>
                </div>

                <a href="{{ route('mua.detail', $mua->id) }}"
                   class="shrink-0 text-[13px] font-medium text-[#221a16] underline decoration-[#221a16]/30 underline-offset-4 transition-colors hover:text-[#8c3d26] hover:decoration-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">
                    Lihat portofolio
                </a>
            </div>
        </div>
    </div>
</article>
