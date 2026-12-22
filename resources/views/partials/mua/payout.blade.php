@php
    $minPayout = (float) config('commission.min_payout', 50000);
    $canWithdraw = $user->available_balance >= $minPayout;
    $statusLabels = [
        'completed' => ['Selesai',  'bg-[#e3e9df] text-[#3f5f44]'],
        'pending'   => ['Menunggu', 'bg-[#f1e3c0] text-[#73510f]'],
        'rejected'  => ['Ditolak',  'bg-[#f2ddd1] text-[#8c3d26]'],
    ];
@endphp

<section class="mb-6 border border-[#221a16]/15 bg-white p-6 sm:p-8">
    <div class="mb-6 flex flex-col justify-between gap-4 border-b border-[#221a16]/15 pb-5 sm:flex-row sm:items-end">
        <div class="flex items-baseline gap-3">
            <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">01</span>
            <div>
                <h2 class="font-display text-[2rem] font-normal leading-[1.04] tracking-[-0.025em]">Saldo &amp; penarikan</h2>
                <p class="mt-2 text-sm leading-6 text-[#221a16]/60">Tarik pendapatan jasa rias ke rekening bank pribadi Anda.</p>
            </div>
        </div>
        <div class="shrink-0 sm:text-right">
            <span class="block text-[11px] uppercase tracking-[0.14em] text-[#221a16]/45">Saldo dapat ditarik</span>
            <span class="mt-1.5 block font-display text-[2rem] leading-none tracking-[-0.03em]">Rp {{ number_format($user->available_balance, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-px border border-[#221a16]/15 bg-[#221a16]/10 sm:grid-cols-3">
        <div class="bg-[#f3ede2] p-4">
            <span class="block text-[11px] uppercase tracking-[0.12em] text-[#221a16]/45">Pendapatan kotor</span>
            <span class="mt-2 block font-display text-xl tracking-[-0.02em]">Rp {{ number_format($user->gross_earnings, 0, ',', '.') }}</span>
        </div>
        <div class="bg-[#f3ede2] p-4">
            <span class="block text-[11px] uppercase tracking-[0.12em] text-[#221a16]/45">Komisi platform ({{ rtrim(rtrim(number_format(config('commission.default_rate', 5), 2, ',', '.'), '0'), ',') }}%)</span>
            <span class="mt-2 block font-display text-xl tracking-[-0.02em]">- Rp {{ number_format($user->platform_fees, 0, ',', '.') }}</span>
        </div>
        <div class="bg-[#f3ede2] p-4">
            <span class="block text-[11px] uppercase tracking-[0.12em] text-[#221a16]/45">Pendapatan bersih</span>
            <span class="mt-2 block font-display text-xl tracking-[-0.02em]">Rp {{ number_format(max(0, $user->gross_earnings - $user->platform_fees), 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Form penarikan -->
    <form action="{{ route('mua.payouts.store') }}" method="POST" class="mb-9 space-y-4 border border-[#221a16]/15 bg-[#f3ede2] p-4 sm:p-5">
        @csrf
        <h3 class="text-sm font-medium">Ajukan penarikan dana</h3>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="po-amount" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nominal (Rp)</label>
                <input id="po-amount" type="number" name="amount" min="{{ (int) $minPayout }}" max="{{ $user->available_balance }}"
                    placeholder="Minimal {{ (int) $minPayout }}" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
            <div>
                <label for="po-bank" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Bank / e-wallet tujuan</label>
                <input id="po-bank" type="text" name="bank_name" placeholder="BCA, Mandiri, Seabank" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
            <div>
                <label for="po-account" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nomor rekening</label>
                <input id="po-account" type="text" name="account_number" placeholder="Nomor rekening tujuan" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
            <div>
                <label for="po-holder" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Atas nama</label>
                <input id="po-holder" type="text" name="account_holder" placeholder="Nama pemilik rekening" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-4 border-t border-[#221a16]/10 pt-4">
            @unless($canWithdraw)
                <p class="text-xs text-[#221a16]/55">Saldo minimal Rp {{ number_format($minPayout, 0, ',', '.') }} untuk mengajukan penarikan.</p>
            @endunless
            <button type="submit" @disabled(! $canWithdraw)
                class="inline-flex items-center justify-center bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2] disabled:cursor-not-allowed disabled:opacity-40">
                Ajukan penarikan
            </button>
        </div>
    </form>

    <!-- Riwayat -->
    <div class="mb-4 flex items-baseline gap-3">
        <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">02</span>
        <h3 class="font-display text-xl font-normal tracking-[-0.02em]">Riwayat penarikan</h3>
    </div>
    <div class="overflow-x-auto border border-[#221a16]/15">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[#221a16]/15 bg-[#f3ede2] text-[11px] uppercase tracking-[0.1em] text-[#221a16]/50">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Tanggal</th>
                    <th scope="col" class="px-4 py-3 font-medium">Nominal</th>
                    <th scope="col" class="px-4 py-3 font-medium">Tujuan transfer</th>
                    <th scope="col" class="px-4 py-3 font-medium">Status</th>
                    <th scope="col" class="px-4 py-3 font-medium">Bukti transfer</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#221a16]/10">
                @forelse($myPayouts as $py)
                    @php [$statusText, $statusClass] = $statusLabels[$py->status] ?? [$py->status, 'bg-[#221a16]/[0.06] text-[#221a16]/70']; @endphp
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#221a16]/60">{{ $py->created_at->format('d M Y H:i') }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-medium tabular-nums">Rp {{ number_format($py->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3.5">
                            <span class="block">{{ $py->bank_name }} &ndash; {{ $py->account_number }}</span>
                            <span class="block text-xs text-[#221a16]/50">a/n {{ $py->account_holder }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block px-2 py-1 text-xs font-medium {{ $statusClass }}">{{ $statusText }}</span>
                            @if($py->status === 'rejected' && $py->admin_notes)
                                <span class="mt-1 block text-xs text-[#221a16]/60">{{ $py->admin_notes }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            @if($py->proof_image)
                                <a href="{{ route('files.payout-proof', $py) }}" target="_blank" rel="noopener"
                                   class="text-[#221a16]/60 underline decoration-[#221a16]/25 underline-offset-4 hover:text-[#221a16] hover:decoration-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                                    Lihat struk
                                </a>
                            @else
                                <span class="text-[#221a16]/40">&ndash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-sm text-[#221a16]/50">Belum ada pengajuan penarikan dana.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
