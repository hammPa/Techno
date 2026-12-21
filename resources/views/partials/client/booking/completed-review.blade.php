{{-- partials/client/booking/completed-review.blade.php  |  butuh: $b --}}
<div class="border border-ink/15 bg-paper p-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm leading-relaxed">Layanan selesai dilaksanakan. Terima kasih telah menggunakan TemuMUA!</p>

        @if(!$b->review)
            <button type="button"
                onclick="openReviewModal(@js((string) $b->id), @js($b->mua->muaProfile->studio_name ?? $b->mua->name), @js($b->service->title))"
                class="inline-flex shrink-0 items-center justify-center whitespace-nowrap bg-ink px-4 py-2.5 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
                Beri ulasan MUA
            </button>
        @endif
    </div>

    @if($b->review)
        <div class="mt-4 flex flex-col justify-between gap-2 border-t border-ink/15 pt-4 sm:flex-row sm:items-start">
            <div>
                <div class="flex items-center gap-1 text-sm" aria-label="Rating {{ $b->review->rating }} dari 5">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= $b->review->rating ? 'text-ink' : 'text-ink/20' }}">★</span>
                    @endfor
                    <span class="ml-1.5 text-xs tabular-nums text-ink/60">{{ $b->review->rating }}.0 / 5.0</span>
                </div>
                @if($b->review->comment)
                    <p class="mt-1.5 text-sm italic text-ink/70">“{{ $b->review->comment }}”</p>
                @endif
            </div>
            <span class="text-xs text-ink/45">Diulas pada {{ $b->review->created_at->format('d-m-Y') }}</span>
        </div>
    @endif
</div>
