<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket Rias - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $categories = [
        'graduation' => 'Wisuda / Graduation',
        'wedding'    => 'Wedding / Bridal',
        'engagement' => 'Lamaran / Engagement',
        'photoshoot' => 'Photoshoot / Studio',
        'other'      => 'Lainnya',
    ];
@endphp
<body class="min-h-screen bg-paper font-sans text-ink antialiased">

    {{-- Bilah atas --}}
    <header class="sticky top-0 z-30 border-b border-paper/10 bg-ink px-4 text-paper sm:px-6 lg:px-8">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="rounded-sm font-display text-2xl font-medium tracking-tight text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/50">TemuMUA</a>
                <span class="rounded-md bg-paper/10 px-2 py-0.5 text-xs font-medium text-paper/65">Mitra MUA</span>
            </div>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 rounded-sm text-sm text-paper/70 transition-colors hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/50">
                <span aria-hidden="true">←</span> Kembali ke dashboard
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-2xl px-4 py-8 sm:px-6 sm:py-12">

        <div class="mb-8">
            <h1 class="font-display text-3xl font-normal leading-tight tracking-tight lg:text-[2.5rem]">Edit paket rias</h1>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink/70">Sesuaikan tarif, durasi kerja, atau fasilitas layanan Anda.</p>
        </div>

        @if($errors->any())
            <div role="alert" class="mb-5 rounded-xl border border-berry/20 bg-blush p-4 text-sm text-berry">
                <p class="font-medium">Periksa kembali data yang dimasukkan:</p>
                <ul class="mt-1 list-disc space-y-0.5 pl-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="panel p-6 sm:p-8">
            <form action="{{ route('services.update', $service->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="title" class="field-label">Nama paket</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $service->title) }}" required placeholder="Contoh: Makeup wisuda glowing" class="field">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="category" class="field-label">Kategori</label>
                        <select id="category" name="category" required class="field">
                            @foreach($categories as $value => $label)
                                <option value="{{ $value }}" @selected(old('category', $service->category) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="duration_minutes" class="field-label">Durasi (menit)</label>
                        <input id="duration_minutes" type="number" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" min="15" step="15" required class="field">
                    </div>
                </div>

                <div>
                    <label for="price" class="field-label">Harga (Rp)</label>
                    <input id="price" type="number" name="price" value="{{ old('price', (int) $service->price) }}" min="{{ 2 * (int) config('payment.min_payment_amount', 10000) }}" step="5000" required placeholder="350000" class="field">
                    <p class="mt-1 text-xs text-ink/65">Minimal Rp {{ number_format(2 * (int) config('payment.min_payment_amount', 10000), 0, ',', '.') }} agar DP 50% memenuhi batas pembayaran.</p>
                </div>

                <div>
                    <label for="description" class="field-label">Keterangan / fasilitas</label>
                    <textarea id="description" name="description" rows="3" placeholder="Termasuk hairdo/hijab do, bulu mata premium, dll." class="field">{{ old('description', $service->description) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-ink/10 pt-5">
                    <a href="{{ route('dashboard') }}" class="btn-quiet">
                        Batal
                    </a>
                    <button type="submit" class="btn-ink">
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
