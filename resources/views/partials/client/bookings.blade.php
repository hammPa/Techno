{{-- partials/client/bookings.blade.php --}}
<section>
    <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <h2 class="font-display text-2xl font-normal leading-tight tracking-tight lg:text-[2rem]">Jadwal reservasi rias saya</h2>
            <p class="mt-1.5 text-sm leading-relaxed text-ink/70">Daftar agenda riasan dan transaksi pembayaran Anda.</p>
        </div>
        <span class="shrink-0 self-start rounded-full border border-ink/10 bg-white px-3 py-1 text-xs font-medium text-ink/70 sm:self-auto">
            {{ $myBookings->count() }} pesanan
        </span>
    </div>

    <div class="space-y-5">
        @forelse($myBookings as $b)
            @include('partials.client.single-booking-card', ['b' => $b])
        @empty
            <div class="rounded-2xl border border-dashed border-ink/20 bg-white px-6 py-16 text-center text-sm text-ink/70">
                Belum ada reservasi aktif. Buka tab <strong class="font-semibold text-ink">Katalog MUA</strong> untuk mulai memesan jadwal rias.
            </div>
        @endforelse
    </div>
</section>
