{{--
    partials/client/single-booking-card.blade.php
    Kartu reservasi klien. Dipakai dengan: @include('partials.client.single-booking-card', ['b' => $b])
    Dipecah menjadi potongan kecil di partials/client/booking/*.
    Saran controller: ->with(['mua.muaProfile', 'service', 'payments', 'review']) agar tidak ada query per kartu.
--}}
@php
    $lastRejectedPayment = $b->payments->where('status', 'rejected')->sortByDesc('created_at')->first();
@endphp

<article class="border border-[#221a16]/15 bg-white">

    <!-- Info reservasi + total -->
    <div class="flex flex-col justify-between gap-6 p-5 sm:flex-row sm:p-7">
        <div class="min-w-0 flex-1">
            <span class="block font-mono text-[11px] uppercase tracking-[0.12em] text-[#221a16]/40">#GM-{{ str_pad($b->id, 5, '0', STR_PAD_LEFT) }}</span>
            <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-2">
                <h3 class="font-display text-2xl font-normal leading-tight tracking-[-0.02em]">{{ $b->service->title }}</h3>
                @include('partials.client.booking.status-badges', ['b' => $b])
            </div>

            <a href="{{ route('bookings.show', $b->id) }}"
                class="mt-2.5 inline-block text-xs font-medium text-[#221a16]/60 underline decoration-[#221a16]/25 underline-offset-4 transition-colors hover:text-[#221a16] hover:decoration-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                Lihat detail pesanan →
            </a>

            <dl class="mt-5 grid grid-cols-1 gap-x-6 gap-y-2.5 border-t border-[#221a16]/10 pt-4 text-sm sm:grid-cols-[8rem_1fr]">
                <dt class="text-[11px] uppercase tracking-[0.12em] text-[#221a16]/45">MUA</dt>
                <dd class="font-medium">{{ $b->mua->muaProfile->studio_name ?? $b->mua->name }}</dd>

                <dt class="text-[11px] uppercase tracking-[0.12em] text-[#221a16]/45">Tanggal booking</dt>
                <dd>{{ \Carbon\Carbon::parse($b->booking_date)->format('d-m-Y') }}, pukul {{ date('H:i', strtotime($b->booking_time)) }} WIB</dd>

                <dt class="text-[11px] uppercase tracking-[0.12em] text-[#221a16]/45">Alamat</dt>
                <dd>{{ $b->location_address }}</dd>

                @if($b->notes)
                    <dt class="text-[11px] uppercase tracking-[0.12em] text-[#221a16]/45">Catatan</dt>
                    <dd class="italic text-[#221a16]/70">“{{ $b->notes }}”</dd>
                @endif
            </dl>

            @if($b->status === 'cancelled' && $b->cancellation_reason)
                <div class="mt-5 border-l-2 border-[#221a16]/40 bg-[#221a16]/[0.04] px-4 py-3 text-sm">
                    <span class="font-medium">Alasan batal:</span> {{ $b->cancellation_reason }}
                </div>
            @endif
        </div>

        <div class="flex shrink-0 flex-row items-end justify-between gap-4 border-t border-[#221a16]/10 pt-5 sm:w-52 sm:flex-col sm:items-end sm:border-l sm:border-t-0 sm:pl-6 sm:pt-0">
            <div class="sm:text-right">
                <span class="block text-[11px] uppercase tracking-[0.14em] text-[#221a16]/45">Total biaya</span>
                <span class="mt-1.5 block font-display text-[1.9rem] leading-none tracking-[-0.025em]">Rp {{ number_format($b->total_price, 0, ',', '.') }}</span>
            </div>

            @if(in_array($b->status, ['pending', 'waiting_payment']) && $b->payment_status === 'unpaid')
                <button type="button" onclick="openCancelModal('{{ $b->id }}')"
                    class="inline-flex items-center justify-center border border-[#221a16]/25 bg-transparent px-3.5 py-2 text-xs font-medium text-[#221a16] transition-colors hover:border-[#221a16] hover:bg-[#221a16] hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                    Batalkan pesanan
                </button>
            @endif
        </div>
    </div>

    <!-- Panel aksi: hanya satu yang tampil sesuai status -->
    <div class="border-t border-[#221a16]/10 p-5 sm:p-7">
        <div class="space-y-4">
            @if($lastRejectedPayment && in_array($b->status, ['waiting_payment', 'confirmed']) && $b->payment_status !== 'fully_paid')
                @include('partials.client.booking.rejected-payment-notice', ['payment' => $lastRejectedPayment])
            @endif

            @if($b->status === 'confirmed' && ($b->payment_status === 'fully_paid' || $b->completion_code))
                @include('partials.client.booking.completion-code', ['b' => $b])

            @elseif($b->status === 'confirmed' && $b->payment_status === 'dp_paid')
                @include('partials.client.booking.pay-remaining', ['b' => $b])

            @elseif($b->status === 'waiting_payment' && $b->payment_status === 'unpaid')
                @include('partials.client.booking.pay-initial', ['b' => $b])

            @elseif($b->payment_status === 'waiting_verification')
                @include('partials.client.booking.waiting-verification')

            @elseif($b->status === 'completed')
                @include('partials.client.booking.completed-review', ['b' => $b])
            @endif
        </div>
    </div>
</article>
