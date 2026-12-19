<section id="cara-kerja" class="scroll-mt-20 bg-white py-20 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        @php
            $steps = [
                ['Cari', 'Cari berdasarkan nama MUA, nama studio, atau kategori layanan.'],
                ['Bandingkan', 'Lihat portofolio, harga, dan ulasan beberapa MUA.'],
                ['Booking', 'Pilih tanggal dan paket, lalu tentukan jam mulai yang masih tersedia.'],
                ['Tampil Cantik', 'MUA konfirmasi, kamu tinggal datang atau menunggu di lokasi.'],
            ];
        @endphp

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <h2 class="font-display text-3xl font-normal tracking-tight text-ink sm:text-4xl">
                Cara kerjanya
            </h2>
            <p class="max-w-xs text-sm leading-relaxed text-ink/60">
                Empat langkah dari mencari sampai duduk di kursi rias.
            </p>
        </div>

        <ol class="mt-12 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $i => [$title, $desc])
                <li class="border-t border-ink/15 pt-5">
                    <span class="font-display text-2xl font-normal text-berry" aria-hidden="true">{{ $i + 1 }}.</span>
                    <h3 class="mt-2 text-[15px] font-semibold tracking-tight text-ink">{{ $title }}</h3>
                    <p class="mt-1.5 max-w-[17rem] text-sm leading-relaxed text-ink/60">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
