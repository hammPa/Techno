@php
    $statusMap = [
        'completed' => ['Selesai',  'bg-sage text-leaf'],
        'pending'   => ['Menunggu', 'bg-wheat text-wheat-ink'],
        'rejected'  => ['Ditolak',  'bg-blush text-berry'],
    ];
@endphp

<section class="overflow-hidden border border-ink/15 bg-white">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink/15 p-5 sm:p-7">
        <div>
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Keuangan</span>
            <h2 class="mt-2 font-display text-[1.9rem] font-normal leading-tight tracking-[-0.025em] sm:text-[2.2rem]">Penarikan saldo mitra</h2>
            <p class="mt-2 max-w-xl text-sm leading-6 text-ink/60">Transfer dana ke rekening MUA, lalu unggah bukti transfer untuk menyelesaikan pencairan.</p>
        </div>
        <span class="shrink-0 border border-ink/15 bg-paper px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-ink/60">{{ $payouts->where('status', 'pending')->count() }} menunggu transfer</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 bg-paper text-[11px] uppercase tracking-[0.1em] text-ink/50">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Tanggal</th>
                    <th scope="col" class="px-4 py-3 font-medium">Mitra MUA</th>
                    <th scope="col" class="px-4 py-3 font-medium">Nominal tarik</th>
                    <th scope="col" class="px-4 py-3 font-medium">Rekening tujuan</th>
                    <th scope="col" class="px-4 py-3 font-medium">Status</th>
                    <th scope="col" class="px-4 py-3 text-right font-medium">Aksi admin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink/10">
                @forelse($payouts as $po)
                    @php [$stText, $stClass] = $statusMap[$po->status] ?? [$po->status, 'bg-ink/[0.06] text-ink/70']; @endphp
                    <tr class="align-top transition-colors hover:bg-paper/50">
                        <td class="whitespace-nowrap px-4 py-3.5 text-ink/60">{{ $po->created_at->format('d M Y H:i') }} WIB</td>
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $po->user->name }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">{{ $po->user->email }} ({{ $po->user->phone }})</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-medium tabular-nums">Rp {{ number_format($po->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3.5">
                            <span class="block">{{ $po->bank_name }} &ndash; {{ $po->account_number }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">a/n {{ $po->account_holder }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block px-2 py-1 text-xs font-medium {{ $stClass }}">{{ $stText }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if($po->status === 'pending')
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <form action="{{ route('admin.payouts.approve', $po->id) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2"
                                          onsubmit="return confirm('Konfirmasi bahwa dana sudah ditransfer ke rekening MUA?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="file" name="proof_image" accept="image/*" required aria-label="Bukti transfer"
                                            class="w-40 cursor-pointer text-xs text-ink/60 file:mr-2 file:rounded-none file:border-0 file:bg-ink file:px-2.5 file:py-1.5 file:text-xs file:font-medium file:text-paper hover:file:bg-berry">
                                        <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap bg-ink px-3 py-1.5 text-xs font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-white">Konfirmasi kirim</button>
                                    </form>

                                    <form action="{{ route('admin.payouts.reject', $po->id) }}" method="POST"
                                          onsubmit="const r = prompt('Alasan penolakan pencairan:'); if(!r) return false; this.querySelector('input[name=admin_notes]').value = r; return true;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="admin_notes" value="">
                                        <button type="submit" class="whitespace-nowrap border border-berry/25 px-3 py-1.5 text-xs font-medium text-berry transition-colors hover:bg-blush focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/40">Tolak</button>
                                    </form>
                                </div>
                            @elseif($po->status === 'completed' && $po->proof_image)
                                <a href="{{ route('files.payout-proof', $po) }}" target="_blank" rel="noopener"
                                   class="text-ink/60 underline decoration-ink/25 underline-offset-4 hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                                    Lihat bukti transfer
                                </a>
                            @elseif($po->status === 'rejected')
                                <span class="text-xs text-ink/60">Alasan: {{ $po->admin_notes }}</span>
                            @else
                                <span class="text-ink/40">&ndash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-14 text-center text-ink/50">Belum ada pengajuan pencairan saldo dari mitra MUA.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
