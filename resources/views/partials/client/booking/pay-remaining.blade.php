{{-- partials/client/booking/pay-remaining.blade.php  |  butuh: $b
     Status confirmed + DP terbayar: klien melunasi sisa tagihan. --}}
@php
    $totalPaid = $b->payments->where('status', 'verified')->sum('amount');
    $remaining = $b->total_price - $totalPaid;
@endphp

@if($remaining > 0)
    <div class="border border-[#221a16]/15 bg-[#f3ede2] p-5 sm:p-6">
        <div class="mb-5 flex flex-col justify-between gap-3 border-b border-[#221a16]/15 pb-4 sm:flex-row sm:items-start">
            <div>
                <h5 class="font-display text-2xl font-normal tracking-[-0.02em]">DP telah diverifikasi</h5>
                <p class="mt-1.5 max-w-lg text-sm leading-6 text-[#221a16]/60">
                    Transfer sisa pelunasan agar kode penyelesaian terbit.
                </p>
            </div>
            <div class="sm:text-right">
                <span class="block text-[11px] uppercase tracking-[0.14em] text-[#221a16]/45">Sisa tagihan</span>
                <span class="mt-1.5 block font-display text-[1.9rem] leading-none tracking-[-0.025em]">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($b->payment_deadline)
            <div class="mb-4 flex flex-col justify-between gap-2 border border-[#221a16]/15 bg-white px-4 py-3 text-sm sm:flex-row sm:items-center">
                <div>
                    <span class="block text-[10px] uppercase tracking-[0.14em] text-[#221a16]/45">Batas waktu pelunasan</span>
                    <span class="mt-1 block text-sm font-medium">{{ $b->payment_deadline->translatedFormat('d M Y, H:i') }} WIB</span>
                </div>
                @if($b->isRemainingPaymentOverdue())
                    <p class="max-w-xs text-xs leading-relaxed text-[#8c3d26]">
                        Batas waktu pelunasan sudah lewat. Booking tetap aktif; segera unggah bukti atau hubungi admin.
                    </p>
                @else
                    <div class="sm:text-right">
                        <span class="block text-[10px] uppercase tracking-[0.14em] text-[#221a16]/45">Sisa waktu</span>
                        <span class="mt-1 block text-sm font-medium">{{ $b->payment_deadline->diffForHumans() }}</span>
                    </div>
                @endif
            </div>
        @endif

        <form action="{{ route('payments.store', $b->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4"
            onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerText = 'Mengunggah...';">
            @csrf
            <input type="hidden" name="type" value="full">
            <input type="hidden" name="amount" value="{{ $remaining }}">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="rem-bank-{{ $b->id }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Bank / e-wallet pengirim</label>
                    <input id="rem-bank-{{ $b->id }}" type="text" name="bank_name" placeholder="Misal: BCA, Mandiri, DANA" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                </div>
                <div>
                    <label for="rem-sender-{{ $b->id }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nama pemilik rekening pengirim</label>
                    <input id="rem-sender-{{ $b->id }}" type="text" name="sender_name" placeholder="Nama di bukti transfer" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                </div>
            </div>

            @include('partials.client.booking.proof-upload', [
                'b' => $b,
                'uploadLabel' => 'Upload bukti screenshot pelunasan',
                'submitLabel' => 'Kirim bukti pelunasan',
            ])
        </form>
    </div>
@endif
