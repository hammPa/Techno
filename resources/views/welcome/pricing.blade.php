@php
    $commissionRate = (float) config('commission.default_rate', 5);
@endphp
<section id="pricing" class="scroll-mt-28 border-y border-ink/15 bg-white py-20 sm:py-28">
    <div class="mx-auto max-w-6xl px-5 sm:px-8">

        {{-- Heading --}}
        <div class="mb-14 grid gap-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-end">
            <h2 class="max-w-2xl text-balance font-display text-3xl font-normal leading-[1.02] tracking-[-0.025em] text-ink sm:text-5xl">
                Sederhana, transparan, tanpa biaya tersembunyi.
            </h2>
            <p class="max-w-md text-[15px] leading-7 text-ink/65">
                Gratis untuk klien. Untuk MUA, tanpa biaya pendaftaran dan hanya
                komisi {{ $commissionRate }}% saat booking selesai.
            </p>
        </div>

        {{-- Pricing Cards --}}
        <div class="mx-auto grid max-w-5xl gap-6 lg:grid-cols-2 lg:items-stretch">

            {{-- Client --}}
            <div class="flex flex-col border border-ink/15 bg-paper p-8 sm:p-10">

                <div class="mb-7">
                    <h3 class="font-display text-3xl font-normal tracking-[-0.02em] text-ink">
                        Klien
                    </h3>
                    <p class="mt-3 text-sm leading-6 text-ink/65">
                        Untuk kamu yang ingin menemukan dan memesan jasa makeup artist.
                    </p>
                </div>

                <div class="mb-8 border-t border-ink/15 pt-7">
                    <div class="flex items-baseline gap-2">
                        <span class="font-display text-5xl font-normal leading-none tracking-[-0.03em] text-ink">Gratis</span>
                    </div>
                    <p class="mt-2 text-xs text-ink/50">Selamanya, tanpa langganan.</p>
                </div>

                <div class="mb-10 flex flex-1 flex-col gap-3.5">
                    <p class="text-xs font-medium tracking-wide text-ink/50">
                        Yang kamu dapatkan
                    </p>

                    @foreach ([
                        'Jelajahi direktori MUA',
                        'Lihat profil dan portofolio MUA',
                        'Akses informasi layanan dan harga',
                        'Melakukan reservasi secara online',
                        'Pantau status booking',
                        'Berikan ulasan setelah layanan'
                    ] as $feature)
                        <div class="flex items-start gap-3 text-sm leading-6 text-ink/70">
                            <svg class="mt-1 size-4 shrink-0 text-berry" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ $feature }}
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('register') }}"
                   class="block border border-ink/30 px-5 py-3.5 text-center text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                    Mulai Sekarang
                </a>
            </div>


            {{-- MUA --}}
            <div class="flex flex-col bg-ink p-8 text-paper sm:p-10">

                <div class="mb-7">
                    <span class="mb-4 inline-block border border-paper/25 px-2.5 py-1 text-[11px] font-medium text-paper/80">
                        Untuk MUA
                    </span>
                    <h3 class="font-display text-3xl font-normal tracking-[-0.02em] text-paper">
                        MUA Mitra
                    </h3>
                    <p class="mt-3 text-sm leading-6 text-paper/60">
                        Mulai bangun bisnis makeup dan jangkau lebih banyak calon pelanggan.
                    </p>
                </div>

                <div class="mb-8 border-t border-paper/15 pt-7">
                    <div class="flex items-baseline gap-2">
                        <span class="font-display text-5xl font-normal leading-none tracking-[-0.03em] text-paper">Gratis</span>
                    </div>
                    <p class="mt-2 text-xs text-paper/50">
                        Tanpa biaya pendaftaran maupun langganan bulanan.
                    </p>

                    <div class="mt-6 border border-paper/15 p-5">
                        <p class="text-xs text-paper/55">Komisi per booking selesai</p>
                        <p class="mt-1.5 font-display text-4xl font-normal leading-none text-paper">{{ $commissionRate }}%</p>
                    </div>
                </div>

                <div class="mb-10 flex flex-1 flex-col gap-3.5">
                    <p class="text-xs font-medium tracking-wide text-paper/50">
                        Fitur untuk MUA
                    </p>

                    @foreach ([
                        'Buat dan kelola profil MUA',
                        'Tambahkan layanan dan harga',
                        'Unggah portofolio makeup',
                        'Kelola jadwal ketersediaan',
                        'Terima dan kelola booking',
                        'Kelola status pesanan',
                        'Ajukan pencairan pendapatan'
                    ] as $feature)
                        <div class="flex items-start gap-3 text-sm leading-6 text-paper/75">
                            <svg class="mt-1 size-4 shrink-0 text-paper/60" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ $feature }}
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('register') }}"
                   class="block bg-paper px-5 py-3.5 text-center text-sm font-medium text-ink transition-colors hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-paper focus-visible:ring-offset-2 focus-visible:ring-offset-ink">
                    Daftar sebagai MUA
                </a>
            </div>

        </div>

        {{-- Additional Information --}}
        <div class="mt-14 grid gap-5 border-t border-ink/15 pt-8 sm:grid-cols-[16rem_1fr] sm:gap-12">
            <h3 class="font-display text-xl font-normal tracking-tight text-ink">
                Bagaimana sistem komisi bekerja?
            </h3>
            <p class="max-w-2xl text-sm leading-7 text-ink/65">
                Komisi hanya dikenakan pada booking yang telah berhasil diselesaikan.
                Tidak ada biaya pendaftaran, biaya bulanan, ataupun potongan ketika
                MUA belum mendapatkan pesanan. Komisi yang berlaku saat ini adalah {{ $commissionRate }}%
                dari nilai booking selesai.
            </p>
        </div>

    </div>
</section>
