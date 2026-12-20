@php
    $statusMap = [
        'verified' => ['Terverifikasi', 'bg-sage text-leaf'],
        'pending'  => ['Menunggu',      'bg-wheat text-wheat-ink'],
        'rejected' => ['Ditolak',       'bg-blush text-berry'],
    ];
@endphp

<section class="panel overflow-hidden">
    <div class="flex flex-wrap items-baseline justify-between gap-4 border-b border-ink/10 p-5 sm:p-6">
        <div>
            <h2 class="font-display text-xl font-normal tracking-tight sm:text-2xl">Verifikasi bukti transfer</h2>
            <p class="mt-1 text-sm leading-relaxed text-ink/60">Pastikan dana sudah masuk ke mutasi rekening platform sebelum disetujui.</p>
        </div>
        <span class="shrink-0 rounded-full border border-ink/10 bg-paper px-3 py-1 text-xs font-medium text-ink/55">{{ $payments->where('status', 'pending')->count() }} menunggu</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-ink/10 bg-paper text-xs text-ink/55">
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
                    @php [$stText, $stClass] = $statusMap[$pm->status] ?? [$pm->status, 'bg-ink/[0.06] text-ink/60']; @endphp
                    <tr class="align-top transition-colors hover:bg-paper/50">
                        <td class="whitespace-nowrap px-4 py-3.5 text-ink/55">{{ $pm->created_at->format('d M Y H:i') }} WIB</td>
                        <td class="px-4 py-3.5">
                            <span class="block font-medium">{{ $pm->user->name }}</span>
                            <span class="mt-0.5 block text-xs text-ink/55">MUA: {{ $pm->booking->mua->name }} ({{ $pm->booking->service->title }})</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block rounded-md px-2 py-0.5 text-xs font-medium capitalize {{ $pm->type === 'full' ? 'bg-sage text-leaf' : 'bg-wheat text-wheat-ink' }}">{{ $pm->type }}</span>
                            <span class="mt-1 block font-medium">Rp {{ number_format($pm->amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="block">{{ $pm->sender_name }}</span>
                            <span class="mt-0.5 block text-xs text-ink/55">Via {{ $pm->bank_name }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            @if($pm->proof_image)
                                <a href="{{ route('files.payment-proof', $pm) }}" target="_blank" rel="noopener" class="inline-block rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                                    <img src="{{ route('files.payment-proof', $pm) }}" alt="Bukti transfer {{ $pm->user->name }}" loading="lazy" class="size-12 rounded-lg border border-ink/10 object-cover" onerror="this.classList.add('hidden')">
                                    <span class="mt-1 block text-xs text-ink/60 underline decoration-ink/25 underline-offset-4">Lihat foto</span>
                                </a>
                            @else
                                <span class="text-xs text-ink/40">Tidak ada foto</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block rounded-md px-2 py-1 text-xs font-medium {{ $stClass }}">{{ $stText }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if($pm->status === 'pending')
                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('admin.payments.verify', $pm->id) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa dana transfer ini sudah valid dan masuk rekening?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-ink whitespace-nowrap px-3 py-1.5 text-xs">Setujui</button>
                                    </form>

                                    <form action="{{ route('admin.payments.reject', $pm->id) }}" method="POST"
                                          onsubmit="const reason = prompt('Masukkan alasan penolakan bukti transfer ini:'); if(!reason) return false; this.querySelector('input[name=admin_notes]').value = reason; return true;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="admin_notes" value="">
                                        <button type="submit" class="whitespace-nowrap rounded-lg border border-berry/25 px-3 py-1.5 text-xs font-medium text-berry transition-colors hover:bg-blush focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/40">Tolak</button>
                                    </form>
                                </div>
                            @elseif($pm->status === 'rejected' && $pm->admin_notes)
                                <span class="text-xs text-ink/55">Alasan: {{ $pm->admin_notes }}</span>
                            @else
                                <span class="text-ink/35">&ndash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-14 text-center text-ink/55">Belum ada transaksi pembayaran yang dikirimkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
