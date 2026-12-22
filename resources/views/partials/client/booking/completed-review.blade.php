{{-- partials/client/booking/completed-review.blade.php  |  butuh: $b --}}
<div class="border border-[#221a16]/15 bg-[#f3ede2] p-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm leading-relaxed">Layanan selesai dilaksanakan. Terima kasih telah menggunakan TemuMUA!</p>

        @if(!$b->review)
            <button type="button"
                onclick="openReviewModal(@js((string) $b->id), @js($b->mua->muaProfile->studio_name ?? $b->mua->name), @js($b->service->title))"
                class="inline-flex shrink-0 items-center justify-center whitespace-nowrap bg-[#221a16] px-4 py-2.5 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                Beri ulasan MUA
            </button>
        @endif
    </div>

    @if($b->review)
        <div class="mt-4 flex flex-col justify-between gap-2 border-t border-[#221a16]/15 pt-4 sm:flex-row sm:items-start">
            <div>
                <div class="flex items-center gap-1 text-sm" aria-label="Rating {{ $b->review->rating }} dari 5">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= $b->review->rating ? 'text-[#221a16]' : 'text-[#221a16]/20' }}">★</span>
                    @endfor
                    <span class="ml-1.5 text-xs tabular-nums text-[#221a16]/60">{{ $b->review->rating }}.0 / 5.0</span>
                </div>
                @if($b->review->comment)
                    <p class="mt-1.5 text-sm italic text-[#221a16]/70">“{{ $b->review->comment }}”</p>
                @endif
            </div>
            <span class="text-xs text-[#221a16]/45">Diulas pada {{ $b->review->created_at->format('d-m-Y') }}</span>
        </div>
    @endif
</div>
