<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Reservasi #{{ $booking->id }} - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased print:bg-white">
    {{-- Bilah atas --}}
    <header class="sticky top-0 z-30 border-b border-paper/10 bg-ink px-4 text-paper sm:px-6 lg:px-10 print:hidden">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4">
            <div class="flex items-baseline gap-3">
                <a href="{{ route('home') }}" class="font-display text-2xl font-medium leading-none tracking-[-0.03em] text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/50">TemuMUA</a>
                <span class="border border-paper/25 px-2 py-0.5 text-[10px] font-medium uppercase tracking-[0.18em] text-paper/60">Detail reservasi</span>
            </div>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 text-[13px] text-paper/60 transition-colors hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/50">
                <span aria-hidden="true">←</span> Kembali ke dashboard
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 lg:px-10 lg:py-12 print:p-0">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <span class="text-[11px] font-medium uppercase tracking-[0.16em] tabular-nums text-ink/50">Invoice #GM-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
            <button type="button" onclick="window.print()"
                class="inline-flex items-center justify-center gap-2 border border-ink/25 bg-transparent px-3.5 py-2 text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40 focus-visible:ring-offset-2 focus-visible:ring-offset-paper print:hidden">
                Cetak
            </button>
        </div>

        {{-- Pesan --}}
        @if(session('success'))
            <div role="status" class="border-l-2 border-leaf bg-sage px-4 py-3 text-sm text-leaf">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div role="alert" class="border-l-2 border-berry bg-blush px-4 py-3 text-sm text-berry">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Header + tracker status --}}
        <header class="border border-ink/15 bg-white p-6 sm:p-9">
            <div class="flex flex-col justify-between gap-5 border-b border-ink/15 pb-7 sm:flex-row sm:items-start">
                <div class="min-w-0">
                    <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Detail reservasi makeup</span>
                    <h1 class="mt-2 font-display text-[2.4rem] font-normal leading-[1.0] tracking-[-0.03em] lg:text-5xl">{{ $booking->service->title }}</h1>
                    <p class="mt-3 text-sm text-ink/55">Dipesan pada {{ $booking->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>
                <div class="shrink-0">
                    @if($booking->status === 'pending')
                        <span class="inline-block bg-wheat px-3 py-1.5 text-sm font-medium text-wheat-ink">Menunggu konfirmasi MUA</span>
                    @elseif($booking->status === 'waiting_payment')
                        <span class="inline-block bg-ink/[0.07] px-3 py-1.5 text-sm font-medium text-ink">Menunggu pembayaran</span>
                    @elseif($booking->status === 'confirmed')
                        <span class="inline-block bg-sage px-3 py-1.5 text-sm font-medium text-leaf">Jadwal fix, siap melayani</span>
                    @elseif($booking->status === 'completed')
                        <span class="inline-block bg-ink px-3 py-1.5 text-sm font-medium text-paper">Pesanan selesai</span>
                    @else
                        <span class="inline-block border border-ink/15 px-3 py-1.5 text-sm font-medium text-ink/60">Dibatalkan</span>
                    @endif
                </div>
            </div>

            {{-- Tracker langkah --}}
            @if($booking->status !== 'cancelled')
                @php
                    $stepIndex = match($booking->status) {
                        'pending' => 1,
                        'waiting_payment' => 2,
                        'confirmed' => 3,
                        'completed' => 4,
                        default => 1
                    };
                    $steps = ['Pemesanan', 'Pembayaran', 'Jadwal siap', 'Penyelesaian'];
                @endphp
                <ol class="grid grid-cols-4 gap-1 pt-7" aria-label="Tahapan reservasi">
                    @foreach($steps as $i => $label)
                        @php $n = $i + 1; @endphp
                        <li class="relative text-center" @if($n === $stepIndex) aria-current="step" @endif>
                            @if($n < count($steps))
                                <span class="absolute left-1/2 top-4 h-px w-full {{ $stepIndex > $n ? 'bg-ink' : 'bg-ink/15' }}" aria-hidden="true"></span>
                            @endif
                            <span class="relative z-10 mx-auto flex size-8 items-center justify-center text-xs font-medium tabular-nums {{ $stepIndex >= $n ? 'bg-ink text-paper' : 'bg-mist text-ink/50' }}">{{ $n }}</span>
                            <span class="mt-2 block text-[11px] sm:text-xs {{ $stepIndex >= $n ? 'font-medium text-ink' : 'text-ink/45' }}">{{ $label }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </header>

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[1fr_22rem]">

            {{-- Kolom kiri: agenda, kontak, riwayat pembayaran --}}
            <div class="min-w-0 space-y-8">

                {{-- Jadwal & lokasi --}}
                <section class="border border-ink/15 bg-white p-6 sm:p-8">
                    <div class="mb-6 flex items-baseline gap-3 border-b border-ink/15 pb-4">
                        <span class="font-display text-sm text-berry" aria-hidden="true">01</span>
                        <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Jadwal &amp; lokasi acara</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-px border border-ink/10 bg-ink/10 sm:grid-cols-2">
                        <div class="bg-paper p-4 sm:p-5">
                            <span class="block text-[10px] font-medium uppercase tracking-[0.14em] text-ink/45">Hari &amp; tanggal</span>
                            <span class="mt-2 block text-base font-medium">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="bg-paper p-4 sm:p-5">
                            <span class="block text-[10px] font-medium uppercase tracking-[0.14em] text-ink/45">Waktu sesi makeup</span>
                            <span class="mt-2 block text-base font-medium">Pukul {{ date('H:i', strtotime($booking->booking_time)) }} WIB</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <span class="block text-[10px] font-medium uppercase tracking-[0.14em] text-ink/45">Alamat lengkap</span>
                        <p class="mt-2 text-sm leading-6">{{ $booking->location_address }}</p>
                    </div>

                    @if($booking->notes)
                        <div class="mt-6 border-l-2 border-ink/40 bg-ink/[0.04] px-4 py-3 text-sm">
                            <span class="font-medium">Catatan pemesan:</span> <span class="italic text-ink/70">“{{ $booking->notes }}”</span>
                        </div>
                    @endif
                </section>

                {{-- Pihak terkait --}}
                <section class="border border-ink/15 bg-white p-6 sm:p-8">
                    <div class="mb-6 flex items-baseline gap-3 border-b border-ink/15 pb-4">
                        <span class="font-display text-sm text-berry" aria-hidden="true">02</span>
                        <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Kontak pihak terkait</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="border border-ink/15 bg-paper p-5 text-sm">
                            <span class="block text-[10px] font-medium uppercase tracking-[0.14em] text-ink/45">Klien (pemesan)</span>
                            <p class="mt-2 text-base font-medium">{{ $booking->client->name }}</p>
                            <p class="mt-1 break-all text-ink/55">{{ $booking->client->email }}</p>
                            @if($booking->client->phone)
                                <p class="mt-2 text-ink/55">
                                    WhatsApp:
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->client->phone) }}" target="_blank" rel="noopener"
                                        class="font-medium text-ink underline decoration-ink/25 underline-offset-4 hover:decoration-ink">{{ $booking->client->phone }}</a>
                                </p>
                            @endif
                        </div>

                        <div class="border border-ink/15 bg-paper p-5 text-sm">
                            <span class="block text-[10px] font-medium uppercase tracking-[0.14em] text-ink/45">Partner MUA</span>
                            <p class="mt-2 text-base font-medium">{{ $booking->mua->muaProfile->studio_name ?? $booking->mua->name }}</p>
                            <p class="mt-1 text-ink/55">Area: {{ $booking->mua->muaProfile->city ?? '-' }}</p>
                            @if($booking->mua->phone)
                                <p class="mt-2 text-ink/55">
                                    WhatsApp:
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->mua->phone) }}" target="_blank" rel="noopener"
                                        class="font-medium text-ink underline decoration-ink/25 underline-offset-4 hover:decoration-ink">{{ $booking->mua->phone }}</a>
                                </p>
                            @endif
                        </div>
                    </div>
                </section>

                {{-- Riwayat pembayaran --}}
                <section class="border border-ink/15 bg-white p-6 sm:p-8">
                    <div class="mb-2 flex items-baseline gap-3 border-b border-ink/15 pb-4">
                        <span class="font-display text-sm text-berry" aria-hidden="true">03</span>
                        <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Riwayat transfer pembayaran</h2>
                    </div>

                    <div>
                        @forelse($booking->payments as $payment)
                            <div class="flex items-start justify-between gap-4 border-b border-ink/15 py-5 last:border-b-0 last:pb-0">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @php
                                            $paymentTypeLabel = $payment->type === 'dp' ? 'DP 50%' : 'Pembayaran';
                                        @endphp
                                        <span class="text-sm font-medium">{{ $paymentTypeLabel }} ({{ $payment->bank_name }})</span>
                                        @if($payment->status === 'verified')
                                            <span class="bg-sage px-2 py-0.5 text-[11px] font-medium text-leaf">Terverifikasi</span>
                                        @elseif($payment->status === 'pending')
                                            <span class="bg-wheat px-2 py-0.5 text-[11px] font-medium text-wheat-ink">Menunggu verifikasi</span>
                                        @else
                                            <span class="bg-blush px-2 py-0.5 text-[11px] font-medium text-berry">Ditolak</span>
                                        @endif
                                    </div>
                                    <p class="mt-1.5 text-xs text-ink/50">a.n. {{ $payment->sender_name }} &middot; {{ $payment->created_at->format('d-m-Y H:i') }}</p>
                                    @if($payment->status === 'rejected' && $payment->admin_notes)
                                        <p class="mt-1 text-xs italic text-berry">Alasan: “{{ $payment->admin_notes }}”</p>
                                    @endif
                                    @if($payment->proof_image && auth()->user()->role !== 'mua')
                                        <a href="{{ route('files.payment-proof', $payment) }}" target="_blank" rel="noopener"
                                           class="mt-2 inline-block text-xs text-ink/60 underline decoration-ink/25 underline-offset-4 hover:text-ink">Lihat bukti transfer</a>
                                    @endif
                                </div>
                                <span class="shrink-0 font-display text-lg leading-none tabular-nums">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                            </div>
                        @empty
                            <p class="py-8 text-center text-sm text-ink/50">Belum ada catatan transaksi pembayaran.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- Kolom kanan: tagihan + panel tindakan --}}
            <div class="space-y-8 lg:sticky lg:top-24">

                {{-- Rincian tagihan --}}
                <section class="border border-ink/15 bg-white p-6">
                    <div class="mb-5 border-b border-ink/15 pb-4">
                        <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Ringkasan biaya</span>
                        <h2 class="mt-1.5 font-display text-2xl font-normal tracking-[-0.02em]">Rincian pembayaran</h2>
                    </div>
                    @php
                        $totalVerifiedPaid = $booking->payments->where('status', 'verified')->sum('amount');
                        $remainingBill = max(0, $booking->total_price - $totalVerifiedPaid);
                    @endphp
                    <dl class="space-y-2.5 border-b border-ink/15 pb-4 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-ink/55">Harga layanan</dt>
                            <dd class="font-medium tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-ink/55">Total masuk / diverifikasi</dt>
                            <dd class="font-medium tabular-nums text-leaf">- Rp {{ number_format($totalVerifiedPaid, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-ink/55">Status bayar</dt>
                            <dd class="font-medium capitalize">{{ str_replace('_', ' ', $booking->payment_status) }}</dd>
                        </div>
                    </dl>
                    <div class="flex items-end justify-between gap-3 pt-5">
                        <span class="text-sm font-medium">Sisa tagihan</span>
                        <span class="font-display text-[1.9rem] leading-none tracking-[-0.02em] tabular-nums">Rp {{ number_format($remainingBill, 0, ',', '.') }}</span>
                    </div>
                </section>

                {{-- Panel tindakan (semua aksi MUA dan klien ada di sini, tanpa partial tambahan) --}}
                @php
                    $isMua = auth()->user()->role === 'mua';
                    $isAdmin = auth()->user()->role === 'admin';

                    // Aksi MUA: hanya status yang punya tindakan
                    $muaPanel = in_array($booking->status, ['pending', 'waiting_payment', 'confirmed', 'completed']) ? $booking->status : null;

                    // Aksi klien
                    $lastRejectedPayment = $booking->payments->where('status', 'rejected')->sortByDesc('created_at')->first();
                    $showRejected = $lastRejectedPayment
                        && in_array($booking->status, ['waiting_payment', 'confirmed'])
                        && $booking->payment_status !== 'fully_paid';

                    $clientPanel = null;
                    if ($booking->status === 'confirmed' && ($booking->payment_status === 'fully_paid' || $booking->completion_code)) {
                        $clientPanel = 'code';
                    } elseif ($booking->status === 'confirmed' && $booking->payment_status === 'dp_paid') {
                        $clientPanel = $remainingBill > 0 ? 'remaining' : null;
                    } elseif ($booking->status === 'waiting_payment' && $booking->payment_status === 'unpaid') {
                        $clientPanel = $booking->isPayable() ? 'initial' : 'expired';
                    } elseif ($booking->payment_status === 'waiting_verification') {
                        $clientPanel = 'verifying';
                    } elseif ($booking->status === 'completed') {
                        $clientPanel = 'completed';
                    }

                    $canClientCancel = !$isMua && !$isAdmin
                        && in_array($booking->status, ['pending', 'waiting_payment'])
                        && $booking->payment_status === 'unpaid';

                    $hasAction = $isMua
                        ? $muaPanel !== null
                        : ($isAdmin ? true : ($showRejected || $clientPanel !== null || $canClientCancel));
                @endphp

                <section class="border border-ink/15 bg-white p-6 print:hidden">
                    <div class="mb-5 border-b border-ink/15 pb-4">
                        <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Langkah berikutnya</span>
                        <h2 class="mt-1.5 font-display text-2xl font-normal tracking-[-0.02em]">Panel tindakan</h2>
                    </div>

                    <div class="space-y-4">
                        @if($isMua)

                            {{-- ===================== AKSI MUA ===================== --}}
                            @if($muaPanel === 'pending')
                                <div class="flex flex-wrap items-center gap-2">
                                    <form action="{{ route('bookings.updateStatus', $booking->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="waiting_payment">
                                        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-ink px-5 py-3 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper disabled:cursor-not-allowed disabled:opacity-40">Terima jadwal</button>
                                    </form>
                                    <button type="button" onclick="openCancelModal('{{ $booking->id }}')" class="inline-flex items-center justify-center gap-2 border border-ink/25 bg-transparent px-4 py-2.5 text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">Tolak</button>
                                </div>

                            @elseif($muaPanel === 'waiting_payment')
                                <p class="text-sm text-ink/55">Menunggu pembayaran klien.</p>
                                {{-- Jika klien tak kunjung bayar, MUA bisa membatalkan pesanan unpaid --}}
                                @if($booking->payment_status === 'unpaid')
                                    <button type="button" onclick="openCancelModal('{{ $booking->id }}')" class="inline-flex items-center justify-center gap-2 border border-ink/25 bg-transparent px-4 py-2.5 text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">Batalkan</button>
                                @endif

                            @elseif($muaPanel === 'confirmed')
                                @if($booking->payment_status === 'fully_paid')
                                    {{-- Validasi kode 4 digit dari klien --}}
                                    <form action="{{ route('bookings.complete', $booking->id) }}" method="POST" class="space-y-3">
                                        @csrf
                                        <div>
                                            <label for="completion-code" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Kode 4 digit dari klien</label>
                                            <input id="completion-code" type="text" name="completion_code" maxlength="4" inputmode="numeric" placeholder="0000" required
                                                class="w-full border border-ink/20 bg-white px-3.5 py-2.5 text-center font-mono text-lg font-semibold tracking-[0.4em] text-ink placeholder:font-sans placeholder:font-normal placeholder:tracking-normal placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
                                        </div>
                                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 bg-ink px-5 py-3 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper disabled:cursor-not-allowed disabled:opacity-40">Selesaikan job</button>
                                    </form>
                                @else
                                    <p class="text-sm text-ink/55">Menunggu klien melunasi sisa pembayaran. Kode penyelesaian baru bisa dipakai setelah tagihan lunas.</p>
                                @endif

                            @elseif($muaPanel === 'completed')
                                <p class="text-sm font-medium text-leaf">Job selesai dan terverifikasi.</p>
                            @endif

                        @elseif($isAdmin)

                            {{-- ===================== RINGKASAN ADMIN (READ-ONLY) ===================== --}}
                            <div class="space-y-3 text-sm">
                                <div class="border-l-2 border-wheat-ink/50 bg-wheat/50 px-4 py-3 text-xs leading-relaxed text-wheat-ink">
                                    Mode baca-saja admin. Verifikasi pembayaran dan pencairan dilakukan dari dashboard admin.
                                </div>
                                <dl class="space-y-2 border-t border-ink/15 pt-3">
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-ink/55">Status booking</dt>
                                        <dd class="font-medium capitalize">{{ str_replace('_', ' ', $booking->status) }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-ink/55">Status pembayaran</dt>
                                        <dd class="font-medium capitalize">{{ str_replace('_', ' ', $booking->payment_status) }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-ink/55">Total tagihan</dt>
                                        <dd class="font-medium tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-ink/55">Sudah terverifikasi</dt>
                                        <dd class="font-medium tabular-nums text-leaf">Rp {{ number_format($totalVerifiedPaid, 0, ',', '.') }}</dd>
                                    </div>
                                    @if($booking->status === 'completed')
                                        @php
                                            $adminCommissionRate = $booking->commission_rate ?? config('commission.default_rate', 5);
                                            $adminPlatformFee = $booking->platform_fee ?? round($booking->total_price * $adminCommissionRate / 100, 2);
                                            $adminMuaEarning = $booking->mua_earning ?? round($booking->total_price - $adminPlatformFee, 2);
                                        @endphp
                                        <div class="flex justify-between gap-3 border-t border-ink/15 pt-2">
                                            <dt class="text-ink/55">Komisi platform ({{ rtrim(rtrim(number_format($adminCommissionRate, 2, ',', '.'), '0'), ',') }}%)</dt>
                                            <dd class="font-medium tabular-nums">Rp {{ number_format($adminPlatformFee, 0, ',', '.') }}</dd>
                                        </div>
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-ink/55">Pendapatan bersih MUA</dt>
                                            <dd class="font-medium tabular-nums">Rp {{ number_format($adminMuaEarning, 0, ',', '.') }}</dd>
                                        </div>
                                    @endif
                                </dl>
                                <a href="{{ route('dashboard', ['tab' => 'bookings']) }}" class="inline-flex w-full items-center justify-center gap-2 border border-ink/25 bg-transparent px-4 py-2.5 text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">Kembali ke monitoring booking</a>
                            </div>

                        @else

                            {{-- ===================== AKSI KLIEN ===================== --}}
                            @if($showRejected)
                                <div class="border-l-2 border-berry bg-blush px-4 py-3.5 text-sm">
                                    <strong class="block font-medium">Bukti transfer sebelumnya ditolak admin</strong>
                                    <p class="mt-1 italic text-ink/70">“{{ $lastRejectedPayment->admin_notes }}”</p>
                                    <p class="mt-1.5 text-xs leading-relaxed text-ink/60">Silakan cek rekening dan kirimkan kembali bukti transfer yang valid melalui form di bawah ini.</p>
                                </div>
                            @endif

                            @if($clientPanel === 'code')
                                {{-- Kode penyelesaian --}}
                                <div class="bg-ink p-5 text-paper">
                                    <h3 class="font-display text-xl font-normal tracking-[-0.02em]">Kode penyelesaian</h3>
                                    <p class="mt-2 text-sm leading-6 text-paper/60">
                                        Tagihan telah lunas. Berikan kode 4 digit ini ke MUA <strong class="font-semibold text-paper">hanya setelah sesi makeup selesai</strong>.
                                    </p>
                                    <div class="mt-4 bg-paper px-5 py-3.5 text-center text-ink">
                                        <span class="block pl-[0.3em] font-mono text-3xl font-semibold tracking-[0.3em]">{{ $booking->completion_code }}</span>
                                    </div>
                                </div>

                            @elseif($clientPanel === 'remaining')
                                {{-- Pelunasan setelah DP --}}
                                <div>
                                    <h3 class="font-display text-lg font-normal tracking-[-0.02em]">DP telah diverifikasi</h3>
                                    <p class="mt-1 text-sm leading-6 text-ink/55">Transfer sisa pelunasan sebesar <strong class="font-semibold text-ink">Rp {{ number_format($remainingBill, 0, ',', '.') }}</strong> agar kode penyelesaian terbit.</p>
                                </div>
                                @if($booking->payment_deadline)
                                    <div class="flex flex-col justify-between gap-2 border border-ink/15 bg-paper px-4 py-3 text-sm sm:flex-row sm:items-center">
                                        <div>
                                            <span class="block text-[10px] font-medium uppercase tracking-[0.14em] text-ink/45">Batas waktu pelunasan</span>
                                            <span class="mt-1 block text-sm font-medium">{{ $booking->payment_deadline->translatedFormat('d M Y, H:i') }} WIB</span>
                                        </div>
                                        @if($booking->isRemainingPaymentOverdue())
                                            <p class="max-w-xs text-xs leading-relaxed text-berry">
                                                Batas waktu pelunasan sudah lewat. Booking tetap aktif; segera unggah bukti atau hubungi admin.
                                            </p>
                                        @else
                                            <div class="sm:text-right">
                                                <span class="block text-[10px] font-medium uppercase tracking-[0.14em] text-ink/45">Sisa waktu</span>
                                                <span class="mt-1 block text-sm font-medium">{{ $booking->payment_deadline->diffForHumans() }}</span>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                <form action="{{ route('payments.store', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4"
                                    onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerText = 'Mengunggah...';">
                                    @csrf
                                    <input type="hidden" name="type" value="full">
                                    <input type="hidden" name="amount" value="{{ $remainingBill }}">

                                    <div>
                                        <label for="rem-bank" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Bank / e-wallet pengirim</label>
                                        <input id="rem-bank" type="text" name="bank_name" placeholder="Misal: BCA, Mandiri, DANA" required class="w-full border border-ink/20 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
                                    </div>
                                    <div>
                                        <label for="rem-sender" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Nama pemilik rekening pengirim</label>
                                        <input id="rem-sender" type="text" name="sender_name" placeholder="Nama di bukti transfer" required class="w-full border border-ink/20 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
                                    </div>
                                    <div>
                                        <label for="rem-proof" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Upload bukti screenshot pelunasan</label>
                                        <input id="rem-proof" type="file" name="proof_image" accept="image/*" required class="block w-full cursor-pointer text-sm text-ink/60 file:mr-3 file:rounded-none file:border-0 file:bg-ink file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-paper hover:file:bg-berry">
                                    </div>
                                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 bg-ink px-5 py-3 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper disabled:cursor-not-allowed disabled:opacity-40">Kirim bukti pelunasan</button>
                                </form>

                            @elseif($clientPanel === 'initial')
                                {{-- Pembayaran awal: batas waktu, rekening, form --}}
                                @if($booking->payment_deadline)
                                    <div class="flex items-center justify-between gap-3 bg-ink px-4 py-3.5 text-paper">
                                        <div>
                                            <span class="block text-[10px] uppercase tracking-[0.14em] text-paper/45">Batas waktu pembayaran</span>
                                            <span class="mt-0.5 block text-sm font-medium">{{ $booking->payment_deadline->translatedFormat('d M Y, H:i') }} WIB</span>
                                        </div>
                                        <div class="text-right">
                                            <span class="block text-[10px] uppercase tracking-[0.14em] text-paper/45">Sisa waktu</span>
                                            <span class="mt-0.5 block text-sm font-medium">{{ $booking->payment_deadline->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                @endif

                                <div class="border border-ink/15 bg-paper p-4">
                                    <h3 class="text-sm font-medium">Rekening resmi platform TemuMUA</h3>
                                    <ul class="mt-2 space-y-1 text-sm text-ink/60">
                                        @foreach($bankAccounts as $account)
                                            <li><strong class="font-medium text-ink">{{ $account['bank'] ?? '-' }}:</strong> {{ $account['account'] ?? '-' }} (a/n {{ $account['holder'] ?? '-' }})</li>
                                        @endforeach
                                    </ul>
                                    <p class="mt-2 text-xs leading-relaxed text-ink/50">Pilih bayar lunas (full) atau DP 50% untuk booking jadwal.</p>
                                </div>

                                <form action="{{ route('payments.store', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4"
                                    onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerText = 'Mengunggah...';">
                                    @csrf
                                    <div>
                                        <label for="pay-type" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Jenis pembayaran</label>
                                        <select id="pay-type" name="type" required class="w-full border border-ink/20 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0"
                                            onchange="const amount = document.getElementById('pay-amount'); if (amount) amount.value = this.options[this.selectedIndex].dataset.amount;">
                                            <option value="full" data-amount="{{ (float) round($booking->total_price, 2) }}">Lunas (full) - Rp {{ number_format($booking->total_price, 0, ',', '.') }}</option>
                                            <option value="dp" data-amount="{{ (float) round($booking->total_price * 0.5, 2) }}">DP 50% - Rp {{ number_format($booking->total_price * 0.5, 0, ',', '.') }}</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="pay-bank" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Metode / bank</label>
                                        <input id="pay-bank" type="text" name="bank_name" placeholder="Misal: BCA, Mandiri, DANA" required class="w-full border border-ink/20 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
                                    </div>
                                    <div>
                                        <label for="pay-sender" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Nama pemilik rekening</label>
                                        <input id="pay-sender" type="text" name="sender_name" placeholder="Nama di bukti transfer" required class="w-full border border-ink/20 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
                                    </div>
                                    <div>
                                        <label for="pay-amount" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Nominal ditransfer (Rp)</label>
                                        <input id="pay-amount" type="number" name="amount" value="{{ (float) round($booking->total_price, 2) }}" readonly class="w-full cursor-not-allowed border border-ink/15 bg-mist px-3.5 py-2.5 text-sm text-ink/65 placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
                                        <p class="mt-1 text-xs text-ink/50">Nominal menyesuaikan jenis pembayaran dan tidak dapat diubah manual.</p>
                                    </div>
                                    <div>
                                        <label for="pay-proof" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Upload bukti screenshot</label>
                                        <input id="pay-proof" type="file" name="proof_image" accept="image/*" required class="block w-full cursor-pointer text-sm text-ink/60 file:mr-3 file:rounded-none file:border-0 file:bg-ink file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-paper hover:file:bg-berry">
                                    </div>
                                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 bg-ink px-5 py-3 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper disabled:cursor-not-allowed disabled:opacity-40">Kirim bukti pembayaran</button>
                                </form>

                            @elseif($clientPanel === 'expired')
                                <div class="border-l-2 border-berry bg-blush px-4 py-3.5 text-sm text-berry">
                                    <h3 class="font-medium">Batas waktu pembayaran telah lewat</h3>
                                    <p class="mt-0.5 text-xs leading-relaxed">Booking ini tidak dapat dibayar lagi. Silakan batalkan booking lalu ajukan jadwal baru, atau hubungi admin jika Anda sudah melakukan transfer sebelum batas waktu.</p>
                                </div>

                            @elseif($clientPanel === 'verifying')
                                <div class="border-l-2 border-wheat-ink/50 bg-wheat/60 px-4 py-3.5 text-sm text-wheat-ink">
                                    <h3 class="font-medium">Bukti transfer sedang diverifikasi</h3>
                                    <p class="mt-0.5 text-xs leading-relaxed">Admin TemuMUA sedang memeriksa mutasi pembayaran Anda. Status akan diperbarui segera setelah diverifikasi. Batas waktu pembayaran tidak berlaku selama bukti sedang ditinjau.</p>
                                </div>

                            @elseif($clientPanel === 'completed')
                                <p class="text-sm leading-6">Layanan selesai dilaksanakan. Terima kasih telah menggunakan TemuMUA!</p>

                                @if(!$booking->review)
                                    <button type="button"
                                        onclick="openReviewModal(@js((string) $booking->id), @js($booking->mua->muaProfile->studio_name ?? $booking->mua->name), @js($booking->service->title))"
                                        class="inline-flex w-full items-center justify-center gap-2 bg-ink px-5 py-3 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper disabled:cursor-not-allowed disabled:opacity-40">
                                        Beri ulasan MUA
                                    </button>
                                @else
                                    <div class="border-t border-ink/15 pt-4">
                                        <div class="flex items-center gap-1 text-sm" aria-label="Rating {{ $booking->review->rating }} dari 5">
                                            @for($i = 1; $i <= 5; $i++)
                                                <span class="{{ $i <= $booking->review->rating ? 'text-ink' : 'text-ink/15' }}">★</span>
                                            @endfor
                                            <span class="ml-1.5 text-xs tabular-nums text-ink/50">{{ $booking->review->rating }}.0 / 5.0</span>
                                        </div>
                                        @if($booking->review->comment)
                                            <p class="mt-1.5 text-sm italic text-ink/70">“{{ $booking->review->comment }}”</p>
                                        @endif
                                        <span class="mt-1.5 block text-xs text-ink/45">Diulas pada {{ $booking->review->created_at->format('d-m-Y') }}</span>
                                    </div>
                                @endif
                            @endif

                            @if($canClientCancel)
                                <button type="button" onclick="openCancelModal('{{ $booking->id }}')" class="inline-flex w-full items-center justify-center gap-2 border border-ink/25 bg-transparent px-4 py-2.5 text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">Batalkan pesanan</button>
                            @endif

                        @endif

                        @unless($hasAction)
                            <p class="text-sm text-ink/50">Tidak ada tindakan yang perlu dilakukan saat ini.</p>
                        @endunless
                    </div>
                </section>
            </div>
        </div>
    </main>

    @include('partials.modal-cancel-booking')
    @include('partials.modal-review')
</body>
</html>
