<section id="kenapa" class="scroll-mt-20 border-y border-ink/10 bg-white py-20 sm:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        @php
            $reasons = [
                [
                    'title' => 'Profil MUA Terverifikasi',
                    'desc'  => 'MUA mitra telah lolos verifikasi identitas sebelum tampil dan menerima reservasi.',
                    'paths' => ['M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z'],
                ],
                [
                    'title' => 'Harga Transparan',
                    'desc'  => 'Daftar harga dan paket tampil jelas, tanpa biaya tersembunyi.',
                    'paths' => ['M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z'],
                ],
                [
                    'title' => 'Slot Real-Time',
                    'desc'  => 'Jam yang sudah terisi langsung ditandai di halaman profil MUA, jadi tidak perlu menebak jadwal kosong.',
                    'paths' => ['M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5'],
                ],
                [
                    'title' => 'Pembayaran Terverifikasi',
                    'desc'  => 'Transfer ke rekening resmi platform dan diperiksa admin sebelum booking dikonfirmasi.',
                    'paths' => ['M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                ],
                [
                    'title' => 'Ulasan Asli',
                    'desc'  => 'Rating dan review dari klien yang benar-benar sudah memakai jasanya.',
                    'paths' => ['M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z'],
                ],
                [
                    'title' => 'Konsultasi via WhatsApp',
                    'desc'  => 'Tanyakan tema, tone makeup, dan kebutuhan acara langsung ke MUA melalui WhatsApp sebelum booking.',
                    'paths' => ['M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z'],
                ],
            ];
        @endphp

        <div class="grid gap-10 lg:grid-cols-[0.75fr_1.25fr] lg:gap-16">
            <div>
                <h2 class="font-display text-3xl font-normal leading-tight tracking-tight text-ink sm:text-4xl">
                    Kenapa pilih TemuMUA?
                </h2>
                <p class="mt-3 max-w-xs text-[15px] leading-relaxed text-ink/60">
                    Cari makeup artist jadi lebih mudah, jelas, dan aman.
                </p>
            </div>

            <div class="grid gap-x-10 sm:grid-cols-2">
                @foreach ($reasons as $r)
                    <div class="border-t border-ink/10 py-6">
                        <div class="flex items-center gap-2.5">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" class="size-5 shrink-0 text-berry" aria-hidden="true">
                                @foreach ($r['paths'] as $d)
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $d }}" />
                                @endforeach
                            </svg>
                            <h3 class="text-[15px] font-semibold tracking-tight text-ink">{{ $r['title'] }}</h3>
                        </div>
                        <p class="mt-2 max-w-sm text-sm leading-relaxed text-ink/60">{{ $r['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
