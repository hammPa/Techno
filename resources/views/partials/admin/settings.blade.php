@php
    $rows = old('bank_accounts', $bankAccounts);
    $rows = array_values(is_array($rows) ? $rows : []);
    while (count($rows) < 2) {
        $rows[] = ['bank' => '', 'account' => '', 'holder' => ''];
    }
@endphp

<section class="panel overflow-hidden">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink/10 p-5 sm:p-6">
        <div>
            <h2 class="font-display text-xl font-normal tracking-tight sm:text-2xl">Pengaturan platform</h2>
            <p class="mt-1 text-sm leading-relaxed text-ink/70">Rekening resmi yang ditampilkan kepada klien saat melakukan transfer pembayaran.</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5 p-5 sm:p-6">
        @csrf
        @method('PATCH')

        <div id="bank-account-rows" class="space-y-4">
            @foreach($rows as $i => $row)
                <div class="grid grid-cols-1 gap-3 rounded-xl border border-ink/10 bg-paper/50 p-4 sm:grid-cols-3">
                    <div>
                        <label for="bank-{{ $i }}" class="field-label">Bank / e-wallet</label>
                        <input id="bank-{{ $i }}" type="text" name="bank_accounts[{{ $i }}][bank]" value="{{ $row['bank'] ?? '' }}" placeholder="Misal: BCA, DANA" class="field">
                    </div>
                    <div>
                        <label for="account-{{ $i }}" class="field-label">Nomor rekening</label>
                        <input id="account-{{ $i }}" type="text" name="bank_accounts[{{ $i }}][account]" value="{{ $row['account'] ?? '' }}" placeholder="Nomor rekening / nomor HP" class="field">
                    </div>
                    <div>
                        <label for="holder-{{ $i }}" class="field-label">Atas nama</label>
                        <input id="holder-{{ $i }}" type="text" name="bank_accounts[{{ $i }}][holder]" value="{{ $row['holder'] ?? '' }}" placeholder="Nama pemilik rekening" class="field">
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <button type="button" onclick="addBankRow()" class="btn-quiet">+ Tambah baris rekening</button>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard', ['tab' => 'settings']) }}" class="btn-quiet">Batal</a>
                <button type="submit" class="btn-ink">Simpan pengaturan</button>
            </div>
        </div>
        <p class="text-xs leading-relaxed text-ink/65">Kosongkan semua kolom pada baris yang tidak dipakai. Baris dengan data sebagian harus dilengkapi.</p>
    </form>
</section>

<script>
    function addBankRow() {
        const wrap = document.getElementById('bank-account-rows');
        if (!wrap) return;
        const index = wrap.querySelectorAll('[id^="bank-"]').length;
        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 gap-3 rounded-xl border border-ink/10 bg-paper/50 p-4 sm:grid-cols-3';
        row.innerHTML = `
            <div>
                <label for="bank-${index}" class="field-label">Bank / e-wallet</label>
                <input id="bank-${index}" type="text" name="bank_accounts[${index}][bank]" placeholder="Misal: BCA, DANA" class="field">
            </div>
            <div>
                <label for="account-${index}" class="field-label">Nomor rekening</label>
                <input id="account-${index}" type="text" name="bank_accounts[${index}][account]" placeholder="Nomor rekening / nomor HP" class="field">
            </div>
            <div>
                <label for="holder-${index}" class="field-label">Atas nama</label>
                <input id="holder-${index}" type="text" name="bank_accounts[${index}][holder]" placeholder="Nama pemilik rekening" class="field">
            </div>`;
        wrap.appendChild(row);
    }
</script>
