@php
    $categoryLabels = [
        'graduation' => 'Wisuda',
        'wedding'    => 'Wedding',
        'engagement' => 'Lamaran',
        'photoshoot' => 'Photoshoot',
        'other'      => 'Lainnya',
    ];
@endphp

<section class="mb-6 border border-[#221a16]/15 bg-white p-6 sm:p-8">
    <div class="mb-6 flex items-baseline justify-between gap-4 border-b border-[#221a16]/15 pb-4">
        <div class="flex items-baseline gap-3">
            <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">01</span>
            <div>
                <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Paket rias</h2>
                <p class="mt-1 text-sm leading-relaxed text-[#221a16]/60">Paket yang tampil dan bisa dipesan oleh calon klien.</p>
            </div>
        </div>
        <span class="shrink-0 text-xs uppercase tracking-[0.14em] text-[#221a16]/45">{{ $services->count() }} paket</span>
    </div>

    <!-- Form tambah paket -->
    <form action="{{ route('services.store') }}" method="POST" class="mb-7 space-y-4 border border-[#221a16]/15 bg-[#f3ede2] p-4 sm:p-5">
        @csrf
        <h3 class="text-sm font-medium">Tambah paket baru</h3>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2">
                <label for="svc-title" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nama paket</label>
                <input id="svc-title" type="text" name="title" required placeholder="Contoh: Makeup wisuda glowing" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>

            <div>
                <label for="svc-category" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Kategori</label>
                <select id="svc-category" name="category" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                    <option value="graduation">Wisuda / Graduation</option>
                    <option value="wedding">Wedding / Bridal</option>
                    <option value="engagement">Lamaran / Engagement</option>
                    <option value="photoshoot">Photoshoot / Studio</option>
                    <option value="other">Lainnya</option>
                </select>
            </div>

            <div>
                <label for="svc-price" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Harga (Rp)</label>
                <input id="svc-price" type="number" name="price" required placeholder="350000" min="{{ 2 * (int) config('payment.min_payment_amount', 10000) }}" step="5000" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                <p class="mt-1 text-xs text-[#221a16]/50">Minimal Rp {{ number_format(2 * (int) config('payment.min_payment_amount', 10000), 0, ',', '.') }} agar DP 50% memenuhi batas pembayaran.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-4">
            <div>
                <label for="svc-duration" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Durasi (menit)</label>
                <input id="svc-duration" type="number" name="duration_minutes" value="120" required min="15" step="15" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>

            <div class="sm:col-span-3">
                <label for="svc-desc" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Keterangan / fasilitas</label>
                <input id="svc-desc" type="text" name="description" placeholder="Termasuk hairdo/hijab do, bulu mata premium, dll." class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>
        </div>

        <div class="flex justify-end border-t border-[#221a16]/10 pt-4">
            <button type="submit" class="inline-flex items-center justify-center bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                Tambah paket
            </button>
        </div>
    </form>

    <!-- Daftar paket -->
    <div class="mb-4 flex items-baseline gap-3">
        <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">02</span>
        <h3 class="font-display text-xl font-normal tracking-[-0.02em]">Daftar paket aktif</h3>
    </div>
    <div class="divide-y divide-[#221a16]/10 overflow-hidden border border-[#221a16]/15">
        @forelse($services as $item)
            <article class="flex flex-col justify-between gap-4 p-4 sm:flex-row sm:items-center sm:px-5 sm:py-5">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h3 class="text-base font-medium tracking-tight">{{ $item->title }}</h3>
                        <span class="bg-[#221a16]/[0.06] px-2 py-0.5 text-[11px] font-medium text-[#221a16]/60">
                            {{ $categoryLabels[$item->category] ?? $item->category }}
                        </span>
                    </div>
                    <p class="mt-1.5 text-sm leading-6 text-[#221a16]/60">{{ $item->description ?? 'Tidak ada keterangan tambahan.' }}</p>
                    <p class="mt-1.5 text-xs text-[#221a16]/45">Durasi {{ $item->duration_minutes }} menit</p>
                </div>

                <div class="flex shrink-0 items-center justify-between gap-5 sm:justify-end">
                    <span class="font-display text-xl tracking-[-0.02em] tabular-nums">Rp {{ number_format($item->price, 0, ',', '.') }}</span>

                    <div class="flex items-center gap-3 text-xs">
                        <a href="{{ route('services.edit', $item->id) }}"
                           class="font-medium text-[#221a16]/60 underline decoration-[#221a16]/25 underline-offset-4 hover:text-[#221a16] hover:decoration-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                            Edit
                        </a>

                        <form action="{{ route('services.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus paket rias ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="font-medium text-[#8c3d26] underline decoration-[#8c3d26]/25 underline-offset-4 hover:text-[#221a16] hover:decoration-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/40">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="px-6 py-12 text-center">
                <p class="text-sm text-[#221a16]/60">Belum ada paket rias. Buat paket pertama lewat form di atas.</p>
            </div>
        @endforelse
    </div>
</section>
