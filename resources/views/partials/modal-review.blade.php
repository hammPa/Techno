<div id="reviewModal" role="dialog" aria-modal="true" aria-labelledby="reviewModalTitle"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-[#221a16]/60 p-4">
    <div class="w-full max-w-md border border-[#221a16]/15 bg-white">

        <div class="flex items-start justify-between gap-4 border-t-2 border-[#221a16] p-6 sm:p-7">
            <div class="min-w-0">
                <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Ulasan klien</span>
                <h3 id="reviewModalTitle" class="mt-2 font-display text-[1.8rem] font-normal leading-tight tracking-[-0.025em]">Beri ulasan</h3>
                <p id="reviewSubtitle" class="mt-1.5 truncate text-sm text-[#221a16]/60"></p>
            </div>
            <button type="button" onclick="closeReviewModal()" aria-label="Tutup"
                class="shrink-0 p-1 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="reviewBookingForm" method="POST" class="space-y-5 p-6 pt-0 sm:p-7 sm:pt-0">
            @csrf

            <!-- Rating -->
            <fieldset class="border-y border-[#221a16]/15 py-5">
                <legend class="sr-only">Berapa bintang untuk MUA ini?</legend>
                <p class="mb-2 w-full text-center text-[11px] uppercase tracking-[0.14em] text-[#221a16]/50">Berapa bintang untuk MUA ini?</p>
                <div class="flex items-center justify-center gap-1" id="starContainer">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" onclick="setRating({{ $i }})" data-val="{{ $i }}"
                            aria-label="{{ $i }} bintang"
                            class="star-btn p-1 text-3xl leading-none text-[#221a16]/25 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                            ★
                        </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="selectedRating" value="5" required>
                <p id="ratingLabel" class="mt-1 text-center text-sm text-[#221a16]/60" aria-live="polite">Sangat memuaskan</p>
            </fieldset>

            <!-- Komentar -->
            <div>
                <label for="comment" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">
                    Ceritakan pengalaman Anda <span class="font-normal normal-case tracking-normal text-[#221a16]/40">(opsional)</span>
                </label>
                <textarea name="comment" id="comment" rows="3"
                    placeholder="Hasil makeup tahan lama, MUA ramah dan tepat waktu"
                    class="w-full resize-none border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-[#221a16]/15 pt-5">
                <button type="button" onclick="closeReviewModal()" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-[#221a16]/60 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                    Batal
                </button>
                <button type="submit" class="inline-flex items-center justify-center bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                    Kirim ulasan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const ratingLabels = {
        1: 'Mengecewakan',
        2: 'Kurang puas',
        3: 'Cukup bagus',
        4: 'Memuaskan',
        5: 'Sangat memuaskan'
    };

    function setRating(val) {
        document.getElementById('selectedRating').value = val;
        document.getElementById('ratingLabel').innerText = `${ratingLabels[val]} (${val} bintang)`;

        document.querySelectorAll('.star-btn').forEach(btn => {
            const filled = parseInt(btn.getAttribute('data-val')) <= val;
            btn.classList.toggle('text-[#221a16]', filled);
            btn.classList.toggle('text-[#221a16]/25', !filled);
        });
    }

    function openReviewModal(bookingId, muaName, serviceTitle) {
        const modal = document.getElementById('reviewModal');
        const form = document.getElementById('reviewBookingForm');
        const subtitle = document.getElementById('reviewSubtitle');
        if (!modal || !form) return;

        form.action = `/bookings/${bookingId}/reviews`;
        subtitle.innerText = `${serviceTitle} oleh ${muaName}`;
        setRating(5); // Default 5 bintang
        document.getElementById('comment').value = '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeReviewModal() {
        const modal = document.getElementById('reviewModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    window.addEventListener('click', function (e) {
        if (e.target === document.getElementById('reviewModal')) closeReviewModal();
    });

    window.addEventListener('keydown', function (e) {
        const modal = document.getElementById('reviewModal');
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeReviewModal();
    });
</script>
