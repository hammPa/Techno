{{-- partials/client/booking/status-badges.blade.php  |  butuh: $b --}}
@if($b->status === 'pending')
    <span class="rounded-md bg-wheat px-2.5 py-1 text-xs font-medium text-wheat-ink">Menunggu konfirmasi MUA</span>
@elseif($b->status === 'waiting_payment')
    <span class="rounded-md bg-ink/[0.07] px-2.5 py-1 text-xs font-medium text-ink">Menunggu pembayaran</span>
@elseif($b->status === 'confirmed')
    <span class="rounded-md bg-sage px-2.5 py-1 text-xs font-medium text-leaf">Jadwal dikonfirmasi</span>
@elseif($b->status === 'completed')
    <span class="rounded-md bg-ink px-2.5 py-1 text-xs font-medium text-paper">Selesai</span>
@else
    <span class="rounded-md border border-ink/15 px-2.5 py-1 text-xs font-medium text-ink/70">Dibatalkan</span>
@endif

@php
    $paymentLabels = [
        'waiting_verification' => 'Verifikasi admin',
        'dp_paid'              => 'DP terbayar',
        'fully_paid'           => 'Lunas',
        'released_to_mua'      => 'Dana masuk MUA',
    ];
@endphp
@if(isset($paymentLabels[$b->payment_status]))
    <span class="rounded-md border border-ink/15 px-2.5 py-1 text-xs font-medium text-ink/70">{{ $paymentLabels[$b->payment_status] }}</span>
@endif
