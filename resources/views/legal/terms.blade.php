<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Syarat &amp; Ketentuan - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    @php
        $operator = config('legal.operator_name');
        $legalEmail = config('legal.contact_email');
        $legalAddress = config('legal.contact_address');
        $emailIsValid = filter_var($legalEmail, FILTER_VALIDATE_EMAIL) !== false;
    @endphp

    <header class="border-b border-ink/10 bg-paper">
        <div class="mx-auto flex h-16 max-w-4xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="font-display text-2xl font-medium tracking-tight">TemuMUA</a>
            <a href="{{ route('home') }}" class="text-sm text-ink/60 underline decoration-ink/25 underline-offset-4 hover:text-ink">Kembali ke beranda</a>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:py-14">
        <p class="text-xs font-medium uppercase tracking-wider text-ink/45">Legal</p>
        <h1 class="mt-2 font-display text-4xl font-normal tracking-tight">Syarat &amp; Ketentuan</h1>
        <p class="mt-3 text-sm text-ink/55">
            Terakhir diperbarui: {{ config('legal.effective_date') }} · Versi {{ config('legal.version') }}
        </p>

        <div class="mt-8 space-y-8 rounded-2xl border border-ink/10 bg-white p-6 text-sm leading-relaxed text-ink/75 sm:p-8">
            <p>
                Syarat &amp; Ketentuan ini mengatur penggunaan platform TemuMUA. Dengan mendaftar, mengakses,
                atau menggunakan layanan, Anda dianggap telah membaca, memahami, dan menyetujui seluruh ketentuan
                di bawah ini beserta Kebijakan Privasi yang merupakan bagian tidak terpisahkan dari syarat ini.
            </p>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">1. Identitas pengelola dan ruang lingkup layanan</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Platform TemuMUA dikelola oleh {{ $operator }} (“Kami” atau “Pengelola”).</li>
                    <li>TemuMUA adalah direktori dan sarana pemesanan jasa makeup artist (MUA), serta mengelola verifikasi mitra, pencatatan transaksi, pembayaran, dan dukungan administrasi.</li>
                    <li>Perjanjian pelaksanaan jasa rias dibuat langsung antara klien dan MUA. TemuMUA tidak menjadi pihak dalam perjanjian jasa tersebut, tetapi menyediakan sarana penghubung dan pengelolaan pembayaran.</li>
                    <li>Jika Anda tidak menyetujui ketentuan ini, mohon berhenti menggunakan layanan TemuMUA.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">2. Kelayakan dan keamanan akun</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Pengguna wajib berusia minimal 18 tahun atau memperoleh persetujuan orang tua/wali yang sah. Pengguna bertanggung jawab atas kebenaran data yang diberikan saat mendaftar.</li>
                    <li>Data akun harus benar, lengkap, dan mutakhir. Pengguna dilarang membuat akun palsu, menggunakan identitas orang lain, atau mengalihkan akun tanpa persetujuan Pengelola.</li>
                    <li>Pengguna wajib menjaga kerahasiaan password dan seluruh aktivitas yang terjadi pada akunnya, serta segera memberi tahu admin apabila terdapat akses yang tidak sah.</li>
                    <li>Akun MUA wajib memverifikasi alamat email dan melengkapi verifikasi identitas berupa foto KTP sebelum dapat tampil dan menerima reservasi. Foto KTP hanya dapat diakses oleh admin yang berwenang untuk keperluan verifikasi.</li>
                    <li>Pengelola berhak menolak, menangguhkan, atau menonaktifkan akun yang melanggar ketentuan ini, memberikan data palsu, melakukan penipuan, atau merugikan pengguna lain.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">3. Pemesanan dan jadwal</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Klien dapat memilih paket layanan, tanggal, dan jam yang tersedia pada halaman profil MUA. Informasi jam yang bertanda “Terisi” tidak dapat dipilih.</li>
                    <li>Ketersediaan slot dihitung berdasarkan jadwal operasional MUA dan booking aktif. Slot dapat berubah sewaktu-waktu sampai booking dikonfirmasi setelah pembayaran diverifikasi.</li>
                    <li>Pengajuan booking berstatus menunggu persetujuan MUA. Setelah MUA menerima pengajuan, klien wajib menyelesaikan pembayaran dalam batas waktu yang tertera pada halaman booking.</li>
                    <li>Reservasi yang belum dibayar sampai batas waktu berakhir dapat dibatalkan otomatis oleh sistem, dan slotnya kembali tersedia untuk klien lain.</li>
                    <li>Klien wajib memberikan informasi lokasi, tanggal, jam, dan catatan acara yang benar. Perubahan jadwal mengikuti ketentuan pembatalan dan perubahan jadwal pada bagian 6.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">4. Pembayaran dan verifikasi</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Pembayaran hanya dilakukan dengan transfer ke rekening resmi platform yang tercantum pada halaman booking. Pengguna dilarang melakukan transfer ke rekening pribadi MUA atau di luar platform untuk menghindari ketentuan layanan.</li>
                    <li>Klien dapat memilih pembayaran DP 50% atau lunas. Nominal transfer wajib sesuai dengan tagihan yang tertera pada halaman booking, termasuk untuk pelunasan sisa pembayaran.</li>
                    <li>Bukti transfer diverifikasi oleh admin. Bukti yang tidak sesuai nominal, tidak jelas, atau tidak dapat diverifikasi dapat ditolak beserta alasannya. Klien dapat mengunggah ulang bukti selama booking masih aktif dan belum melewati batas waktu.</li>
                    <li>Booking dikonfirmasi setelah pembayaran DP atau lunas terverifikasi. Pelunasan wajib diselesaikan sebelum layanan selesai.</li>
                    <li>Setelah pelunasan terverifikasi, sistem merilis kode penyelesaian 4 digit kepada klien. Klien memberikan kode tersebut kepada MUA setelah sesi rias selesai dilaksanakan. MUA tidak dapat menyelesaikan booking tanpa kode tersebut.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">5. Komisi platform dan pencairan dana</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Pengelola mengenakan komisi platform sebesar {{ (float) config('commission.default_rate', 5) }}% dari nilai booking yang telah diselesaikan dan diverifikasi dengan kode penyelesaian.</li>
                    <li>Pendapatan bersih MUA adalah nilai booking dikurangi komisi platform. Saldo bersih tersebut ditampilkan pada dashboard MUA dan dapat diajukan untuk dicairkan.</li>
                    <li>Pengajuan pencairan minimal Rp{{ number_format((float) config('commission.min_payout', 50000), 0, ',', '.') }} dan hanya dapat dilakukan melalui fitur pencairan pada akun MUA. Pencairan diproses setelah disetujui admin, dengan bukti transfer yang tersedia pada akun MUA.</li>
                    <li>MUA bertanggung jawab atas kebenaran nama bank, nomor rekening, dan nama pemilik rekening. Kerugian akibat kesalahan data rekening menjadi tanggung jawab MUA.</li>
                    <li>Pengajuan pencairan yang ditolak akan dikembalikan ke saldo MUA disertai catatan admin. Pengelola berhak menunda atau membatalkan pencairan apabila terdapat indikasi penipuan, sengketa, atau kesalahan sistem.</li>
                    <li>Perubahan besaran komisi akan diumumkan terlebih dahulu dan tidak berlaku surut terhadap booking yang telah selesai sebelum perubahan diumumkan.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">6. Pembatalan, perubahan jadwal, dan pengembalian dana</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Pembatalan mandiri melalui aplikasi hanya tersedia untuk reservasi yang belum memiliki pembayaran terverifikasi (status menunggu atau menunggu pembayaran dengan status pembayaran belum dibayar).</li>
                    <li>Pembatalan atau perubahan jadwal setelah pembayaran terverifikasi harus disepakati oleh klien dan MUA serta dilaporkan kepada admin. Pengelola akan membantu mediasi berdasarkan bukti transaksi dan komunikasi yang tersedia.</li>
                    <li>Pengembalian dana (refund) belum diproses secara otomatis oleh sistem. Permintaan pengembalian dana diajukan kepada admin dan diputuskan secara kasus per kasus dengan mempertimbangkan kesiapan MUA, waktu pembatalan, biaya yang telah dikeluarkan, serta bukti pendukung.</li>
                    <li>Apabila pengembalian dana disetujui, dana dikembalikan secara manual ke rekening klien dalam waktu yang wajar. Biaya transfer atau biaya pihak ketiga dapat diperhitungkan sesuai kebijakan yang berlaku.</li>
                    <li>Keadaan memaksa (force majeure) seperti bencana alam, gangguan kesehatan mendadak, atau kebijakan pemerintah akan diselesaikan secara musyawarah dengan mempertimbangkan kondisi para pihak.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">7. Kewajiban MUA</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>MUA wajib memberikan informasi layanan, harga, durasi, dan jadwal yang akurat serta melaksanakan jasa sesuai kesepakatan dan standar profesional yang wajar.</li>
                    <li>MUA wajib memastikan seluruh foto portofolio dan konten yang diunggah adalah karya sendiri atau telah memperoleh izin dari pemilik hak terkait.</li>
                    <li>MUA wajib hadir tepat waktu, membawa peralatan yang layak dan higienis, serta mengikuti protokol kesehatan dan keselamatan yang berlaku.</li>
                    <li>MUA dilarang meminta pembayaran di luar platform, mengarahkan klien untuk membatalkan booking di platform, atau meminta klien memberikan ulasan palsu.</li>
                    <li>MUA bertindak sebagai penyedia jasa mandiri dan bertanggung jawab atas kewajiban perpajakan serta kewajiban hukum lainnya terkait jasanya. Hubungan antara MUA dan Pengelola bukan hubungan kerja atau keagenan.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">8. Kewajiban klien</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Klien wajib memberikan alamat lokasi, informasi acara, dan kontak yang benar serta memastikan tempat rias aman dan layak digunakan.</li>
                    <li>Klien wajib hadir atau siap pada waktu yang disepakati dan memperlakukan MUA dengan hormat.</li>
                    <li>Klien dilarang melakukan pelecehan, ancaman, diskriminasi, atau memberikan data pribadi pihak lain tanpa izin.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">9. Konten dan hak kekayaan intelektual</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>MUA tetap memiliki hak atas foto portofolio dan konten profilnya. Dengan mengunggah konten, MUA memberikan kepada Pengelola lisensi non-eksklusif, bebas royalti, dan dapat dicabut untuk menampilkan, menyesuaikan ukuran, dan mempromosikan konten tersebut di platform.</li>
                    <li>MUA menjamin memiliki hak atau persetujuan yang diperlukan atas seluruh konten yang diunggah, termasuk persetujuan orang yang tampak dalam foto.</li>
                    <li>Ulasan dan konten yang dikirim pengguna dapat ditampilkan di platform. Pengelola berhak menghapus konten yang melanggar hukum, menyesatkan, atau merugikan pihak lain.</li>
                    <li>Nama, logo, tampilan, dan materi TemuMUA dilindungi hak kekayaan intelektual Pengelola dan tidak boleh digunakan tanpa izin tertulis.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">10. Larangan penggunaan</h2>
                <p class="mt-2">Pengguna dilarang:</p>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Memberikan data palsu, memalsukan bukti pembayaran, atau melakukan penipuan dalam bentuk apa pun.</li>
                    <li>Melakukan transaksi di luar platform untuk menghindari komisi atau ketentuan layanan.</li>
                    <li>Mengakses sistem secara tidak sah, mengirim spam, menyebarkan malware, atau mengganggu keamanan dan ketersediaan layanan.</li>
                    <li>Mengunggah konten yang melanggar hukum, mengandung kebencian, pornografi, kekerasan, atau melanggar hak pihak lain.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">11. Batasan tanggung jawab</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>TemuMUA menyediakan sarana penghubung, pencatatan transaksi, dan dukungan administrasi. Pelaksanaan teknis jasa rias merupakan tanggung jawab MUA sebagai penyedia jasa.</li>
                    <li>Pengelola tidak bertanggung jawab atas kerugian tidak langsung, kehilangan keuntungan, atau kerugian yang timbul dari kesepakatan di luar ketentuan platform, sepanjang telah melakukan upaya wajar sesuai hukum yang berlaku.</li>
                    <li>Pengelola tidak bertanggung jawab atas gangguan layanan yang disebabkan oleh pemeliharaan sistem, gangguan internet, atau keadaan memaksa di luar kendali yang wajar, namun akan berupaya memulihkan layanan secepatnya.</li>
                    <li>Pembatasan tanggung jawab ini tidak mengecualikan tanggung jawab yang tidak dapat dibatasi menurut hukum yang berlaku di Indonesia.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">12. Perubahan ketentuan dan penghentian layanan</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Pengelola dapat memperbarui Syarat &amp; Ketentuan ini dari waktu ke waktu. Perubahan berlaku setelah dipublikasikan pada halaman ini dan pengguna disarankan meninjaunya secara berkala.</li>
                    <li>Perubahan material akan diupayakan untuk diberitahukan melalui email atau pemberitahuan di platform sebelum berlaku.</li>
                    <li>Pengguna dapat berhenti menggunakan layanan kapan saja. Pengelola dapat menangguhkan atau mengakhiri akses akun apabila terjadi pelanggaran ketentuan atau kewajiban hukum.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">13. Hukum yang berlaku dan penyelesaian sengketa</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Syarat &amp; Ketentuan ini tunduk pada hukum Republik Indonesia.</li>
                    <li>Setiap sengketa akan diupayakan penyelesaian secara musyawarah terlebih dahulu dalam jangka waktu yang wajar. Apabila musyawarah tidak mencapai kesepakatan, sengketa diselesaikan melalui jalur hukum yang berwenang di Indonesia.</li>
                    <li>Apabila salah satu ketentuan dinyatakan tidak berlaku, ketentuan lainnya tetap berlaku dan mengikat.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">14. Kontak</h2>
                <p class="mt-2">Pertanyaan, keluhan, atau pemberitahuan terkait Syarat &amp; Ketentuan ini dapat disampaikan kepada pengelola melalui kontak resmi berikut:</p>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Pengelola: {{ $operator }}</li>
                    <li>Email:
                        @if($emailIsValid)
                            <a href="mailto:{{ $legalEmail }}" class="underline decoration-ink/25 underline-offset-4 hover:text-ink">{{ $legalEmail }}</a>
                        @else
                            {{ $legalEmail }}
                        @endif
                    </li>
                    <li>Alamat: {{ $legalAddress }}</li>
                </ul>
            </section>
        </div>
    </main>
</body>
</html>
