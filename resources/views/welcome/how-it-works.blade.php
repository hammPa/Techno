@php
    $steps = [
        ['Cari', 'Cari berdasarkan nama MUA, nama studio, atau kategori layanan.'],
        ['Bandingkan', 'Lihat portofolio, harga, dan ulasan beberapa MUA.'],
        ['Booking', 'Pilih tanggal dan paket, lalu tentukan jam mulai yang masih tersedia.'],
        ['Tampil Cantik', 'MUA konfirmasi, kamu tinggal datang atau menunggu di lokasi.'],
    ];
@endphp

<section id="cara-kerja" class="scroll-mt-28 border-y border-[#221a16]/15 bg-white py-20 sm:py-28">
    <div class="mx-auto max-w-6xl px-5 sm:px-8">
        <div class="grid gap-6 lg:grid-cols-[1fr_20rem] lg:items-end">
            <h2 class="text-balance font-display text-3xl font-normal leading-[1.02] tracking-[-0.025em] text-[#221a16] sm:text-5xl">
                Cara kerjanya
            </h2>
            <p class="max-w-xs text-[15px] leading-7 text-[#221a16]/65">
                Empat langkah dari mencari sampai duduk di kursi rias.
            </p>
        </div>

        <ol class="mt-14 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $i => [$title, $desc])
                <li class="border-t border-[#221a16]/20 pt-6">
                    <span class="font-display text-5xl font-normal leading-none text-[#8c3d26]/80" aria-hidden="true">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-5 text-lg font-medium tracking-tight text-[#221a16]">{{ $title }}</h3>
                    <p class="mt-2 max-w-[17rem] text-sm leading-6 text-[#221a16]/65">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
