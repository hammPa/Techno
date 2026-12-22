@php
    $rows = old('bank_accounts', $bankAccounts);
    $rows = array_values(is_array($rows) ? $rows : []);
    while (count($rows) < 2) {
        $rows[] = ['bank' => '', 'account' => '', 'holder' => ''];
    }
@endphp

<section class="overflow-hidden border border-[#221a16]/15 bg-white">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-[#221a16]/15 p-5 sm:p-7">
        <div>
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Konfigurasi</span>
            <h2 class="mt-2 font-display text-[1.9rem] font-normal leading-tight tracking-[-0.025em] sm:text-[2.2rem]">Pengaturan platform</h2>
            <p class="mt-2 max-w-xl text-sm leading-6 text-[#221a16]/60">Rekening resmi yang ditampilkan kepada klien saat melakukan transfer pembayaran.</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5 p-5 sm:p-7">
        @csrf
        @method('PATCH')

        <div id="bank-account-rows" class="space-y-4">
            @foreach($rows as $i => $row)
                <div class="grid grid-cols-1 gap-3 border border-[#221a16]/15 bg-[#f3ede2]/60 p-4 sm:grid-cols-3">
                    <div>
                        <label for="bank-{{ $i }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Bank / e-wallet</label>
                        <input id="bank-{{ $i }}" type="text" name="bank_accounts[{{ $i }}][bank]" value="{{ $row['bank'] ?? '' }}" placeholder="Misal: BCA, DANA" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                    </div>
                    <div>
                        <label for="account-{{ $i }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nomor rekening</label>
                        <input id="account-{{ $i }}" type="text" name="bank_accounts[{{ $i }}][account]" value="{{ $row['account'] ?? '' }}" placeholder="Nomor rekening / nomor HP" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                    </div>
                    <div>
                        <label for="holder-{{ $i }}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Atas nama</label>
                        <input id="holder-{{ $i }}" type="text" name="bank_accounts[{{ $i }}][holder]" value="{{ $row['holder'] ?? '' }}" placeholder="Nama pemilik rekening" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#221a16]/15 pt-5">
            <button type="button" onclick="addBankRow()" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-[#221a16]/60 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 focus-visible:ring-offset-2 focus-visible:ring-offset-white">+ Tambah baris rekening</button>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard', ['tab' => 'settings']) }}" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-[#221a16]/60 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 focus-visible:ring-offset-2 focus-visible:ring-offset-white">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-white">Simpan pengaturan</button>
            </div>
        </div>
        <p class="text-xs leading-relaxed text-[#221a16]/50">Kosongkan semua kolom pada baris yang tidak dipakai. Baris dengan data sebagian harus dilengkapi.</p>
    </form>
</section>

<script>
    function addBankRow() {
        const wrap = document.getElementById('bank-account-rows');
        if (!wrap) return;
        const index = wrap.querySelectorAll('[id^="bank-"]').length;
        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 gap-3 border border-[#221a16]/15 bg-[#f3ede2]/60 p-4 sm:grid-cols-3';
        row.innerHTML = `
            <div>
                <label for="bank-${index}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Bank / e-wallet</label>
                <input id="bank-${index}" type="text" name="bank_accounts[${index}][bank]" placeholder="Misal: BCA, DANA" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
            <div>
                <label for="account-${index}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nomor rekening</label>
                <input id="account-${index}" type="text" name="bank_accounts[${index}][account]" placeholder="Nomor rekening / nomor HP" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
            <div>
                <label for="holder-${index}" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Atas nama</label>
                <input id="holder-${index}" type="text" name="bank_accounts[${index}][holder]" placeholder="Nama pemilik rekening" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>`;
        wrap.appendChild(row);
    }
</script>
