<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Syarat &amp; Ketentuan - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.analytics')
</head>
<body class="min-h-screen bg-[#f3ede2] font-sans text-[#221a16] antialiased">
    @php
        $operator = config('legal.operator_name');
        $legalEmail = config('legal.contact_email');
        $legalAddress = config('legal.contact_address');
        $emailIsValid = filter_var($legalEmail, FILTER_VALIDATE_EMAIL) !== false;
    @endphp

    <header class="sticky top-0 z-30 border-b border-[#221a16]/15 bg-[#f3ede2]/90 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-baseline gap-3">
                <a href="{{ route('home') }}" class="font-display text-2xl font-medium leading-none tracking-[-0.03em] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">TemuMUA</a>
                <span class="hidden border border-[#221a16]/15 px-2 py-0.5 text-[10px] font-medium uppercase tracking-[0.18em] text-[#221a16]/50 sm:inline-block">Dokumen hukum</span>
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-[13px] text-[#221a16]/60 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40">
                <span aria-hidden="true">←</span> Kembali ke beranda
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <div class="border-b-2 border-[#221a16] pb-8">
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Legal &mdash; TemuMUA</span>
            <h1 class="mt-3 font-display text-[2.8rem] font-normal leading-[0.98] tracking-[-0.03em] sm:text-[3.6rem]">Syarat &amp; Ketentuan</h1>
            <p class="mt-4 text-sm text-[#221a16]/55">
                Terakhir diperbarui {{ config('legal.effective_date') }}, Versi {{ config('legal.version') }}.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 items-start gap-10 lg:grid-cols-[14rem_1fr]">

            <nav class="hidden lg:sticky lg:top-24 lg:block" aria-label="Daftar isi">
                <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#221a16]/40">Daftar isi</span>
                <ol class="mt-4 space-y-2 border-l border-[#221a16]/15 pl-4 text-[13px] leading-snug text-[#221a16]/55">
                    <li><a href="#bagian-1" class="transition-colors hover:text-[#221a16]">1. Identitas pengelola</a></li>
                    <li><a href="#bagian-2" class="transition-colors hover:text-[#221a16]">2. Kelayakan &amp; keamanan akun</a></li>
                    <li><a href="#bagian-3" class="transition-colors hover:text-[#221a16]">3. Pemesanan &amp; jadwal</a></li>
                    <li><a href="#bagian-4" class="transition-colors hover:text-[#221a16]">4. Pembayaran &amp; verifikasi</a></li>
                    <li><a href="#bagian-5" class="transition-colors hover:text-[#221a16]">5. Komisi &amp; pencairan dana</a></li>
                    <li><a href="#bagian-6" class="transition-colors hover:text-[#221a16]">6. Pembatalan &amp; pengembalian</a></li>
                    <li><a href="#bagian-7" class="transition-colors hover:text-[#221a16]">7. Kewajiban MUA</a></li>
                    <li><a href="#bagian-8" class="transition-colors hover:text-[#221a16]">8. Kewajiban klien</a></li>
                    <li><a href="#bagian-9" class="transition-colors hover:text-[#221a16]">9. Konten &amp; hak intelektual</a></li>
                    <li><a href="#bagian-10" class="transition-colors hover:text-[#221a16]">10. Larangan penggunaan</a></li>
                    <li><a href="#bagian-11" class="transition-colors hover:text-[#221a16]">11. Batasan tanggung jawab</a></li>
                    <li><a href="#bagian-12" class="transition-colors hover:text-[#221a16]">12. Perubahan ketentuan</a></li>
                    <li><a href="#bagian-13" class="transition-colors hover:text-[#221a16]">13. Hukum &amp; sengketa</a></li>
                    <li><a href="#bagian-14" class="transition-colors hover:text-[#221a16]">14. Kontak</a></li>
                </ol>
            </nav>

            <div class="min-w-0 space-y-10 text-sm leading-7 text-[#221a16]/70">
                <p class="border-l-2 border-[#221a16] pl-5 font-display text-lg leading-8 tracking-[-0.01em] text-[#221a16]/80">
                    Syarat &amp; Ketentuan ini mengatur penggunaan platform TemuMUA. Dengan mendaftar, mengakses,
                    atau menggunakan layanan, Anda dianggap telah membaca, memahami, dan menyetujui seluruh ketentuan
                    di bawah ini beserta Kebijakan Privasi yang merupakan bagian tidak terpisahkan dari syarat ini.
                </p>

                <section id="bagian-1" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">01</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Identitas pengelola dan ruang lingkup layanan</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Platform TemuMUA dikelola oleh {{ $operator }} (“Kami” atau “Pengelola”).</li>
                        <li>TemuMUA adalah direktori dan sarana pemesanan jasa makeup artist (MUA), serta mengelola verifikasi mitra, pencatatan transaksi, pembayaran, dan dukungan administrasi.</li>
                        <li>Perjanjian pelaksanaan jasa rias dibuat langsung antara klien dan MUA. TemuMUA tidak menjadi pihak dalam perjanjian jasa tersebut, tetapi menyediakan sarana penghubung dan pengelolaan pembayaran.</li>
                        <li>Jika Anda tidak menyetujui ketentuan ini, mohon berhenti menggunakan layanan TemuMUA.</li>
                    </ul>
                </section>

                <section id="bagian-2" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">02</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Kelayakan dan keamanan akun</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Pengguna wajib berusia minimal 18 tahun atau memperoleh persetujuan orang tua/wali yang sah. Pengguna bertanggung jawab atas kebenaran data yang diberikan saat mendaftar.</li>
                        <li>Data akun harus benar, lengkap, dan mutakhir. Pengguna dilarang membuat akun palsu, menggunakan identitas orang lain, atau mengalihkan akun tanpa persetujuan Pengelola.</li>
                        <li>Pengguna wajib menjaga kerahasiaan password dan seluruh aktivitas yang terjadi pada akunnya, serta segera memberi tahu admin apabila terdapat akses yang tidak sah.</li>
                        <li>Akun MUA wajib memverifikasi alamat email dan melengkapi verifikasi identitas berupa foto KTP sebelum dapat tampil dan menerima reservasi. Foto KTP hanya dapat diakses oleh admin yang berwenang untuk keperluan verifikasi.</li>
                        <li>Pengelola berhak menolak, menangguhkan, atau menonaktifkan akun yang melanggar ketentuan ini, memberikan data palsu, melakukan penipuan, atau merugikan pengguna lain.</li>
                    </ul>
                </section>

                <section id="bagian-3" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">03</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Pemesanan dan jadwal</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Klien dapat memilih paket layanan, tanggal, dan jam yang tersedia pada halaman profil MUA. Informasi jam yang bertanda “Terisi” tidak dapat dipilih.</li>
                        <li>Ketersediaan slot dihitung berdasarkan jadwal operasional MUA dan booking aktif. Slot dapat berubah sewaktu-waktu sampai booking dikonfirmasi setelah pembayaran diverifikasi.</li>
                        <li>Pengajuan booking berstatus menunggu persetujuan MUA. Setelah MUA menerima pengajuan, klien wajib menyelesaikan pembayaran dalam batas waktu yang tertera pada halaman booking.</li>
                        <li>Reservasi yang belum dibayar sampai batas waktu berakhir dapat dibatalkan otomatis oleh sistem, dan slotnya kembali tersedia untuk klien lain.</li>
                        <li>Klien wajib memberikan informasi lokasi, tanggal, jam, dan catatan acara yang benar. Perubahan jadwal mengikuti ketentuan pembatalan dan perubahan jadwal pada bagian 6.</li>
                    </ul>
                </section>

                <section id="bagian-4" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">04</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Pembayaran dan verifikasi</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Pembayaran hanya dilakukan dengan transfer ke rekening resmi platform yang tercantum pada halaman booking. Pengguna dilarang melakukan transfer ke rekening pribadi MUA atau di luar platform untuk menghindari ketentuan layanan.</li>
                        <li>Klien dapat memilih pembayaran DP 50% atau lunas. Nominal transfer wajib sesuai dengan tagihan yang tertera pada halaman booking, termasuk untuk pelunasan sisa pembayaran.</li>
                        <li>Bukti transfer diverifikasi oleh admin. Bukti yang tidak sesuai nominal, tidak jelas, atau tidak dapat diverifikasi dapat ditolak beserta alasannya. Klien dapat mengunggah ulang bukti selama booking masih aktif dan belum melewati batas waktu.</li>
                        <li>Booking dikonfirmasi setelah pembayaran DP atau lunas terverifikasi. Pelunasan wajib diselesaikan sebelum layanan selesai.</li>
                        <li>Setelah pelunasan terverifikasi, sistem merilis kode penyelesaian 4 digit kepada klien. Klien memberikan kode tersebut kepada MUA setelah sesi rias selesai dilaksanakan. MUA tidak dapat menyelesaikan booking tanpa kode tersebut.</li>
                    </ul>
                </section>

                <section id="bagian-5" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">05</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Komisi platform dan pencairan dana</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Pengelola mengenakan komisi platform sebesar {{ (float) config('commission.default_rate', 5) }}% dari nilai booking yang telah diselesaikan dan diverifikasi dengan kode penyelesaian.</li>
                        <li>Pendapatan bersih MUA adalah nilai booking dikurangi komisi platform. Saldo bersih tersebut ditampilkan pada dashboard MUA dan dapat diajukan untuk dicairkan.</li>
                        <li>Pengajuan pencairan minimal Rp{{ number_format((float) config('commission.min_payout', 50000), 0, ',', '.') }} dan hanya dapat dilakukan melalui fitur pencairan pada akun MUA. Pencairan diproses setelah disetujui admin, dengan bukti transfer yang tersedia pada akun MUA.</li>
                        <li>MUA bertanggung jawab atas kebenaran nama bank, nomor rekening, dan nama pemilik rekening. Kerugian akibat kesalahan data rekening menjadi tanggung jawab MUA.</li>
                        <li>Pengajuan pencairan yang ditolak akan dikembalikan ke saldo MUA disertai catatan admin. Pengelola berhak menunda atau membatalkan pencairan apabila terdapat indikasi penipuan, sengketa, atau kesalahan sistem.</li>
                        <li>Perubahan besaran komisi akan diumumkan terlebih dahulu dan tidak berlaku surut terhadap booking yang telah selesai sebelum perubahan diumumkan.</li>
                    </ul>
                </section>

                <section id="bagian-6" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">06</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Pembatalan, perubahan jadwal, dan pengembalian dana</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Pembatalan mandiri melalui aplikasi hanya tersedia untuk reservasi yang belum memiliki pembayaran terverifikasi (status menunggu atau menunggu pembayaran dengan status pembayaran belum dibayar).</li>
                        <li>Pembatalan atau perubahan jadwal setelah pembayaran terverifikasi harus disepakati oleh klien dan MUA serta dilaporkan kepada admin. Pengelola akan membantu mediasi berdasarkan bukti transaksi dan komunikasi yang tersedia.</li>
                        <li>Pengembalian dana (refund) belum diproses secara otomatis oleh sistem. Permintaan pengembalian dana diajukan kepada admin dan diputuskan secara kasus per kasus dengan mempertimbangkan kesiapan MUA, waktu pembatalan, biaya yang telah dikeluarkan, serta bukti pendukung.</li>
                        <li>Apabila pengembalian dana disetujui, dana dikembalikan secara manual ke rekening klien dalam waktu yang wajar. Biaya transfer atau biaya pihak ketiga dapat diperhitungkan sesuai kebijakan yang berlaku.</li>
                        <li>Keadaan memaksa (force majeure) seperti bencana alam, gangguan kesehatan mendadak, atau kebijakan pemerintah akan diselesaikan secara musyawarah dengan mempertimbangkan kondisi para pihak.</li>
                    </ul>
                </section>

                <section id="bagian-7" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">07</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Kewajiban MUA</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>MUA wajib memberikan informasi layanan, harga, durasi, dan jadwal yang akurat serta melaksanakan jasa sesuai kesepakatan dan standar profesional yang wajar.</li>
                        <li>MUA wajib memastikan seluruh foto portofolio dan konten yang diunggah adalah karya sendiri atau telah memperoleh izin dari pemilik hak terkait.</li>
                        <li>MUA wajib hadir tepat waktu, membawa peralatan yang layak dan higienis, serta mengikuti protokol kesehatan dan keselamatan yang berlaku.</li>
                        <li>MUA dilarang meminta pembayaran di luar platform, mengarahkan klien untuk membatalkan booking di platform, atau meminta klien memberikan ulasan palsu.</li>
                        <li>MUA bertindak sebagai penyedia jasa mandiri dan bertanggung jawab atas kewajiban perpajakan serta kewajiban hukum lainnya terkait jasanya. Hubungan antara MUA dan Pengelola bukan hubungan kerja atau keagenan.</li>
                    </ul>
                </section>

                <section id="bagian-8" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">08</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Kewajiban klien</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Klien wajib memberikan alamat lokasi, informasi acara, dan kontak yang benar serta memastikan tempat rias aman dan layak digunakan.</li>
                        <li>Klien wajib hadir atau siap pada waktu yang disepakati dan memperlakukan MUA dengan hormat.</li>
                        <li>Klien dilarang melakukan pelecehan, ancaman, diskriminasi, atau memberikan data pribadi pihak lain tanpa izin.</li>
                    </ul>
                </section>

                <section id="bagian-9" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">09</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Konten dan hak kekayaan intelektual</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>MUA tetap memiliki hak atas foto portofolio dan konten profilnya. Dengan mengunggah konten, MUA memberikan kepada Pengelola lisensi non-eksklusif, bebas royalti, dan dapat dicabut untuk menampilkan, menyesuaikan ukuran, dan mempromosikan konten tersebut di platform.</li>
                        <li>MUA menjamin memiliki hak atau persetujuan yang diperlukan atas seluruh konten yang diunggah, termasuk persetujuan orang yang tampak dalam foto.</li>
                        <li>Ulasan dan konten yang dikirim pengguna dapat ditampilkan di platform. Pengelola berhak menghapus konten yang melanggar hukum, menyesatkan, atau merugikan pihak lain.</li>
                        <li>Nama, logo, tampilan, dan materi TemuMUA dilindungi hak kekayaan intelektual Pengelola dan tidak boleh digunakan tanpa izin tertulis.</li>
                    </ul>
                </section>

                <section id="bagian-10" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">10</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Larangan penggunaan</h2>
                    <p class="mt-4">Pengguna dilarang:</p>
                    <ul class="mt-3 list-disc space-y-2 pl-5">
                        <li>Memberikan data palsu, memalsukan bukti pembayaran, atau melakukan penipuan dalam bentuk apa pun.</li>
                        <li>Melakukan transaksi di luar platform untuk menghindari komisi atau ketentuan layanan.</li>
                        <li>Mengakses sistem secara tidak sah, mengirim spam, menyebarkan malware, atau mengganggu keamanan dan ketersediaan layanan.</li>
                        <li>Mengunggah konten yang melanggar hukum, mengandung kebencian, pornografi, kekerasan, atau melanggar hak pihak lain.</li>
                    </ul>
                </section>

                <section id="bagian-11" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">11</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Batasan tanggung jawab</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>TemuMUA menyediakan sarana penghubung, pencatatan transaksi, dan dukungan administrasi. Pelaksanaan teknis jasa rias merupakan tanggung jawab MUA sebagai penyedia jasa.</li>
                        <li>Pengelola tidak bertanggung jawab atas kerugian tidak langsung, kehilangan keuntungan, atau kerugian yang timbul dari kesepakatan di luar ketentuan platform, sepanjang telah melakukan upaya wajar sesuai hukum yang berlaku.</li>
                        <li>Pengelola tidak bertanggung jawab atas gangguan layanan yang disebabkan oleh pemeliharaan sistem, gangguan internet, atau keadaan memaksa di luar kendali yang wajar, namun akan berupaya memulihkan layanan secepatnya.</li>
                        <li>Pembatasan tanggung jawab ini tidak mengecualikan tanggung jawab yang tidak dapat dibatasi menurut hukum yang berlaku di Indonesia.</li>
                    </ul>
                </section>

                <section id="bagian-12" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">12</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Perubahan ketentuan dan penghentian layanan</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Pengelola dapat memperbarui Syarat &amp; Ketentuan ini dari waktu ke waktu. Perubahan berlaku setelah dipublikasikan pada halaman ini dan pengguna disarankan meninjaunya secara berkala.</li>
                        <li>Perubahan material akan diupayakan untuk diberitahukan melalui email atau pemberitahuan di platform sebelum berlaku.</li>
                        <li>Pengguna dapat berhenti menggunakan layanan kapan saja. Pengelola dapat menangguhkan atau mengakhiri akses akun apabila terjadi pelanggaran ketentuan atau kewajiban hukum.</li>
                    </ul>
                </section>

                <section id="bagian-13" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">13</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Hukum yang berlaku dan penyelesaian sengketa</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Syarat &amp; Ketentuan ini tunduk pada hukum Republik Indonesia.</li>
                        <li>Setiap sengketa akan diupayakan penyelesaian secara musyawarah terlebih dahulu dalam jangka waktu yang wajar. Apabila musyawarah tidak mencapai kesepakatan, sengketa diselesaikan melalui jalur hukum yang berwenang di Indonesia.</li>
                        <li>Apabila salah satu ketentuan dinyatakan tidak berlaku, ketentuan lainnya tetap berlaku dan mengikat.</li>
                    </ul>
                </section>

                <section id="bagian-14" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">14</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Kontak</h2>
                    <p class="mt-4">Pertanyaan, keluhan, atau pemberitahuan terkait Syarat &amp; Ketentuan ini dapat disampaikan kepada pengelola melalui kontak resmi berikut:</p>
                    <ul class="mt-3 list-disc space-y-2 pl-5">
                        <li>Pengelola: {{ $operator }}</li>
                        <li>Email:
                            @if($emailIsValid)
                                <a href="mailto:{{ $legalEmail }}" class="underline decoration-[#221a16]/25 underline-offset-4 hover:text-[#221a16]">{{ $legalEmail }}</a>
                            @else
                                {{ $legalEmail }}
                            @endif
                        </li>
                        <li>Alamat: {{ $legalAddress }}</li>
                    </ul>
                </section>
            </div>
        </div>
    </main>

    <footer class="mt-16 border-t border-[#221a16]/15 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-5xl flex-col justify-between gap-3 text-xs text-[#221a16]/45 sm:flex-row sm:items-center">
            <span>&copy; 2026 TemuMUA &mdash; {{ $operator }}</span>
            <div class="flex items-center gap-5">
                <a href="{{ route('legal.terms') }}" class="underline decoration-[#221a16]/25 underline-offset-4 hover:text-[#221a16]">Syarat &amp; Ketentuan</a>
                <a href="{{ route('legal.privacy') }}" class="underline decoration-[#221a16]/25 underline-offset-4 hover:text-[#221a16]">Kebijakan Privasi</a>
            </div>
        </div>
    </footer>
    @include('partials.cookie-consent')
</body>
</html>
