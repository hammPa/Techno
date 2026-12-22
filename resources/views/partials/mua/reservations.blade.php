{{-- partials/mua/reservations.blade.php --}}
<section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">

    <!-- Judul + filter -->
    <div class="mb-7 flex flex-col justify-between gap-5 border-b border-[#221a16]/15 pb-6 sm:flex-row sm:items-end">
        <div class="flex items-baseline gap-3">
            <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">01</span>
            <div>
                <h2 class="font-display text-[2rem] font-normal leading-[1.04] tracking-[-0.025em] sm:text-[2.2rem]">Daftar reservasi masuk dan agenda</h2>
                <p class="mt-2 max-w-xl text-sm leading-6 text-[#221a16]/60">
                    Konfirmasi jadwal dan verifikasi kode penyelesaian setelah merias.
                    <span class="font-medium text-[#221a16]">{{ $bookings->where('status', 'pending')->count() }} menunggu jawaban.</span>
                </p>
            </div>
        </div>

        <div class="shrink-0">
            <label for="filter-reservasi" class="sr-only">Filter status reservasi</label>
            <select id="filter-reservasi" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0 sm:w-56">
                <option value="all">Filter: semua status</option>
                <option value="pending">Permintaan baru</option>
                <option value="waiting_payment">Menunggu bayar klien</option>
                <option value="confirmed">Jadwal fix</option>
                <option value="completed">Selesai</option>
                <option value="cancelled">Dibatalkan</option>
            </select>
        </div>
    </div>

    <!-- Daftar kartu -->
    <div class="space-y-5">
        @forelse($bookings as $bk)
            @include('partials.mua.single-reservation-card', ['bk' => $bk])
        @empty
            <p class="border border-dashed border-[#221a16]/20 px-6 py-12 text-center text-sm text-[#221a16]/60">
                Belum ada pesanan riasan yang masuk.
            </p>
        @endforelse

        <p id="reservasi-filter-empty" class="hidden border border-dashed border-[#221a16]/20 px-6 py-12 text-center text-sm text-[#221a16]/60">
            Tidak ada reservasi dengan status ini.
        </p>
    </div>
</section>

<script>
    (function () {
        var select = document.getElementById('filter-reservasi');
        var empty = document.getElementById('reservasi-filter-empty');
        if (!select) return;

        select.addEventListener('change', function () {
            var value = select.value;
            var items = document.querySelectorAll('[data-booking-status]');
            var shown = 0;

            items.forEach(function (el) {
                var match = value === 'all' || el.dataset.bookingStatus === value;
                el.classList.toggle('hidden', !match);
                if (match) shown++;
            });

            if (empty) empty.classList.toggle('hidden', shown !== 0 || items.length === 0);
        });
    })();
</script>
