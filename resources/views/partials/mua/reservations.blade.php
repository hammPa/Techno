{{-- partials/mua/reservations.blade.php --}}
<section class="panel p-6 sm:p-7">

    <!-- Judul + filter -->
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h2 class="font-display text-2xl font-normal leading-tight tracking-tight sm:text-[1.75rem]">Daftar reservasi masuk dan agenda</h2>
            <p class="mt-1.5 text-sm leading-relaxed text-ink/60">
                Konfirmasi jadwal dan verifikasi kode penyelesaian setelah merias.
                <span class="font-medium text-ink">{{ $bookings->where('status', 'pending')->count() }} menunggu jawaban.</span>
            </p>
        </div>

        <div class="shrink-0">
            <label for="filter-reservasi" class="sr-only">Filter status reservasi</label>
            <select id="filter-reservasi" class="field w-full sm:w-56">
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
    <div class="space-y-4">
        @forelse($bookings as $bk)
            @include('partials.mua.single-reservation-card', ['bk' => $bk])
        @empty
            <p class="rounded-xl border border-dashed border-ink/20 px-6 py-12 text-center text-sm text-ink/55">
                Belum ada pesanan riasan yang masuk.
            </p>
        @endforelse

        <p id="reservasi-filter-empty" class="hidden rounded-xl border border-dashed border-ink/20 px-6 py-12 text-center text-sm text-ink/55">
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
