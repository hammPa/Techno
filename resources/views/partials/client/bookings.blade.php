{{-- partials/client/bookings.blade.php --}}
<section>
    <div class="mb-8 flex flex-col justify-between gap-4 border-b border-ink/15 pb-6 sm:flex-row sm:items-end">
        <div>
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Agenda rias</span>
            <h2 class="mt-2 font-display text-[2rem] font-normal leading-[1.04] tracking-[-0.025em] lg:text-[2.4rem]">Jadwal reservasi rias saya</h2>
            <p class="mt-2 max-w-lg text-sm leading-6 text-ink/60">Daftar agenda riasan dan transaksi pembayaran Anda.</p>
        </div>
        <span class="shrink-0 self-start border border-ink/15 bg-white px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-ink/60 sm:self-auto">
            {{ $myBookings->count() }} pesanan
        </span>
    </div>

    <div class="space-y-6">
        @forelse($myBookings as $b)
            @include('partials.client.single-booking-card', ['b' => $b])
        @empty
            <div class="border border-dashed border-ink/20 bg-white px-6 py-16 text-center">
                <p class="font-display text-xl tracking-[-0.02em]">Belum ada reservasi aktif.</p>
                <p class="mt-2 text-sm text-ink/60">Buka tab <strong class="font-medium text-ink">Katalog MUA</strong> untuk mulai memesan jadwal rias.</p>
            </div>
        @endforelse
    </div>
</section>
