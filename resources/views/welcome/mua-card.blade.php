@php
    $avgRating   = $mua->mua_reviews_avg_rating ? round($mua->mua_reviews_avg_rating, 1) : null;
    $reviewCount = $mua->mua_reviews_count ?? 0;
    $firstImg    = optional($mua->portfolios->first())->image_url;
    $imgSrc      = $firstImg ? (str_starts_with($firstImg, 'http') ? $firstImg : Storage::url($firstImg)) : null;
@endphp

<article class="flex h-full flex-col justify-between rounded-xl border border-ink/10 bg-white p-5 transition-colors duration-200 hover:border-ink/30">
    <div class="space-y-3.5">
        <!-- Avatar & verifikasi -->
        <div class="flex items-start justify-between gap-3">
            @if($imgSrc)
                <img src="{{ $imgSrc }}" alt="{{ $mua->name }}" loading="lazy"
                     class="size-12 shrink-0 rounded-lg bg-blush object-cover"
                     onerror="this.classList.add('hidden'); this.nextElementSibling.classList.replace('hidden', 'flex');">
                <div class="hidden size-12 shrink-0 items-center justify-center rounded-lg bg-blush font-display text-base text-ink" aria-hidden="true">
                    {{ strtoupper(substr($mua->name, 0, 2)) }}
                </div>
            @else
                <div class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-blush font-display text-base text-ink" aria-hidden="true">
                    {{ strtoupper(substr($mua->name, 0, 2)) }}
                </div>
            @endif

            <span class="inline-flex shrink-0 items-center gap-1 rounded-md bg-sage px-2 py-1 text-xs font-medium text-leaf">
                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Terverifikasi
            </span>
        </div>

        <!-- Nama, kota, bio -->
        <div>
            <h3 class="truncate font-display text-xl font-normal leading-snug tracking-tight text-ink">
                {{ $mua->muaProfile->studio_name ?? $mua->name }}
            </h3>
            <p class="mt-0.5 text-sm font-medium text-ink/75">{{ $mua->muaProfile->city ?? 'Padang' }}</p>
            <p class="mt-0.5 line-clamp-1 text-sm text-ink/55">{{ $mua->muaProfile->bio ?? 'Spesialisasi makeup' }}</p>
        </div>

        <!-- Rating -->
        <div class="text-sm">
            @if($avgRating)
                <span class="font-medium text-ink"><span class="text-berry" aria-hidden="true">★</span> {{ $avgRating }}</span>
                <span class="text-xs text-ink/50">({{ $reviewCount }} ulasan)</span>
            @else
                <span class="text-xs text-ink/50">Baru bergabung</span>
            @endif
        </div>

        <!-- Layanan -->
        <div class="flex flex-wrap items-center gap-1.5">
            @forelse($mua->services->take(2) as $service)
                <span class="rounded-md border border-ink/10 bg-paper px-2 py-0.5 text-xs text-ink/70">{{ $service->title }}</span>
            @empty
                <span class="text-xs text-ink/50">Konsultasi custom</span>
            @endforelse
            @if($mua->services->count() > 2)
                <span class="text-xs text-ink/50">+{{ $mua->services->count() - 2 }}</span>
            @endif
        </div>
    </div>

    <!-- Harga & aksi -->
    <div class="mt-5 flex items-end justify-between gap-3 border-t border-ink/10 pt-4">
        <div>
            <span class="block text-xs text-ink/50">Mulai dari</span>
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
</article>
