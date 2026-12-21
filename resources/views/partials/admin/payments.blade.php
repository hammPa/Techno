@php
    $statusMap = [
        'verified' => ['Terverifikasi', 'bg-sage text-leaf'],
        'pending'  => ['Menunggu',      'bg-wheat text-wheat-ink'],
        'rejected' => ['Ditolak',       'bg-blush text-berry'],
    ];
@endphp

<section class="overflow-hidden border border-ink/15 bg-white">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink/15 p-5 sm:p-7">
        <div>
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Keuangan</span>
            <h2 class="mt-2 font-display text-[1.9rem] font-normal leading-tight tracking-[-0.025em] sm:text-[2.2rem]">Verifikasi bukti transfer</h2>
            <p class="mt-2 max-w-xl text-sm leading-6 text-ink/60">Pastikan dana sudah masuk ke mutasi rekening platform sebelum disetujui.</p>
        </div>
        <span class="shrink-0 border border-ink/15 bg-paper px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-ink/60">{{ $payments->where('status', 'pending')->count() }} menunggu</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 bg-paper text-[11px] uppercase tracking-[0.1em] text-ink/50">
                <tr>
                    <th scope="col" class="px-4 py-3 font-medium">Tanggal</th>
                    <th scope="col" class="px-4 py-3 font-medium">Klien &amp; MUA</th>
                    <th scope="col" class="px-4 py-3 font-medium">Tipe &amp; nominal</th>
                    <th scope="col" class="px-4 py-3 font-medium">Info pengirim</th>
                    <th scope="col" class="px-4 py-3 font-medium">Bukti transfer</th>
                    <th scope="col" class="px-4 py-3 font-medium">Status</th>
                    <th scope="col" class="px-4 py-3 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink/10">
                @forelse($payments as $pm)
                    @php [$stText, $stClass] = $statusMap[$pm->status] ?? [$pm->status, 'bg-ink/[0.06] text-ink/70']; @endphp
                    <tr class="align-top transition-colors hover:bg-paper/50">
                        <td class="whitespace-nowrap px-4 py-3.5 text-ink/60">{{ $pm->created_at->format('d M Y H:i') }} WIB</td>
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $pm->user->name }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">MUA: {{ $pm->booking->mua->name }} ({{ $pm->booking->service->title }})</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block px-2 py-0.5 text-xs font-medium capitalize {{ $pm->type === 'full' ? 'bg-sage text-leaf' : 'bg-wheat text-wheat-ink' }}">{{ $pm->type }}</span>
                            <span class="mt-1.5 block font-medium tabular-nums">Rp {{ number_format($pm->amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="block">{{ $pm->sender_name }}</span>
                            <span class="mt-0.5 block text-xs text-ink/50">Via {{ $pm->bank_name }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            @if($pm->proof_image)
                                <a href="{{ route('files.payment-proof', $pm) }}" target="_blank" rel="noopener" class="inline-block focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                                    <img src="{{ route('files.payment-proof', $pm) }}" alt="Bukti transfer {{ $pm->user->name }}" loading="lazy" class="size-12 border border-ink/10 object-cover" onerror="this.classList.add('hidden')">
                                    <span class="mt-1 block text-xs text-ink/60 underline decoration-ink/25 underline-offset-4">Lihat foto</span>
                                </a>
                            @else
                                <span class="text-xs text-ink/45">Tidak ada foto</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block px-2 py-1 text-xs font-medium {{ $stClass }}">{{ $stText }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if($pm->status === 'pending')
                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('admin.payments.verify', $pm->id) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa dana transfer ini sudah valid dan masuk rekening?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap bg-ink px-3 py-1.5 text-xs font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-white">Setujui</button>
                                    </form>

                                    <form action="{{ route('admin.payments.reject', $pm->id) }}" method="POST"
                                          onsubmit="const reason = prompt('Masukkan alasan penolakan bukti transfer ini:'); if(!reason) return false; this.querySelector('input[name=admin_notes]').value = reason; return true;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="admin_notes" value="">
                                        <button type="submit" class="whitespace-nowrap border border-berry/25 px-3 py-1.5 text-xs font-medium text-berry transition-colors hover:bg-blush focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/40">Tolak</button>
                                    </form>
                                </div>
                            @elseif($pm->status === 'rejected' && $pm->admin_notes)
                                <span class="text-xs text-ink/60">Alasan: {{ $pm->admin_notes }}</span>
                            @else
                                <span class="text-ink/40">&ndash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-14 text-center text-ink/50">Belum ada transaksi pembayaran yang dikirimkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
