{{-- partials/client/booking/status-badges.blade.php  |  butuh: $b --}}
@if($b->status === 'pending')
    <span class="bg-[#f1e3c0] px-2.5 py-1 text-xs font-medium text-[#73510f]">Menunggu konfirmasi MUA</span>
@elseif($b->status === 'waiting_payment')
    <span class="bg-[#221a16]/[0.07] px-2.5 py-1 text-xs font-medium text-[#221a16]">Menunggu pembayaran</span>
@elseif($b->status === 'confirmed')
    <span class="bg-[#e3e9df] px-2.5 py-1 text-xs font-medium text-[#3f5f44]">Jadwal dikonfirmasi</span>
@elseif($b->status === 'completed')
    <span class="bg-[#221a16] px-2.5 py-1 text-xs font-medium text-[#f3ede2]">Selesai</span>
@else
    <span class="border border-[#221a16]/15 px-2.5 py-1 text-xs font-medium text-[#221a16]/60">Dibatalkan</span>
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
    <span class="border border-[#221a16]/15 px-2.5 py-1 text-xs font-medium text-[#221a16]/60">{{ $paymentLabels[$b->payment_status] }}</span>
@endif
