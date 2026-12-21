@php
    $bookingStatusLabels = [
        'pending'          => ['Menunggu konfirmasi', 'bg-wheat text-wheat-ink'],
        'waiting_payment'  => ['Menunggu bayar',      'bg-wheat text-wheat-ink'],
        'confirmed'        => ['Terkonfirmasi',       'bg-sage text-leaf'],
        'completed'        => ['Selesai',             'bg-ink text-paper'],
        'cancelled'        => ['Dibatalkan',          'bg-blush text-berry'],
    ];
    $paymentStatusLabels = [
        'unpaid'               => ['Belum bayar',          'bg-ink/[0.06] text-ink/70'],
        'waiting_verification' => ['Menunggu verifikasi',  'bg-wheat text-wheat-ink'],
        'dp_paid'              => ['DP lunas',             'bg-sage text-leaf'],
        'fully_paid'           => ['Lunas',                'bg-sage text-leaf'],
        'released_to_mua'      => ['Dana diteruskan',      'bg-ink text-paper'],
    ];
@endphp

<section class="overflow-hidden border border-ink/15 bg-white">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink/15 p-5 sm:p-7">
        <div>
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Operasional</span>
            <h2 class="mt-2 font-display text-[1.9rem] font-normal leading-tight tracking-[-0.025em] sm:text-[2.2rem]">Monitoring booking</h2>
            <p class="mt-2 max-w-xl text-sm leading-6 text-ink/60">Pantau seluruh reservasi klien dan MUA. Mode baca-saja untuk membantu penanganan sengketa.</p>
        </div>
        <span class="shrink-0 border border-ink/15 bg-paper px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-ink/60">{{ $bookings->total() }} reservasi</span>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-3 border-b border-ink/10 bg-paper/60 p-5 sm:px-7">
        <input type="hidden" name="tab" value="bookings">
        <div class="min-w-[180px] flex-1">
            <label for="bq" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Cari</label>
            <input id="bq" type="text" name="bq" value="{{ $bookingSearch }}" placeholder="ID booking, nama/email klien, MUA, atau layanan" class="w-full border border-ink/20 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
        </div>
        <div>
            <label for="bstatus" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Status booking</label>
            <select id="bstatus" name="bstatus" class="w-full border border-ink/20 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
                <option value="">Semua status</option>
                @foreach($bookingStatusLabels as $value => [$label])
                    <option value="{{ $value }}" @selected($bookingStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="bpayment" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Status bayar</label>
            <select id="bpayment" name="bpayment" class="w-full border border-ink/20 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
                <option value="">Semua</option>
                @foreach($paymentStatusLabels as $value => [$label])
                    <option value="{{ $value }}" @selected($bookingPayment === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="inline-flex items-center justify-center bg-ink px-5 py-3 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">Terapkan</button>
        @if($bookingSearch !== '' || $bookingStatus || $bookingPayment)
            <a href="{{ route('dashboard', ['tab' => 'bookings']) }}" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-ink/60 transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 bg-paper text-[11px] uppercase tracking-[0.1em] text-ink/50">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Invoice &amp; tanggal</th>
                    <th scope="col" class="px-4 py-3 font-medium">Klien</th>
                    <th scope="col" class="px-4 py-3 font-medium">MUA &amp; layanan</th>
                    <th scope="col" class="px-4 py-3 font-medium">Jadwal acara</th>
                    <th scope="col" class="px-4 py-3 font-medium">Status</th>
                    <th scope="col" class="px-4 py-3 font-medium">Bayar</th>
                    <th scope="col" class="px-4 py-3 text-right font-medium">Total</th>
                    <th scope="col" class="px-4 py-3 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink/10">
                @forelse($bookings as $booking)
                    @php
                        [$stText, $stClass] = $bookingStatusLabels[$booking->status] ?? [$booking->status, 'bg-ink/[0.06] text-ink/70'];
                        [$payText, $payClass] = $paymentStatusLabels[$booking->payment_status] ?? [$booking->payment_status, 'bg-ink/[0.06] text-ink/70'];
                    @endphp
                    <tr class="align-top transition-colors hover:bg-paper/50">
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <span class="block font-mono text-xs text-ink/60">#GM-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <span class="mt-0.5 block text-xs text-ink/45">{{ $booking->created_at->format('d M Y H:i') }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $booking->client->name ?? '-' }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $booking->client->email ?? '' }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $booking->mua->muaProfile->studio_name ?? $booking->mua->name ?? '-' }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $booking->service->title ?? '-' }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <span class="block">{{ $booking->booking_date->translatedFormat('d M Y') }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ substr((string) $booking->booking_time, 0, 5) }} WIB</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block whitespace-nowrap px-2 py-1 text-xs font-medium {{ $stClass }}">{{ $stText }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block whitespace-nowrap px-2 py-1 text-xs font-medium {{ $payClass }}">{{ $payText }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-right font-medium tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <a href="{{ route('bookings.show', $booking->id) }}" class="inline-flex items-center justify-center whitespace-nowrap border border-ink/25 bg-transparent px-3 py-1.5 text-xs font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40 focus-visible:ring-offset-2 focus-visible:ring-offset-white">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-ink/50">Tidak ada booking yang sesuai dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
        <div class="border-t border-ink/10 p-4 sm:px-7">
            {{ $bookings->appends(['tab' => 'bookings'])->links() }}
        </div>
    @endif
</section>
