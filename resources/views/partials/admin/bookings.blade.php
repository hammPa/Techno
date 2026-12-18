@php
    $bookingStatusLabels = [
        'pending'          => ['Menunggu konfirmasi', 'bg-wheat text-wheat-ink'],
        'waiting_payment'  => ['Menunggu bayar',      'bg-wheat text-wheat-ink'],
        'confirmed'        => ['Terkonfirmasi',       'bg-sage text-leaf'],
        'completed'        => ['Selesai',             'bg-ink text-paper'],
        'cancelled'        => ['Dibatalkan',          'bg-blush text-berry'],
    ];
    $paymentStatusLabels = [
        'unpaid'               => ['Belum bayar',          'bg-ink/[0.06] text-ink/60'],
        'waiting_verification' => ['Menunggu verifikasi',  'bg-wheat text-wheat-ink'],
        'dp_paid'              => ['DP lunas',             'bg-sage text-leaf'],
        'fully_paid'           => ['Lunas',                'bg-sage text-leaf'],
        'released_to_mua'      => ['Dana diteruskan',      'bg-ink text-paper'],
    ];
@endphp

<section class="panel overflow-hidden">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink/10 p-5 sm:p-6">
        <div>
            <h2 class="font-display text-xl font-normal tracking-tight sm:text-2xl">Monitoring booking</h2>
            <p class="mt-1 text-sm leading-relaxed text-ink/60">Pantau seluruh reservasi klien dan MUA. Mode baca-saja untuk membantu penanganan sengketa.</p>
        </div>
        <span class="shrink-0 rounded-full border border-ink/10 bg-paper px-3 py-1 text-xs font-medium text-ink/55">{{ $bookings->total() }} reservasi</span>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-3 border-b border-ink/10 bg-paper/60 p-5 sm:px-6">
        <input type="hidden" name="tab" value="bookings">
        <div class="min-w-[180px] flex-1">
            <label for="bq" class="field-label">Cari</label>
            <input id="bq" type="text" name="bq" value="{{ $bookingSearch }}" placeholder="ID booking, nama/email klien, MUA, atau layanan" class="field">
        </div>
        <div>
            <label for="bstatus" class="field-label">Status booking</label>
            <select id="bstatus" name="bstatus" class="field">
                <option value="">Semua status</option>
                @foreach($bookingStatusLabels as $value => [$label])
                    <option value="{{ $value }}" @selected($bookingStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="bpayment" class="field-label">Status bayar</label>
            <select id="bpayment" name="bpayment" class="field">
                <option value="">Semua</option>
                @foreach($paymentStatusLabels as $value => [$label])
                    <option value="{{ $value }}" @selected($bookingPayment === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-ink">Terapkan</button>
        @if($bookingSearch !== '' || $bookingStatus || $bookingPayment)
            <a href="{{ route('dashboard', ['tab' => 'bookings']) }}" class="btn-quiet">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 bg-paper text-xs text-ink/55">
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
                        [$stText, $stClass] = $bookingStatusLabels[$booking->status] ?? [$booking->status, 'bg-ink/[0.06] text-ink/60'];
                        [$payText, $payClass] = $paymentStatusLabels[$booking->payment_status] ?? [$booking->payment_status, 'bg-ink/[0.06] text-ink/60'];
                    @endphp
                    <tr class="align-top transition-colors hover:bg-paper/50">
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <span class="block font-mono text-xs text-ink/55">#GM-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <span class="mt-0.5 block text-xs text-ink/55">{{ $booking->created_at->format('d M Y H:i') }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $booking->client->name ?? '-' }}</span>
                            <span class="mt-0.5 block text-xs text-ink/55">{{ $booking->client->email ?? '' }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $booking->mua->muaProfile->studio_name ?? $booking->mua->name ?? '-' }}</span>
                            <span class="mt-0.5 block text-xs text-ink/55">{{ $booking->service->title ?? '-' }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <span class="block">{{ $booking->booking_date->translatedFormat('d M Y') }}</span>
                            <span class="mt-0.5 block text-xs text-ink/55">{{ substr((string) $booking->booking_time, 0, 5) }} WIB</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block whitespace-nowrap rounded-md px-2 py-1 text-xs font-medium {{ $stClass }}">{{ $stText }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block whitespace-nowrap rounded-md px-2 py-1 text-xs font-medium {{ $payClass }}">{{ $payText }}</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-right font-medium">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3.5 text-right">
                            <a href="{{ route('bookings.show', $booking->id) }}" class="btn-outline px-3 py-1.5 text-xs">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-ink/55">Tidak ada booking yang sesuai dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
        <div class="border-t border-ink/10 p-4 sm:px-6">
            {{ $bookings->appends(['tab' => 'bookings'])->links() }}
        </div>
    @endif
</section>
