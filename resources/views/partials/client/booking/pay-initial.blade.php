{{-- partials/client/booking/pay-initial.blade.php  |  butuh: $b
     Status waiting_payment + belum bayar: batas waktu, rekening platform, dan form bukti transfer. --}}
<div class="border border-[#221a16]/15 bg-[#f3ede2] p-5 sm:p-6">

    {{-- Batas waktu pembayaran --}}
    @if($b->payment_deadline)
        <div class="mb-5 flex flex-col justify-between gap-2 bg-[#221a16] px-4 py-3.5 text-[#f3ede2] sm:flex-row sm:items-center">
            <div>
                <span class="block text-[10px] uppercase tracking-[0.14em] text-[#f3ede2]/45">Batas waktu pembayaran</span>
                <span class="mt-1 block text-sm font-medium">{{ $b->payment_deadline->translatedFormat('d M Y, H:i') }} WIB</span>
            </div>
            <div class="sm:text-right">
                <span class="block text-[10px] uppercase tracking-[0.14em] text-[#f3ede2]/45">Sisa waktu</span>
                <span class="mt-1 block text-sm font-medium">{{ $b->payment_deadline->diffForHumans() }}</span>
            </div>
        </div>
    @endif

@if($b->isPaymentWindowExpired())
    <div class="mt-4 border-l-2 border-[#8c3d26] bg-[#f2ddd1] px-4 py-3.5 text-sm text-[#8c3d26]">
        <h5 class="font-medium">Batas waktu pembayaran telah lewat</h5>
        <p class="mt-0.5 text-xs leading-relaxed">Booking ini tidak dapat dibayar lagi. Silakan batalkan booking lalu ajukan jadwal baru, atau hubungi admin jika Anda sudah melakukan transfer sebelum batas waktu.</p>
    </div>
@else
@php
    $bankAccounts = \App\Models\Setting::getJson('bank_accounts', config('settings.bank_accounts'));
@endphp

    {{-- Rekening resmi --}}
    <div class="mb-5 border border-[#221a16]/15 bg-white p-4">
        <h5 class="text-sm font-medium">Rekening resmi platform TemuMUA</h5>
        <ul class="mt-2.5 space-y-1.5 border-t border-[#221a16]/10 pt-2.5 text-sm text-[#221a16]/65">
            @foreach($bankAccounts as $account)
                <li><strong class="font-medium text-[#221a16]">{{ $account['bank'] ?? '-' }}:</strong> {{ $account['account'] ?? '-' }} (a/n {{ $account['holder'] ?? '-' }})</li>
            @endforeach
        </ul>
        <p class="mt-3 text-xs leading-relaxed text-[#221a16]/50">Pilih bayar lunas (full) atau DP 50% untuk booking jadwal.</p>
    </div>

    <form action="{{ route('payments.store', $b->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4"
        onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerText = 'Mengunggah...';">
        @csrf
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="pay-type-{{ $b->id }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Jenis pembayaran</label>
                <select id="pay-type-{{ $b->id }}" name="type" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0"
                    onchange="const amount = this.form.querySelector('input[name=amount]'); if (amount) amount.value = this.options[this.selectedIndex].dataset.amount;">
                    <option value="full" data-amount="{{ (float) round($b->total_price, 2) }}">Lunas (full) - Rp {{ number_format($b->total_price, 0, ',', '.') }}</option>
                    <option value="dp" data-amount="{{ (float) round($b->total_price * 0.5, 2) }}">DP 50% - Rp {{ number_format($b->total_price * 0.5, 0, ',', '.') }}</option>
                </select>
            </div>
            <div>
                <label for="pay-bank-{{ $b->id }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Metode / bank</label>
                <input id="pay-bank-{{ $b->id }}" type="text" name="bank_name" placeholder="Misal: BCA, Mandiri, DANA" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
            <div>
                <label for="pay-sender-{{ $b->id }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nama pemilik rekening</label>
                <input id="pay-sender-{{ $b->id }}" type="text" name="sender_name" placeholder="Nama di bukti transfer" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
            <div>
                <label for="pay-amount-{{ $b->id }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nominal ditransfer (Rp)</label>
                <input id="pay-amount-{{ $b->id }}" type="number" name="amount" value="{{ (float) round($b->total_price, 2) }}" readonly class="w-full cursor-not-allowed border border-[#221a16]/15 bg-[#e9e0d2] px-3.5 py-2.5 text-sm text-[#221a16]/65 placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                <p class="mt-1 text-xs text-[#221a16]/50">Nominal menyesuaikan jenis pembayaran dan tidak dapat diubah manual.</p>
            </div>
        </div>

        @include('partials.client.booking.proof-upload', [
            'b' => $b,
            'uploadLabel' => 'Upload bukti screenshot',
            'submitLabel' => 'Kirim bukti pembayaran',
        ])
    </form>
@endif
</div>
