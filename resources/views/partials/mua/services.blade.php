@php
    $categoryLabels = [
        'graduation' => 'Wisuda',
        'wedding'    => 'Wedding',
        'engagement' => 'Lamaran',
        'photoshoot' => 'Photoshoot',
        'other'      => 'Lainnya',
    ];
@endphp

<section class="panel mb-6 p-6 sm:p-7">
    <div class="mb-5 flex items-baseline justify-between gap-4">
        <div>
            <h2 class="font-display text-2xl font-normal tracking-tight">Paket rias</h2>
            <p class="mt-1 text-sm leading-relaxed text-ink/70">Paket yang tampil dan bisa dipesan oleh calon klien.</p>
        </div>
        <span class="shrink-0 text-sm text-ink/65">{{ $services->count() }} paket</span>
    </div>

    <!-- Form tambah paket -->
    <form action="{{ route('services.store') }}" method="POST" class="panel-soft mb-6 space-y-4 p-4 sm:p-5">
        @csrf
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2">
                <label for="svc-title" class="field-label">Nama paket</label>
                <input id="svc-title" type="text" name="title" required placeholder="Contoh: Makeup wisuda glowing" class="field">
            </div>

            <div>
                <label for="svc-category" class="field-label">Kategori</label>
                <select id="svc-category" name="category" required class="field">
                    <option value="graduation">Wisuda / Graduation</option>
                    <option value="wedding">Wedding / Bridal</option>
                    <option value="engagement">Lamaran / Engagement</option>
                    <option value="photoshoot">Photoshoot / Studio</option>
                    <option value="other">Lainnya</option>
                </select>
            </div>

            <div>
                <label for="svc-price" class="field-label">Harga (Rp)</label>
                <input id="svc-price" type="number" name="price" required placeholder="350000" min="{{ 2 * (int) config('payment.min_payment_amount', 10000) }}" step="5000" class="field">
                <p class="mt-1 text-xs text-ink/65">Minimal Rp {{ number_format(2 * (int) config('payment.min_payment_amount', 10000), 0, ',', '.') }} agar DP 50% memenuhi batas pembayaran.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-4">
            <div>
                <label for="svc-duration" class="field-label">Durasi (menit)</label>
                <input id="svc-duration" type="number" name="duration_minutes" value="120" required min="15" step="15" class="field">
            </div>

            <div class="sm:col-span-3">
                <label for="svc-desc" class="field-label">Keterangan / fasilitas</label>
                <input id="svc-desc" type="text" name="description" placeholder="Termasuk hairdo/hijab do, bulu mata premium, dll." class="field">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn-ink">
                Tambah paket
            </button>
        </div>
    </form>

    <!-- Daftar paket -->
    <div class="divide-y divide-ink/10 overflow-hidden rounded-xl border border-ink/10">
        @forelse($services as $item)
            <article class="flex flex-col justify-between gap-3 p-4 sm:flex-row sm:items-center sm:px-5">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-medium">{{ $item->title }}</h3>
                        <span class="rounded-md bg-ink/[0.06] px-2 py-0.5 text-xs text-ink/70">
                            {{ $categoryLabels[$item->category] ?? $item->category }}
                        </span>
                    </div>
                    <p class="mt-1 text-sm leading-relaxed text-ink/65">{{ $item->description ?? 'Tidak ada keterangan tambahan.' }}</p>
                    <p class="mt-1 text-xs text-ink/65">Durasi {{ $item->duration_minutes }} menit</p>
                </div>

                <div class="flex shrink-0 items-center justify-between gap-4 sm:justify-end">
                    <span class="text-sm font-medium">Rp {{ number_format($item->price, 0, ',', '.') }}</span>

                    <div class="flex items-center gap-3 text-sm">
                        <a href="{{ route('services.edit', $item->id) }}"
                           class="rounded-sm text-ink/70 underline decoration-ink/25 underline-offset-4 hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-ink/40">
                            Edit
                        </a>

                        <form action="{{ route('services.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus paket rias ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="rounded-sm text-berry underline decoration-berry/25 underline-offset-4 hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/40">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="px-6 py-12 text-center">
                <p class="text-sm text-ink/70">Belum ada paket rias. Buat paket pertama lewat form di atas.</p>
            </div>
        @endforelse
    </div>
</section>
