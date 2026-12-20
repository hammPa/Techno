@php
    $statusMap = [
        'completed' => ['Selesai',  'bg-sage text-leaf'],
        'pending'   => ['Menunggu', 'bg-wheat text-wheat-ink'],
        'rejected'  => ['Ditolak',  'bg-blush text-berry'],
    ];
@endphp

<section class="panel overflow-hidden">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink/10 p-5 sm:p-6">
        <div>
            <h2 class="font-display text-xl font-normal tracking-tight sm:text-2xl">Penarikan saldo mitra</h2>
            <p class="mt-1 text-sm leading-relaxed text-ink/60">Transfer dana ke rekening MUA, lalu unggah bukti transfer untuk menyelesaikan pencairan.</p>
        </div>
        <span class="shrink-0 rounded-full border border-ink/10 bg-paper px-3 py-1 text-xs font-medium text-ink/55">{{ $payouts->where('status', 'pending')->count() }} menunggu transfer</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 bg-paper text-xs text-ink/55">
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
                    @php [$stText, $stClass] = $statusMap[$po->status] ?? [$po->status, 'bg-ink/[0.06] text-ink/60']; @endphp
                    <tr class="align-top transition-colors hover:bg-paper/50">
                        <td class="whitespace-nowrap px-4 py-3.5 text-ink/55">{{ $po->created_at->format('d M Y H:i') }} WIB</td>
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $po->user->name }}</span>
                            <span class="mt-0.5 block text-xs text-ink/55">{{ $po->user->email }} ({{ $po->user->phone }})</span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-medium">Rp {{ number_format($po->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3.5">
                            <span class="block">{{ $po->bank_name }} &ndash; {{ $po->account_number }}</span>
                            <span class="mt-0.5 block text-xs text-ink/55">a/n {{ $po->account_holder }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block rounded-md px-2 py-1 text-xs font-medium {{ $stClass }}">{{ $stText }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if($po->status === 'pending')
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <form action="{{ route('admin.payouts.approve', $po->id) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2"
                                          onsubmit="return confirm('Konfirmasi bahwa dana sudah ditransfer ke rekening MUA?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="file" name="proof_image" accept="image/*" required aria-label="Bukti transfer"
                                            class="w-40 cursor-pointer text-xs text-ink/60 file:mr-2 file:rounded-md file:border-0 file:bg-ink file:px-2.5 file:py-1.5 file:text-xs file:font-medium file:text-paper hover:file:bg-berry">
                                        <button type="submit" class="btn-ink whitespace-nowrap px-3 py-1.5 text-xs">Konfirmasi kirim</button>
                                    </form>

                                    <form action="{{ route('admin.payouts.reject', $po->id) }}" method="POST"
                                          onsubmit="const r = prompt('Alasan penolakan pencairan:'); if(!r) return false; this.querySelector('input[name=admin_notes]').value = r; return true;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="admin_notes" value="">
                                        <button type="submit" class="whitespace-nowrap rounded-lg border border-berry/25 px-3 py-1.5 text-xs font-medium text-berry transition-colors hover:bg-blush focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/40">Tolak</button>
                                    </form>
                                </div>
                            @elseif($po->status === 'completed' && $po->proof_image)
                                <a href="{{ route('files.payout-proof', $po) }}" target="_blank" rel="noopener"
                                   class="rounded-sm text-ink/65 underline decoration-ink/25 underline-offset-4 hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                                    Lihat bukti transfer
                                </a>
                            @elseif($po->status === 'rejected')
                                <span class="text-xs text-ink/55">Alasan: {{ $po->admin_notes }}</span>
                            @else
                                <span class="text-ink/35">&ndash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-14 text-center text-ink/55">Belum ada pengajuan pencairan saldo dari mitra MUA.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
