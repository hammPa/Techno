{{-- partials/client/booking/rejected-payment-notice.blade.php  |  butuh: $payment --}}
<div class="border-l-2 border-[#8c3d26] bg-[#f2ddd1] px-4 py-3.5 text-sm">
    <strong class="block font-medium">Bukti transfer Anda sebelumnya ditolak admin</strong>
    <p class="mt-1 italic text-[#221a16]/70">“{{ $payment->admin_notes }}”</p>
    <p class="mt-1.5 text-xs leading-relaxed text-[#221a16]/60">Silakan cek rekening dan kirimkan kembali bukti transfer yang valid melalui form di bawah ini.</p>
</div>
