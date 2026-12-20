{{--
    partials/client/single-booking-card.blade.php
    Kartu reservasi klien. Dipakai dengan: @include('partials.client.single-booking-card', ['b' => $b])
    Dipecah menjadi potongan kecil di partials/client/booking/*.
    Saran controller: ->with(['mua.muaProfile', 'service', 'payments', 'review']) agar tidak ada query per kartu.
--}}
@php
    $lastRejectedPayment = $b->payments->where('status', 'rejected')->sortByDesc('created_at')->first();
@endphp

<article class="panel p-5 sm:p-6">

    <!-- Info reservasi + total -->
    <div class="flex flex-col justify-between gap-5 border-b border-ink/10 pb-5 sm:flex-row">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                <h3 class="font-display text-xl font-normal leading-tight tracking-tight">{{ $b->service->title }}</h3>
                @include('partials.client.booking.status-badges', ['b' => $b])
            </div>

            <a href="{{ route('bookings.show', $b->id) }}"
                class="mt-2.5 inline-block rounded-sm text-xs font-medium text-ink/70 underline decoration-ink/25 underline-offset-4 transition-colors hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                Lihat detail pesanan
            </a>

            <dl class="mt-4 grid grid-cols-1 gap-x-6 gap-y-2 text-sm sm:grid-cols-[auto_1fr]">
                <dt class="text-ink/65">MUA</dt>
                <dd class="font-medium">{{ $b->mua->muaProfile->studio_name ?? $b->mua->name }}</dd>

                <dt class="text-ink/65">Tanggal booking</dt>
                <dd>{{ \Carbon\Carbon::parse($b->booking_date)->format('d-m-Y') }}, pukul {{ date('H:i', strtotime($b->booking_time)) }} WIB</dd>

                <dt class="text-ink/65">Alamat</dt>
                <dd>{{ $b->location_address }}</dd>

                @if($b->notes)
                    <dt class="text-ink/65">Catatan</dt>
                    <dd class="text-ink/75 italic">“{{ $b->notes }}”</dd>
                @endif
            </dl>

            @if($b->status === 'cancelled' && $b->cancellation_reason)
                <div class="mt-4 rounded-r-lg border-l-2 border-ink/40 bg-ink/[0.05] px-4 py-3 text-sm">
                    <span class="font-medium">Alasan batal:</span> {{ $b->cancellation_reason }}
                </div>
            @endif
        </div>

        <div class="flex shrink-0 flex-row items-end justify-between gap-3 sm:flex-col">
            <div class="sm:text-right">
                <span class="block text-xs text-ink/65">Total biaya</span>
                <span class="mt-1 block font-display text-[1.75rem] leading-none tracking-tight">Rp {{ number_format($b->total_price, 0, ',', '.') }}</span>
            </div>

            @if(in_array($b->status, ['pending', 'waiting_payment']) && $b->payment_status === 'unpaid')
                <button type="button" onclick="openCancelModal('{{ $b->id }}')"
                    class="btn-outline px-3.5 py-2 text-xs">
                    Batalkan pesanan
                </button>
            @endif
        </div>
    </div>

    <!-- Panel aksi: hanya satu yang tampil sesuai status -->
    <div class="mt-5 space-y-3">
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
</article>
