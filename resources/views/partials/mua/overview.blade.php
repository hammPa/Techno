@php
    $portfolios   = $portfolios ?? collect();
    $reviews      = $reviews ?? collect();
    $reviewsCount = $reviewsCount ?? $reviews->count();
    $pendingCount = $bookings->where('status', 'pending')->count();
@endphp

<div class="space-y-6">

    <!-- Ringkasan angka -->
    <div class="panel grid grid-cols-1 gap-px overflow-hidden bg-ink/10 sm:grid-cols-3">
        <div class="bg-white p-5 sm:p-6">
            <span class="block text-xs text-ink/65">Permintaan baru</span>
            <span class="mt-2 flex items-baseline gap-1.5">
                <span class="font-display text-[2.1rem] leading-none tracking-tight">{{ $pendingCount }}</span>
                <span class="text-sm text-ink/70">booking</span>
            </span>
        </div>

        <div class="bg-white p-5 sm:p-6">
            <span class="block text-xs text-ink/65">Paket rias aktif</span>
            <span class="mt-2 flex items-baseline gap-1.5">
                <span class="font-display text-[2.1rem] leading-none tracking-tight">{{ $services->count() }}</span>
                <span class="text-sm text-ink/70">paket</span>
            </span>
        </div>

        <div class="bg-white p-5 sm:p-6">
            <span class="block text-xs text-ink/65">Saldo dapat ditarik</span>
            <span class="mt-2 block font-display text-[1.7rem] leading-none tracking-tight">Rp {{ number_format($user->available_balance, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Aksi Cepat Studio (4 navigasi) -->
    <section class="panel p-6 sm:p-7">
        <div class="mb-5">
            <h2 class="font-display text-2xl font-normal tracking-tight">Aksi cepat studio</h2>
            <p class="mt-1 text-sm leading-relaxed text-ink/70">Akses cepat ke navigasi operasional studio Anda.</p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

            <!-- Cek Reservasi -->
            <button type="button" onclick="switchTab('reservasi')"
                class="rounded-xl border border-ink/10 bg-paper p-4 text-left transition-colors hover:border-ink/30 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                <span class="block text-sm font-medium">Cek reservasi</span>
                <span class="mt-1 block text-xs text-ink/70">{{ $pendingCount }} perlu respon</span>
            </button>

            <!-- Tarik Saldo -->
            <button type="button" onclick="switchTab('saldo')"
                class="rounded-xl border border-ink/10 bg-paper p-4 text-left transition-colors hover:border-ink/30 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                <span class="block text-sm font-medium">Tarik saldo</span>
                <span class="mt-1 block text-xs text-ink/70">Ajukan payout</span>
            </button>

            <!-- Paket Rias -->
            <button type="button" onclick="switchTab('paket')"
                class="rounded-xl border border-ink/10 bg-paper p-4 text-left transition-colors hover:border-ink/30 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                <span class="block text-sm font-medium">Paket rias</span>
                <span class="mt-1 block text-xs text-ink/70">Kelola harga &amp; durasi</span>
            </button>

            <!-- Profil & Portofolio -->
            <button type="button" onclick="switchTab('profil')"
                class="rounded-xl border border-ink/10 bg-paper p-4 text-left transition-colors hover:border-ink/30 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                <span class="block text-sm font-medium">Profil &amp; portofolio</span>
                <span class="mt-1 block text-xs text-ink/70">Data &amp; upload foto</span>
            </button>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <!-- Portofolio -->
        <section class="panel p-6 sm:p-7">
            <div class="mb-5 flex items-baseline justify-between gap-4">
                <h2 class="font-display text-2xl font-normal tracking-tight">Portofolio saya</h2>
                <button type="button" onclick="switchTab('profil')"
                    class="rounded-sm text-sm text-ink/70 underline decoration-ink/25 underline-offset-4 transition-colors hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                    Detail
                </button>
            </div>

            @if($portfolios->isNotEmpty())
                <div class="grid grid-cols-2 gap-3">
                    @foreach($portfolios->take(4) as $item)
                        <div class="aspect-[4/5] overflow-hidden rounded-lg bg-blush">
                            <img src="{{ Storage::url($item->image_url) }}" alt="Foto portofolio" loading="lazy" class="h-full w-full object-cover"
                                onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                            <div class="hidden h-full w-full items-center justify-center bg-gradient-to-br from-blush via-paper to-wheat/70 font-display text-3xl text-berry/70" aria-hidden="true">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-dashed border-ink/20 px-6 py-12 text-center">
                    <p class="text-sm text-ink/70">Belum ada foto portofolio.</p>
                    <button type="button" onclick="switchTab('profil')" class="mt-2 rounded-sm text-sm font-medium underline decoration-ink/30 underline-offset-4 hover:decoration-ink">Tambah foto di profil</button>
                </div>
            @endif
        </section>

        <!-- Ulasan -->
        <section class="panel p-6 sm:p-7">
            <div class="mb-2 flex items-baseline justify-between gap-4">
                <h2 class="font-display text-2xl font-normal tracking-tight">Ulasan saya</h2>
                <span class="text-sm text-ink/65">{{ $reviewsCount }} ulasan</span>
            </div>

            @forelse($reviews->take(3) as $review)
                <article class="border-b border-ink/10 py-5 last:border-b-0">
                    <div class="flex items-start justify-between gap-4">
                        <h3 class="truncate text-sm font-medium">{{ $review->client->name ?? 'Klien' }}</h3>
                        <span class="shrink-0 text-sm tracking-wider" aria-label="Rating {{ $review->rating }} dari 5">
                            <span class="text-ink">{{ str_repeat('★', (int) $review->rating) }}</span><span class="text-ink/20">{{ str_repeat('★', 5 - (int) $review->rating) }}</span>
                        </span>
                    </div>
                    <p class="mt-2 text-sm leading-relaxed text-ink/75">{{ $review->comment }}</p>
                    <p class="mt-2 text-xs text-ink/65">{{ $review->created_at->diffForHumans() }}</p>
                </article>
            @empty
                <p class="py-12 text-center text-sm text-ink/70">Belum ada ulasan dari klien.</p>
            @endforelse
        </section>
    </div>
</div>
