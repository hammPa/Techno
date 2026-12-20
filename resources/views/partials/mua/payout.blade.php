@php
    $minPayout = (float) config('commission.min_payout', 50000);
    $canWithdraw = $user->available_balance >= $minPayout;
    $statusLabels = [
        'completed' => ['Selesai',  'bg-sage text-leaf'],
        'pending'   => ['Menunggu', 'bg-wheat text-wheat-ink'],
        'rejected'  => ['Ditolak',  'bg-blush text-berry'],
    ];
@endphp

<section class="panel mb-6 p-6 sm:p-7">
    <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-baseline">
        <div>
            <h2 class="font-display text-2xl font-normal tracking-tight">Saldo &amp; penarikan</h2>
            <p class="mt-1 text-sm leading-relaxed text-ink/60">Tarik pendapatan jasa rias ke rekening bank pribadi Anda.</p>
        </div>
        <div class="sm:text-right">
            <span class="block text-xs text-ink/50">Saldo dapat ditarik</span>
            <span class="mt-1 block font-display text-2xl leading-none tracking-tight">Rp {{ number_format($user->available_balance, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="mb-5 grid grid-cols-1 gap-3 rounded-xl border border-ink/10 bg-paper/60 p-4 sm:grid-cols-3">
        <div>
            <span class="block text-xs text-ink/50">Pendapatan kotor</span>
            <span class="mt-0.5 block text-sm font-medium">Rp {{ number_format($user->gross_earnings, 0, ',', '.') }}</span>
        </div>
        <div>
            <span class="block text-xs text-ink/50">Komisi platform ({{ rtrim(rtrim(number_format(config('commission.default_rate', 5), 2, ',', '.'), '0'), ',') }}%)</span>
            <span class="mt-0.5 block text-sm font-medium">- Rp {{ number_format($user->platform_fees, 0, ',', '.') }}</span>
        </div>
        <div>
            <span class="block text-xs text-ink/50">Pendapatan bersih</span>
            <span class="mt-0.5 block text-sm font-medium">Rp {{ number_format(max(0, $user->gross_earnings - $user->platform_fees), 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Form penarikan -->
    <form action="{{ route('mua.payouts.store') }}" method="POST" class="panel-soft mb-8 space-y-4 p-4 sm:p-5">
        @csrf
        <h3 class="text-sm font-medium">Ajukan penarikan dana</h3>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="po-amount" class="field-label">Nominal (Rp)</label>
                <input id="po-amount" type="number" name="amount" min="{{ (int) $minPayout }}" max="{{ $user->available_balance }}"
                    placeholder="Minimal {{ (int) $minPayout }}" required class="field">
            </div>
            <div>
                <label for="po-bank" class="field-label">Bank / e-wallet tujuan</label>
                <input id="po-bank" type="text" name="bank_name" placeholder="BCA, Mandiri, Seabank" required class="field">
            </div>
            <div>
                <label for="po-account" class="field-label">Nomor rekening</label>
                <input id="po-account" type="text" name="account_number" placeholder="Nomor rekening tujuan" required class="field">
            </div>
            <div>
                <label for="po-holder" class="field-label">Atas nama</label>
                <input id="po-holder" type="text" name="account_holder" placeholder="Nama pemilik rekening" required class="field">
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-4">
            @unless($canWithdraw)
                <p class="text-xs text-ink/55">Saldo minimal Rp {{ number_format($minPayout, 0, ',', '.') }} untuk mengajukan penarikan.</p>
            @endunless
            <button type="submit" @disabled(! $canWithdraw)
                class="btn-ink disabled:cursor-not-allowed disabled:opacity-40">
                Ajukan penarikan
            </button>
        </div>
    </form>

    <!-- Riwayat -->
    <h3 class="mb-3 font-display text-xl font-normal tracking-tight">Riwayat penarikan</h3>
    <div class="overflow-x-auto rounded-xl border border-ink/10">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 bg-paper text-xs text-ink/55">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Tanggal</th>
                    <th scope="col" class="px-4 py-3 font-medium">Nominal</th>
                    <th scope="col" class="px-4 py-3 font-medium">Tujuan transfer</th>
                    <th scope="col" class="px-4 py-3 font-medium">Status</th>
                    <th scope="col" class="px-4 py-3 font-medium">Bukti transfer</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink/10">
                @forelse($myPayouts as $py)
                    @php [$statusText, $statusClass] = $statusLabels[$py->status] ?? [$py->status, 'bg-ink/[0.06] text-ink/60']; @endphp
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 text-ink/55">{{ $py->created_at->format('d M Y H:i') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium">Rp {{ number_format($py->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="block">{{ $py->bank_name }} &ndash; {{ $py->account_number }}</span>
                            <span class="block text-xs text-ink/50">a/n {{ $py->account_holder }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded-md px-2 py-1 text-xs font-medium {{ $statusClass }}">{{ $statusText }}</span>
                            @if($py->status === 'rejected' && $py->admin_notes)
                                <span class="mt-1 block text-xs text-ink/55">{{ $py->admin_notes }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($py->proof_image)
                                <a href="{{ route('files.payout-proof', $py) }}" target="_blank" rel="noopener"
                                   class="rounded-sm text-ink/65 underline decoration-ink/25 underline-offset-4 hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                                    Lihat struk
                                </a>
                            @else
                                <span class="text-ink/35">&ndash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-ink/55">Belum ada pengajuan penarikan dana.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
