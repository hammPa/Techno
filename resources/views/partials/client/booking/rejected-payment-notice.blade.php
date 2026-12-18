{{-- partials/client/booking/rejected-payment-notice.blade.php  |  butuh: $payment --}}
<div class="rounded-r-lg border-l-2 border-berry bg-blush px-4 py-3.5 text-sm">
    <strong class="block font-medium">Bukti transfer Anda sebelumnya ditolak admin</strong>
    <p class="mt-1 text-ink/75 italic">“{{ $payment->admin_notes }}”</p>
    <p class="mt-1.5 text-xs leading-relaxed text-ink/60">Silakan cek rekening dan kirimkan kembali bukti transfer yang valid melalui form di bawah ini.</p>
</div>
