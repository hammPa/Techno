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
    @include('partials.analytics')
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
<body class="min-h-screen bg-[#f3ede2] font-sans text-[#221a16] antialiased">

    {{-- Bilah atas --}}
    <header class="sticky top-0 z-30 border-b border-[#f3ede2]/10 bg-[#221a16] px-4 text-[#f3ede2] sm:px-6 lg:px-8">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4">
            <div class="flex items-baseline gap-3">
                <a href="{{ route('home') }}" class="font-display text-2xl font-medium leading-none tracking-[-0.03em] text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50">TemuMUA</a>
                <span class="border border-[#f3ede2]/25 px-2 py-0.5 text-[10px] font-medium uppercase tracking-[0.18em] text-[#f3ede2]/60">Mitra MUA</span>
            </div>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 text-[13px] text-[#f3ede2]/60 transition-colors hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50">
                <span aria-hidden="true">←</span> Kembali ke dashboard
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-2xl px-4 py-10 sm:px-6 sm:py-14">

        <div class="mb-9 border-b border-[#221a16]/15 pb-7">
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Paket layanan</span>
            <h1 class="mt-2.5 font-display text-[2.4rem] font-normal leading-[1.02] tracking-[-0.025em] lg:text-[3rem]">Edit paket rias</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-[#221a16]/60">Sesuaikan tarif, durasi kerja, atau fasilitas layanan Anda.</p>
        </div>

        @if($errors->any())
            <div role="alert" class="mb-5 border-l-2 border-[#8c3d26] bg-[#f2ddd1] p-4 text-sm text-[#8c3d26]">
                <p class="font-medium">Periksa kembali data yang dimasukkan:</p>
                <ul class="mt-1 list-disc space-y-0.5 pl-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
            <form action="{{ route('services.update', $service->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="title" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nama paket</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $service->title) }}" required placeholder="Contoh: Makeup wisuda glowing" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="category" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Kategori</label>
                        <select id="category" name="category" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                            @foreach($categories as $value => $label)
                                <option value="{{ $value }}" @selected(old('category', $service->category) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="duration_minutes" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Durasi (menit)</label>
                        <input id="duration_minutes" type="number" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" min="15" step="15" required class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                    </div>
                </div>

                <div>
                    <label for="price" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Harga (Rp)</label>
                    <input id="price" type="number" name="price" value="{{ old('price', (int) $service->price) }}" min="{{ 2 * (int) config('payment.min_payment_amount', 10000) }}" step="5000" required placeholder="350000" class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                    <p class="mt-1 text-xs text-[#221a16]/50">Minimal Rp {{ number_format(2 * (int) config('payment.min_payment_amount', 10000), 0, ',', '.') }} agar DP 50% memenuhi batas pembayaran.</p>
                </div>

                <div>
                    <label for="description" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Keterangan / fasilitas</label>
                    <textarea id="description" name="description" rows="3" placeholder="Termasuk hairdo/hijab do, bulu mata premium, dll." class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">{{ old('description', $service->description) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-[#221a16]/15 pt-5">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-[#221a16]/60 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </section>
    </main>
    @include('partials.cookie-consent')
</body>
</html>
