<section id="pricing" class="scroll-mt-20 bg-paper py-20 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">

        {{-- Heading --}}
        <div class="mb-12 grid gap-5 sm:mb-14 lg:grid-cols-[1.25fr_0.75fr] lg:items-end">
            <h2 class="max-w-2xl font-display text-3xl font-normal leading-[1.1] tracking-tight text-ink sm:text-4xl">
                Sederhana, transparan, tanpa biaya tersembunyi.
            </h2>
            <p class="max-w-md text-[15px] leading-relaxed text-ink/60">
                Temukan MUA impianmu atau kembangkan bisnis makeup-mu.
                Pilih paket yang sesuai dengan kebutuhanmu.
            </p>
        </div>

        {{-- Pricing Cards --}}
        <div class="grid gap-5 lg:grid-cols-3 lg:items-stretch">

            {{-- Client --}}
            <div class="flex flex-col rounded-2xl border border-ink/10 bg-white p-7 sm:p-8">

                <div class="mb-6">
                    <h3 class="font-display text-2xl font-normal tracking-tight text-ink">
                        Client
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-ink/55">
                        Untuk kamu yang ingin menemukan dan memesan jasa makeup artist.
                    </p>
                </div>

                <div class="mb-7 border-t border-ink/10 pt-6">
                    <div class="flex items-baseline gap-2">
                        <span class="font-display text-4xl font-normal tracking-tight text-ink">Gratis</span>
                    </div>
                    <p class="mt-1.5 text-xs text-ink/50">Selamanya, tanpa langganan.</p>
                </div>

                <div class="mb-8 flex flex-1 flex-col gap-3">
                    <p class="text-xs font-medium text-ink/45">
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
                        <div class="flex items-start gap-2.5 text-sm text-ink/70">
                            <svg class="mt-0.5 size-4 shrink-0 text-berry" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ $feature }}
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('register') }}"
                   class="block rounded-lg border border-ink/20 px-5 py-3 text-center text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                    Mulai Sekarang
                </a>
            </div>


            {{-- MUA Starter --}}
            <div class="flex flex-col rounded-2xl bg-ink p-7 text-paper sm:p-8">

                <div class="mb-6">
                    <span class="mb-3 inline-block rounded-md bg-white/10 px-2 py-1 text-xs font-medium text-paper">
                        Pilihan terbaik
                    </span>
                    <h3 class="font-display text-2xl font-normal tracking-tight text-paper">
                        MUA Starter
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-paper/60">
                        Mulai bangun bisnis makeup dan jangkau lebih banyak calon pelanggan.
                    </p>
                </div>

                <div class="mb-7 border-t border-paper/15 pt-6">
                    <div class="flex items-baseline gap-1">
                        <span class="font-display text-4xl font-normal tracking-tight text-paper">Rp0</span>
                        <span class="text-sm text-paper/50">/bulan</span>
                    </div>
                    <p class="mt-1.5 text-xs text-paper/60">
                        Hanya dikenakan komisi saat booking berhasil.
                    </p>

                    <div class="mt-5 rounded-xl border border-paper/10 bg-white/[0.05] p-4">
                        <p class="text-xs text-paper/55">Komisi per booking selesai</p>
                        <p class="mt-1 font-display text-2xl font-normal text-paper">5%</p>
                    </div>
                </div>

                <div class="mb-8 flex flex-1 flex-col gap-3">
                    <p class="text-xs font-medium text-paper/45">
                        Semua fitur Client, ditambah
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
                        <div class="flex items-start gap-2.5 text-sm text-paper/75">
                            <svg class="mt-0.5 size-4 shrink-0 text-paper/70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ $feature }}
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('register') }}"
                   class="block rounded-lg bg-paper px-5 py-3 text-center text-sm font-medium text-ink transition-colors hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-paper focus-visible:ring-offset-2 focus-visible:ring-offset-ink">
                    Daftar sebagai MUA
                </a>
            </div>


            {{-- MUA Pro --}}
            <div class="flex flex-col rounded-2xl border border-ink/10 bg-white p-7 sm:p-8">

                <div class="mb-6">
                    <h3 class="font-display text-2xl font-normal tracking-tight text-ink">
                        MUA Pro
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-ink/55">
                        Untuk MUA yang ingin mengembangkan bisnis dan meningkatkan visibilitas.
                    </p>
                </div>

                <div class="mb-7 border-t border-ink/10 pt-6">
                    <div class="flex items-baseline gap-1">
                        <span class="font-display text-4xl font-normal tracking-tight text-ink">Rp49.000</span>
                        <span class="text-sm text-ink/50">/bulan</span>
                    </div>
                    <p class="mt-1.5 text-xs text-berry">
                        Langganan opsional, dapat dibatalkan.
                    </p>

                    <div class="mt-5 rounded-xl border border-ink/10 bg-paper p-4">
                        <p class="text-xs text-ink/55">Komisi per booking selesai</p>
                        <p class="mt-1 font-display text-2xl font-normal text-ink">3%</p>
                        <p class="mt-1 text-xs text-ink/50">Lebih hemat dibanding Starter.</p>
                    </div>
                </div>

                <div class="mb-8 flex flex-1 flex-col gap-3">
                    <p class="text-xs font-medium text-ink/45">
                        Semua fitur Starter, ditambah
                    </p>

                    @foreach ([
                        'Prioritas tampil di direktori MUA',
                        'Statistik kunjungan profil',
                        'Statistik performa booking',
                        'Promosi profil dan portofolio',
                        'Insight perkembangan bisnis'
                    ] as $feature)
                        <div class="flex items-start gap-2.5 text-sm text-ink/70">
                            <svg class="mt-0.5 size-4 shrink-0 text-berry" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ $feature }}
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('register') }}"
                   class="block rounded-lg border border-ink/20 px-5 py-3 text-center text-sm font-medium text-ink transition-colors hover:border-ink hover:bg-ink hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                    Gabung sebagai MUA
                </a>
            </div>

        </div>

        {{-- Additional Information --}}
        <div class="mt-10 grid gap-4 border-t border-ink/10 pt-8 sm:grid-cols-[auto_1fr] sm:gap-6">
            <h3 class="font-display text-lg font-medium tracking-tight text-ink">
                Bagaimana sistem komisi bekerja?
            </h3>
            <p class="max-w-2xl text-sm leading-7 text-ink/60">
                Komisi hanya dikenakan pada booking yang telah berhasil diselesaikan.
                Tidak ada biaya pendaftaran, biaya bulanan untuk paket Starter,
                ataupun potongan ketika MUA belum mendapatkan pesanan.
            </p>
        </div>

        {{-- Bottom CTA --}}
        <div class="mt-14 flex flex-col items-start justify-between gap-5 border-t border-ink/10 pt-8 sm:flex-row sm:items-center">
            <div>
                <p class="font-display text-2xl font-normal tracking-tight text-ink">
                    Bisnis makeup-mu layak berkembang.
                </p>
                <p class="mt-1 text-sm text-ink/55">
                    Mulai perjalananmu bersama TemuMUA hari ini.
                </p>
            </div>
            <a href="{{ route('register') }}"
               class="inline-flex shrink-0 items-center rounded-lg bg-ink px-6 py-3 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2 focus-visible:ring-offset-paper">
                Bergabung Sekarang
            </a>
        </div>

    </div>
</section>
