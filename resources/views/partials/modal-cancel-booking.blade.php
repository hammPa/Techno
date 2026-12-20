<div id="cancelModal" role="dialog" aria-modal="true" aria-labelledby="cancelModalTitle"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-ink/50 p-4">
    <div class="w-full max-w-md rounded-2xl border border-ink/10 bg-white p-6 sm:p-7">

        <div class="mb-5 flex items-start justify-between gap-4">
            <div>
                <h3 id="cancelModalTitle" class="font-display text-2xl font-normal tracking-tight">Batalkan reservasi</h3>
                <p class="mt-1 text-sm leading-relaxed text-ink/70">Alasan ini dicatat di riwayat reservasi.</p>
            </div>
            <button type="button" onclick="closeCancelModal()" aria-label="Tutup"
                class="shrink-0 rounded-lg p-1 text-ink/65 transition-colors hover:bg-ink/[0.05] hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="cancelBookingForm" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label for="cancellation_reason" class="field-label">
                    Alasan pembatalan
                </label>
                <textarea name="cancellation_reason" id="cancellation_reason" rows="3" required
                    placeholder="Tulis alasan pembatalan pesanan"
                    class="field resize-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-ink/10 pt-5">
                <button type="button" onclick="closeCancelModal()" class="btn-quiet">
                    Kembali
                </button>
                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-berry px-5 py-2.5 text-sm font-medium text-paper transition-colors hover:bg-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                    Batalkan reservasi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCancelModal(bookingId) {
        const modal = document.getElementById('cancelModal');
        const form = document.getElementById('cancelBookingForm');
        if (!modal || !form) return;

        form.action = `/bookings/${bookingId}/cancel`;
        const reasonInput = document.getElementById('cancellation_reason');
        if (reasonInput) reasonInput.value = '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        if (reasonInput) reasonInput.focus();
    }

    function closeCancelModal() {
        const modal = document.getElementById('cancelModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    window.addEventListener('click', function (e) {
        if (e.target === document.getElementById('cancelModal')) closeCancelModal();
    });

    window.addEventListener('keydown', function (e) {
        const modal = document.getElementById('cancelModal');
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeCancelModal();
    });
</script>
