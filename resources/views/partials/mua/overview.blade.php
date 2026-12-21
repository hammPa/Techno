@php
    $portfolios   = $portfolios ?? collect();
    $reviews      = $reviews ?? collect();
    $reviewsCount = $reviewsCount ?? $reviews->count();
    $pendingCount = $bookings->where('status', 'pending')->count();
@endphp

<div class="space-y-8">

    <!-- Ringkasan angka -->
    <section>
        <div class="mb-4 flex items-baseline justify-between gap-4">
            <span class="text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Ringkasan studio</span>
            <span class="text-[11px] uppercase tracking-[0.14em] text-ink/40">Sekilas angka</span>
        </div>
        <div class="grid grid-cols-1 gap-px border border-ink/15 bg-ink/10 sm:grid-cols-3">
            <div class="bg-white p-5 sm:p-7">
                <span class="flex items-baseline gap-2 text-[11px] uppercase tracking-[0.14em] text-ink/45">
                    <span class="font-display text-xs text-berry" aria-hidden="true">01</span> Permintaan baru
                </span>
                <span class="mt-4 flex items-baseline gap-1.5">
                    <span class="font-display text-[2.6rem] leading-none tracking-[-0.03em]">{{ $pendingCount }}</span>
                    <span class="text-sm text-ink/50">booking</span>
                </span>
            </div>

            <div class="bg-white p-5 sm:p-7">
                <span class="flex items-baseline gap-2 text-[11px] uppercase tracking-[0.14em] text-ink/45">
                    <span class="font-display text-xs text-berry" aria-hidden="true">02</span> Paket rias aktif
                </span>
                <span class="mt-4 flex items-baseline gap-1.5">
                    <span class="font-display text-[2.6rem] leading-none tracking-[-0.03em]">{{ $services->count() }}</span>
                    <span class="text-sm text-ink/50">paket</span>
                </span>
            </div>

            <div class="bg-white p-5 sm:p-7">
                <span class="flex items-baseline gap-2 text-[11px] uppercase tracking-[0.14em] text-ink/45">
                    <span class="font-display text-xs text-berry" aria-hidden="true">03</span> Saldo dapat ditarik
                </span>
                <span class="mt-4 block font-display text-[2rem] leading-none tracking-[-0.03em]">Rp {{ number_format($user->available_balance, 0, ',', '.') }}</span>
            </div>
        </div>
    </section>

    <!-- Aksi Cepat Studio (4 navigasi) -->
    <section class="border border-ink/15 bg-white p-6 sm:p-8">
        <div class="mb-6 flex items-baseline gap-3 border-b border-ink/15 pb-4">
            <span class="font-display text-sm text-berry" aria-hidden="true">01</span>
            <div>
                <h2 class="font-display text-2xl font-normal leading-tight tracking-[-0.02em]">Aksi cepat studio</h2>
                <p class="mt-1 text-sm leading-relaxed text-ink/60">Akses cepat ke navigasi operasional studio Anda.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

            <!-- Cek Reservasi -->
            <button type="button" onclick="switchTab('reservasi')"
                class="group border border-ink/15 bg-paper p-4 text-left transition-colors hover:border-ink hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                <span class="block font-display text-[11px] text-berry/70" aria-hidden="true">01</span>
                <span class="mt-2 block text-sm font-medium">Cek reservasi</span>
                <span class="mt-1 block text-xs text-ink/55">{{ $pendingCount }} perlu respon</span>
            </button>

            <!-- Tarik Saldo -->
            <button type="button" onclick="switchTab('saldo')"
                class="group border border-ink/15 bg-paper p-4 text-left transition-colors hover:border-ink hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                <span class="block font-display text-[11px] text-berry/70" aria-hidden="true">02</span>
                <span class="mt-2 block text-sm font-medium">Tarik saldo</span>
                <span class="mt-1 block text-xs text-ink/55">Ajukan payout</span>
            </button>

            <!-- Paket Rias -->
            <button type="button" onclick="switchTab('paket')"
                class="group border border-ink/15 bg-paper p-4 text-left transition-colors hover:border-ink hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                <span class="block font-display text-[11px] text-berry/70" aria-hidden="true">03</span>
                <span class="mt-2 block text-sm font-medium">Paket rias</span>
                <span class="mt-1 block text-xs text-ink/55">Kelola harga &amp; durasi</span>
            </button>

            <!-- Profil & Portofolio -->
            <button type="button" onclick="switchTab('profil')"
                class="group border border-ink/15 bg-paper p-4 text-left transition-colors hover:border-ink hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                <span class="block font-display text-[11px] text-berry/70" aria-hidden="true">04</span>
                <span class="mt-2 block text-sm font-medium">Profil &amp; portofolio</span>
                <span class="mt-1 block text-xs text-ink/55">Data &amp; upload foto</span>
            </button>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <!-- Portofolio -->
        <section class="border border-ink/15 bg-white p-6 sm:p-8">
            <div class="mb-6 flex items-baseline justify-between gap-4 border-b border-ink/15 pb-4">
                <div class="flex items-baseline gap-3">
                    <span class="font-display text-sm text-berry" aria-hidden="true">02</span>
                    <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Portofolio saya</h2>
                </div>
                <button type="button" onclick="switchTab('profil')"
                    class="text-xs font-medium text-ink/60 underline decoration-ink/25 underline-offset-4 transition-colors hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                    Detail
                </button>
            </div>

            @if($portfolios->isNotEmpty())
                <div class="grid grid-cols-2 gap-3">
                    @foreach($portfolios->take(4) as $item)
                        <div class="aspect-[4/5] overflow-hidden bg-blush">
                            <img src="{{ Storage::url($item->image_url) }}" alt="Foto portofolio" loading="lazy" class="h-full w-full object-cover"
                                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                            <div class="hidden h-full w-full items-center justify-center bg-blush font-display text-3xl text-berry/70" aria-hidden="true">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="border border-dashed border-ink/20 px-6 py-12 text-center">
                    <p class="text-sm text-ink/60">Belum ada foto portofolio.</p>
                    <button type="button" onclick="switchTab('profil')" class="mt-2 text-sm font-medium underline decoration-ink/30 underline-offset-4 hover:decoration-ink">Tambah foto di profil</button>
                </div>
            @endif
        </section>

        <!-- Ulasan -->
        <section class="border border-ink/15 bg-white p-6 sm:p-8">
            <div class="mb-2 flex items-baseline justify-between gap-4 border-b border-ink/15 pb-4">
                <div class="flex items-baseline gap-3">
                    <span class="font-display text-sm text-berry" aria-hidden="true">03</span>
                    <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Ulasan saya</h2>
                </div>
                <span class="text-xs uppercase tracking-[0.14em] text-ink/45">{{ $reviewsCount }} ulasan</span>
            </div>

            @forelse($reviews->take(3) as $review)
                <article class="border-b border-ink/10 py-5 last:border-b-0 last:pb-0">
                    <div class="flex items-start justify-between gap-4">
                        <h3 class="truncate text-sm font-medium">{{ $review->client->name ?? 'Klien' }}</h3>
                        <span class="shrink-0 text-sm tracking-wider" aria-label="Rating {{ $review->rating }} dari 5">
                            <span class="text-ink">{{ str_repeat('★', (int) $review->rating) }}</span><span class="text-ink/20">{{ str_repeat('★', 5 - (int) $review->rating) }}</span>
                        </span>
                    </div>
                    <p class="mt-2 text-sm italic leading-6 text-ink/70">{{ $review->comment }}</p>
                    <p class="mt-2 text-xs text-ink/45">{{ $review->created_at->diffForHumans() }}</p>
                </article>
            @empty
                <p class="py-12 text-center text-sm text-ink/50">Belum ada ulasan dari klien.</p>
            @endforelse
        </section>
    </div>
</div>
