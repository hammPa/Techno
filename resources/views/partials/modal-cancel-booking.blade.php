<div id="cancelModal" role="dialog" aria-modal="true" aria-labelledby="cancelModalTitle"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-[#221a16]/60 p-4">
    <div class="w-full max-w-md border border-[#221a16]/15 bg-white">

        <div class="flex items-start justify-between gap-4 border-t-2 border-[#221a16] p-6 sm:p-7">
            <div>
                <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Pembatalan</span>
                <h3 id="cancelModalTitle" class="mt-2 font-display text-[1.8rem] font-normal leading-tight tracking-[-0.025em]">Batalkan reservasi</h3>
                <p class="mt-2 text-sm leading-6 text-[#221a16]/60">Alasan ini dicatat di riwayat reservasi.</p>
            </div>
            <button type="button" onclick="closeCancelModal()" aria-label="Tutup"
                class="shrink-0 p-1 text-[#221a16]/50 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="cancelBookingForm" method="POST" class="space-y-5 p-6 pt-0 sm:p-7 sm:pt-0">
            @csrf
            @method('PATCH')

            <div>
                <label for="cancellation_reason" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">
                    Alasan pembatalan
                </label>
                <textarea name="cancellation_reason" id="cancellation_reason" rows="3" required
                    placeholder="Tulis alasan pembatalan pesanan"
                    class="w-full resize-none border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-[#221a16]/15 pt-5">
                <button type="button" onclick="closeCancelModal()" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-[#221a16]/60 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                    Kembali
                </button>
                <button type="submit"
                    class="inline-flex items-center justify-center bg-[#8c3d26] px-5 py-2.5 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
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
