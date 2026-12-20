<div data-booking-status="{{ $bk->status }}" class="rounded-xl border border-ink/10 bg-paper p-5 sm:p-6">

    <!-- Jenis makeup + status job -->
    <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
        <h3 class="font-display text-xl font-normal leading-tight tracking-tight">{{ $bk->service->title }}</h3>

        @if($bk->status === 'pending')
            <span class="rounded-md bg-wheat px-2.5 py-1 text-xs font-medium text-wheat-ink">Permintaan baru</span>
        @elseif($bk->status === 'waiting_payment')
            <span class="rounded-md bg-ink/[0.07] px-2.5 py-1 text-xs font-medium text-ink">Menunggu bayar klien</span>
        @elseif($bk->status === 'confirmed')
            <span class="rounded-md bg-sage px-2.5 py-1 text-xs font-medium text-leaf">Jadwal fix, siap melayani</span>
        @elseif($bk->status === 'completed')
            <span class="rounded-md bg-ink px-2.5 py-1 text-xs font-medium text-paper">Selesai, dana cair</span>
        @else
            <span class="rounded-md border border-ink/15 px-2.5 py-1 text-xs font-medium text-ink/70">Dibatalkan</span>
        @endif
    </div>

    <a href="{{ route('bookings.show', $bk->id) }}"
        class="mt-2.5 inline-block rounded-sm text-xs font-medium text-ink/70 underline decoration-ink/25 underline-offset-4 transition-colors hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
        Lihat detail pesanan
    </a>

    <!-- Data pesanan -->
    <dl class="mt-5 grid grid-cols-1 gap-x-6 gap-y-2 text-sm sm:grid-cols-[auto_1fr]">
        <dt class="text-ink/65">Klien</dt>
        <dd>
            <span class="font-medium">{{ $bk->client->name }}</span>
            @if($bk->client->phone)
                <span class="text-ink/65"> · WA</span>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $bk->client->phone) }}" target="_blank" rel="noopener"
                    class="underline decoration-ink/30 underline-offset-4 hover:decoration-ink">{{ $bk->client->phone }}</a>
            @endif
        </dd>

        <dt class="text-ink/65">Tanggal pemesanan</dt>
        <dd>{{ $bk->created_at->format('d-m-Y') }}</dd>

        <dt class="text-ink/65">Tanggal booking</dt>
        <dd>{{ \Carbon\Carbon::parse($bk->booking_date)->format('d-m-Y') }}, pukul {{ date('H:i', strtotime($bk->booking_time)) }} WIB</dd>

        <dt class="text-ink/65">Alamat</dt>
        <dd>{{ $bk->location_address }}</dd>

        @if($bk->notes)
            <dt class="text-ink/65">Catatan</dt>
            <dd class="text-ink/75 italic">“{{ $bk->notes }}”</dd>
        @endif
    </dl>

    {{-- Alasan jika dibatalkan --}}
    @if($bk->status === 'cancelled' && $bk->cancellation_reason)
        <div class="mt-4 rounded-r-lg border-l-2 border-ink/40 bg-ink/[0.05] px-4 py-3 text-sm text-ink">
            <span class="font-medium">Alasan batal:</span> {{ $bk->cancellation_reason }}
        </div>
    @endif

    <!-- Total biaya + aksi -->
    <div class="mt-5 flex flex-col justify-between gap-4 border-t border-ink/10 pt-5 sm:flex-row sm:items-end">
        <div>
            <span class="block text-xs text-ink/65">Total biaya</span>
            <span class="mt-1 block font-display text-2xl leading-none tracking-tight">Rp {{ number_format($bk->total_price, 0, ',', '.') }}</span>
            <span class="mt-1.5 block text-xs text-ink/65">Pembayaran: {{ strtolower(str_replace('_', ' ', $bk->payment_status)) }}</span>
        </div>

        {{-- Aksi MUA berdasarkan status --}}
        @if($bk->status === 'pending')
            <div class="flex items-center gap-2">
                <form action="{{ route('bookings.updateStatus', $bk->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="waiting_payment">
                    <button type="submit" class="btn-ink">
                        Terima jadwal
                    </button>
                </form>
                <button type="button" onclick="openCancelModal('{{ $bk->id }}')" class="btn-outline">
                    Tolak
                </button>
            </div>

        @elseif($bk->status === 'waiting_payment')
            <div class="flex items-center gap-3">
                <span class="text-sm text-ink/70">Menunggu pembayaran klien</span>
                {{-- Jika klien tak kunjung bayar, MUA bisa membatalkan pesanan unpaid --}}
                @if($bk->payment_status === 'unpaid')
                    <button type="button" onclick="openCancelModal('{{ $bk->id }}')" class="btn-outline">
                        Batalkan
                    </button>
                @endif
            </div>

        @elseif($bk->status === 'confirmed')
            @if($bk->payment_status === 'fully_paid')
                {{-- Validasi kode 4 digit dari klien --}}
                <form action="{{ route('bookings.complete', $bk->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <label for="completion-code-{{ $bk->id }}" class="sr-only">Kode 4 digit dari klien</label>
                    <input id="completion-code-{{ $bk->id }}" type="text" name="completion_code" maxlength="4" inputmode="numeric" placeholder="Kode 4 digit" required
                        class="w-32 rounded-lg border border-ink/15 bg-white px-3 py-2.5 text-center text-sm font-semibold tabular-nums tracking-[0.3em] text-ink transition-colors placeholder:font-sans placeholder:font-normal placeholder:tracking-normal placeholder:text-ink/65 focus:border-ink/55 focus:outline-none focus:ring-4 focus:ring-berry/10">
                    <button type="submit" class="btn-ink whitespace-nowrap">
                        Selesaikan job
                    </button>
                </form>
            @else
                <p class="text-sm text-ink/70">Menunggu klien melunasi sisa pembayaran sebelum job dapat diselesaikan.</p>
            @endif

        @elseif($bk->status === 'completed')
            <span class="text-sm font-medium text-leaf">Job selesai dan terverifikasi</span>
        @endif
    </div>
</div>
