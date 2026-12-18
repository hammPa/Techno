<div id="reviewModal" role="dialog" aria-modal="true" aria-labelledby="reviewModalTitle"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-ink/50 p-4">
    <div class="w-full max-w-md rounded-2xl border border-ink/10 bg-white p-6 sm:p-7">

        <div class="mb-5 flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h3 id="reviewModalTitle" class="font-display text-2xl font-normal tracking-tight">Beri ulasan</h3>
                <p id="reviewSubtitle" class="mt-1 truncate text-sm text-ink/60"></p>
            </div>
            <button type="button" onclick="closeReviewModal()" aria-label="Tutup"
                class="shrink-0 rounded-lg p-1 text-ink/45 transition-colors hover:bg-ink/[0.05] hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="reviewBookingForm" method="POST" class="space-y-5">
            @csrf

            <!-- Rating -->
            <fieldset>
                <legend class="mb-2 w-full text-center text-sm font-medium text-ink/75">Berapa bintang untuk MUA ini?</legend>
                <div class="flex items-center justify-center gap-1" id="starContainer">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" onclick="setRating({{ $i }})" data-val="{{ $i }}"
                            aria-label="{{ $i }} bintang"
                            class="star-btn rounded-lg p-1 text-3xl leading-none text-ink/25 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                            ★
                        </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="selectedRating" value="5" required>
                <p id="ratingLabel" class="mt-1 text-center text-sm text-ink/65" aria-live="polite">Sangat memuaskan</p>
            </fieldset>

            <!-- Komentar -->
            <div>
                <label for="comment" class="field-label">
                    Ceritakan pengalaman Anda <span class="font-normal text-ink/45">(opsional)</span>
                </label>
                <textarea name="comment" id="comment" rows="3"
                    placeholder="Hasil makeup tahan lama, MUA ramah dan tepat waktu"
                    class="field resize-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-ink/10 pt-5">
                <button type="button" onclick="closeReviewModal()" class="btn-quiet">
                    Batal
                </button>
                <button type="submit" class="btn-ink">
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
            btn.classList.toggle('text-ink', filled);
            btn.classList.toggle('text-ink/25', !filled);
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
