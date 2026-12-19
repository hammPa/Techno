{{-- partials/client/booking/pay-remaining.blade.php  |  butuh: $b
     Status confirmed + DP terbayar: klien melunasi sisa tagihan. --}}
@php
    $totalPaid = $b->payments->where('status', 'verified')->sum('amount');
    $remaining = $b->total_price - $totalPaid;
@endphp

@if($remaining > 0)
    <div class="panel-soft p-5">
        <div class="mb-5 flex flex-col justify-between gap-3 border-b border-ink/10 pb-4 sm:flex-row sm:items-start">
            <div>
                <h5 class="font-display text-xl font-normal tracking-tight">DP telah diverifikasi</h5>
                <p class="mt-1 max-w-lg text-sm leading-relaxed text-ink/60">
                    Transfer sisa pelunasan agar kode penyelesaian terbit.
                </p>
            </div>
            <div class="sm:text-right">
                <span class="block text-xs text-ink/50">Sisa tagihan</span>
                <span class="mt-1 block font-display text-2xl leading-none tracking-tight">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($b->payment_deadline)
            <div class="mb-4 flex flex-col justify-between gap-2 rounded-xl border border-ink/10 bg-paper px-4 py-3 text-sm sm:flex-row sm:items-center">
                <div>
                    <span class="block text-xs text-ink/50">Batas waktu pelunasan</span>
                    <span class="mt-0.5 block text-sm font-medium">{{ $b->payment_deadline->translatedFormat('d M Y, H:i') }} WIB</span>
                </div>
                @if($b->isRemainingPaymentOverdue())
                    <p class="max-w-xs text-xs leading-relaxed text-berry">
                        Batas waktu pelunasan sudah lewat. Booking tetap aktif; segera unggah bukti atau hubungi admin.
                    </p>
                @else
                    <div class="sm:text-right">
                        <span class="block text-xs text-ink/50">Sisa waktu</span>
                        <span class="mt-0.5 block text-sm font-medium">{{ $b->payment_deadline->diffForHumans() }}</span>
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
                    <label for="rem-bank-{{ $b->id }}" class="field-label">Bank / e-wallet pengirim</label>
                    <input id="rem-bank-{{ $b->id }}" type="text" name="bank_name" placeholder="Misal: BCA, Mandiri, DANA" required class="field">
                </div>
                <div>
                    <label for="rem-sender-{{ $b->id }}" class="field-label">Nama pemilik rekening pengirim</label>
                    <input id="rem-sender-{{ $b->id }}" type="text" name="sender_name" placeholder="Nama di bukti transfer" required class="field">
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
