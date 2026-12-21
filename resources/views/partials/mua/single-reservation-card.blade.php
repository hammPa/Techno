<div data-booking-status="{{ $bk->status }}" class="border border-ink/15 bg-paper p-5 sm:p-6">

    <!-- Jenis makeup + status job -->
    <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
        <span class="font-mono text-[11px] uppercase tracking-[0.12em] text-ink/40">#GM-{{ str_pad($bk->id, 5, '0', STR_PAD_LEFT) }}</span>
        <h3 class="font-display text-2xl font-normal leading-tight tracking-[-0.02em]">{{ $bk->service->title }}</h3>

        @if($bk->status === 'pending')
            <span class="bg-wheat px-2.5 py-1 text-xs font-medium text-wheat-ink">Permintaan baru</span>
        @elseif($bk->status === 'waiting_payment')
            <span class="bg-ink/[0.07] px-2.5 py-1 text-xs font-medium text-ink">Menunggu bayar klien</span>
        @elseif($bk->status === 'confirmed')
            <span class="bg-sage px-2.5 py-1 text-xs font-medium text-leaf">Jadwal fix, siap melayani</span>
        @elseif($bk->status === 'completed')
            <span class="bg-ink px-2.5 py-1 text-xs font-medium text-paper">Selesai, dana cair</span>
        @else
            <span class="border border-ink/15 px-2.5 py-1 text-xs font-medium text-ink/60">Dibatalkan</span>
        @endif
    </div>

    <a href="{{ route('bookings.show', $bk->id) }}"
        class="mt-2.5 inline-block text-xs font-medium text-ink/60 underline decoration-ink/25 underline-offset-4 transition-colors hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
        Lihat detail pesanan →
    </a>

    <!-- Data pesanan -->
    <dl class="mt-5 grid grid-cols-1 gap-x-6 gap-y-2.5 border-t border-ink/10 pt-4 text-sm sm:grid-cols-[9rem_1fr]">
        <dt class="text-[11px] uppercase tracking-[0.12em] text-ink/45">Klien</dt>
        <dd>
            <span class="font-medium">{{ $bk->client->name }}</span>
            @if($bk->client->phone)
                <span class="text-ink/45"> · WA</span>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $bk->client->phone) }}" target="_blank" rel="noopener"
                    class="underline decoration-ink/30 underline-offset-4 hover:decoration-ink">{{ $bk->client->phone }}</a>
            @endif
        </dd>

        <dt class="text-[11px] uppercase tracking-[0.12em] text-ink/45">Tanggal pemesanan</dt>
        <dd>{{ $bk->created_at->format('d-m-Y') }}</dd>

        <dt class="text-[11px] uppercase tracking-[0.12em] text-ink/45">Tanggal booking</dt>
        <dd>{{ \Carbon\Carbon::parse($bk->booking_date)->format('d-m-Y') }}, pukul {{ date('H:i', strtotime($bk->booking_time)) }} WIB</dd>

        <dt class="text-[11px] uppercase tracking-[0.12em] text-ink/45">Alamat</dt>
        <dd>{{ $bk->location_address }}</dd>

        @if($bk->notes)
            <dt class="text-[11px] uppercase tracking-[0.12em] text-ink/45">Catatan</dt>
            <dd class="italic text-ink/70">“{{ $bk->notes }}”</dd>
        @endif
    </dl>

    {{-- Alasan jika dibatalkan --}}
    @if($bk->status === 'cancelled' && $bk->cancellation_reason)
        <div class="mt-4 border-l-2 border-ink/40 bg-ink/[0.04] px-4 py-3 text-sm text-ink">
            <span class="font-medium">Alasan batal:</span> {{ $bk->cancellation_reason }}
        </div>
    @endif

    <!-- Total biaya + aksi -->
    <div class="mt-5 flex flex-col justify-between gap-4 border-t border-ink/10 pt-5 sm:flex-row sm:items-end">
        <div>
            <span class="block text-[11px] uppercase tracking-[0.14em] text-ink/45">Total biaya</span>
            <span class="mt-1.5 block font-display text-[1.8rem] leading-none tracking-[-0.025em]">Rp {{ number_format($bk->total_price, 0, ',', '.') }}</span>
            <span class="mt-2 block text-xs text-ink/50">Pembayaran: {{ strtolower(str_replace('_', ' ', $bk->payment_status)) }}</span>
        </div>

        {{-- Aksi MUA berdasarkan status --}}
        @if($bk->status === 'pending')
            <div class="flex flex-wrap items-center gap-2">
                <form action="{{ route('bookings.updateStatus', $bk->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="waiting_payment">
                    <button type="submit" class="inline-flex items-center justify-center bg-ink px-5 py-3 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
                        Terima jadwal
                    </button>
                </form>
                <button type="button" onclick="openCancelModal('{{ $bk->id }}')" class="inline-flex items-center justify-center border border-ink/25 bg-transparent px-4 py-2.5 text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
                    Tolak
                </button>
            </div>

        @elseif($bk->status === 'waiting_payment')
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-sm text-ink/60">Menunggu pembayaran klien</span>
                {{-- Jika klien tak kunjung bayar, MUA bisa membatalkan pesanan unpaid --}}
                @if($bk->payment_status === 'unpaid')
                    <button type="button" onclick="openCancelModal('{{ $bk->id }}')" class="inline-flex items-center justify-center border border-ink/25 bg-transparent px-4 py-2.5 text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
                        Batalkan
                    </button>
                @endif
            </div>

        @elseif($bk->status === 'confirmed')
            @if($bk->payment_status === 'fully_paid')
                {{-- Validasi kode 4 digit dari klien --}}
                <form action="{{ route('bookings.complete', $bk->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                    @csrf
                    <label for="completion-code-{{ $bk->id }}" class="sr-only">Kode 4 digit dari klien</label>
                    <input id="completion-code-{{ $bk->id }}" type="text" name="completion_code" maxlength="4" inputmode="numeric" placeholder="Kode 4 digit" required
                        class="w-32 border border-ink/15 bg-white px-3 py-2.5 text-center text-sm font-semibold tabular-nums tracking-[0.3em] text-ink transition-colors placeholder:font-sans placeholder:font-normal placeholder:tracking-normal placeholder:text-ink/40 focus:border-ink focus:outline-none focus:ring-0">
                    <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap bg-ink px-5 py-3 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
                        Selesaikan job
                    </button>
                </form>
            @else
                <p class="text-sm text-ink/60">Menunggu klien melunasi sisa pembayaran sebelum job dapat diselesaikan.</p>
            @endif

        @elseif($bk->status === 'completed')
            <span class="text-sm font-medium text-leaf">Job selesai dan terverifikasi</span>
        @endif
    </div>
</div>
