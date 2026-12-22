<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kebijakan Privasi - TemuMUA</title>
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
            <h1 class="mt-3 font-display text-[2.8rem] font-normal leading-[0.98] tracking-[-0.03em] sm:text-[3.6rem]">Kebijakan Privasi</h1>
            <p class="mt-4 text-sm text-[#221a16]/55">
                Terakhir diperbarui {{ config('legal.effective_date') }}, Versi {{ config('legal.version') }}.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 items-start gap-10 lg:grid-cols-[14rem_1fr]">

            <nav class="hidden lg:sticky lg:top-24 lg:block" aria-label="Daftar isi">
                <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#221a16]/40">Daftar isi</span>
                <ol class="mt-4 space-y-2 border-l border-[#221a16]/15 pl-4 text-[13px] leading-snug text-[#221a16]/55">
                    <li><a href="#bagian-1" class="transition-colors hover:text-[#221a16]">1. Pengendali data pribadi</a></li>
                    <li><a href="#bagian-2" class="transition-colors hover:text-[#221a16]">2. Data yang dikumpulkan</a></li>
                    <li><a href="#bagian-3" class="transition-colors hover:text-[#221a16]">3. Tujuan pemrosesan</a></li>
                    <li><a href="#bagian-4" class="transition-colors hover:text-[#221a16]">4. Masa retensi data</a></li>
                    <li><a href="#bagian-5" class="transition-colors hover:text-[#221a16]">5. Berbagi data</a></li>
                    <li><a href="#bagian-6" class="transition-colors hover:text-[#221a16]">6. Transfer lintas negara</a></li>
                    <li><a href="#bagian-7" class="transition-colors hover:text-[#221a16]">7. Keamanan data</a></li>
                    <li><a href="#bagian-8" class="transition-colors hover:text-[#221a16]">8. Hak subjek data</a></li>
                    <li><a href="#bagian-9" class="transition-colors hover:text-[#221a16]">9. Cookie</a></li>
                    <li><a href="#bagian-10" class="transition-colors hover:text-[#221a16]">10. Data anak</a></li>
                    <li><a href="#bagian-11" class="transition-colors hover:text-[#221a16]">11. Perubahan kebijakan</a></li>
                    <li><a href="#bagian-12" class="transition-colors hover:text-[#221a16]">12. Kontak</a></li>
                </ol>
            </nav>

            <div class="min-w-0 space-y-10 text-sm leading-7 text-[#221a16]/70">
                <p class="border-l-2 border-[#221a16] pl-5 font-display text-lg leading-8 tracking-[-0.01em] text-[#221a16]/80">
                    Kebijakan Privasi ini menjelaskan bagaimana TemuMUA mengumpulkan, menggunakan, menyimpan,
                    melindungi, dan membagikan data pribadi pengguna sesuai dengan Undang-Undang Nomor 27 Tahun 2022
                    tentang Perlindungan Data Pribadi (“UU PDP”). Dengan menggunakan layanan TemuMUA, Anda menyetujui
                    praktik yang dijelaskan dalam kebijakan ini.
                </p>

                <section id="bagian-1" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">01</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Pengendali data pribadi dan kontak</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Data pribadi pengguna diproses oleh {{ $operator }} sebagai pengelola platform TemuMUA.</li>
                        <li>Pertanyaan, permintaan hak subjek data, atau keluhan terkait data pribadi dapat disampaikan melalui email
                            @if($emailIsValid)
                                <a href="mailto:{{ $legalEmail }}" class="underline decoration-[#221a16]/25 underline-offset-4 hover:text-[#221a16]">{{ $legalEmail }}</a>
                            @else
                                {{ $legalEmail }}
                            @endif
                            atau alamat {{ $legalAddress }}.
                        </li>
                    </ul>
                </section>

                <section id="bagian-2" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">02</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Data pribadi yang kami kumpulkan</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li><strong class="font-medium text-[#221a16]">Data akun:</strong> nama lengkap, alamat email, nomor WhatsApp/telepon, peran akun (klien/MUA/admin), waktu persetujuan syarat dan kebijakan, serta password yang disimpan dalam bentuk hash.</li>
                        <li><strong class="font-medium text-[#221a16]">Data profil MUA:</strong> nama studio, kota domisili, bio, username Instagram, foto portofolio, jadwal operasional, serta foto KTP untuk keperluan verifikasi identitas.</li>
                        <li><strong class="font-medium text-[#221a16]">Data transaksi:</strong> paket layanan, tanggal dan jam acara, alamat lokasi janji rias, catatan pesanan, nominal pembayaran, nama pengirim, bank/e-wallet, bukti transfer, kode penyelesaian, data rekening pencairan, dan riwayat ulasan.</li>
                        <li><strong class="font-medium text-[#221a16]">Data komunikasi:</strong> korespondensi dengan admin atau informasi yang Anda kirimkan melalui layanan dukungan.</li>
                        <li><strong class="font-medium text-[#221a16]">Data teknis:</strong> alamat IP, jenis perangkat/browser, log akses, cookie sesi yang diperlukan untuk keamanan dan operasional layanan, serta cookie analitik apabila Anda memberikan persetujuan.</li>
                    </ul>
                </section>

                <section id="bagian-3" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">03</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Tujuan dan dasar hukum pemrosesan</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li><strong class="font-medium text-[#221a16]">Persetujuan:</strong> pemrosesan data akun dan penggunaan layanan berdasarkan persetujuan yang diberikan saat mendaftar dan mencentang Syarat &amp; Ketentuan. Penggunaan cookie analitik juga didasarkan pada persetujuan terpisah melalui banner cookie.</li>
                        <li><strong class="font-medium text-[#221a16]">Pelaksanaan perjanjian:</strong> memproses reservasi, memverifikasi pembayaran, menghitung komisi, memproses pencairan dana, dan menghubungkan klien dengan MUA terkait.</li>
                        <li><strong class="font-medium text-[#221a16]">Kewajiban hukum:</strong> memenuhi ketentuan perpajakan, akuntansi, perlindungan konsumen, serta permintaan aparat penegak hukum yang berwenang.</li>
                        <li><strong class="font-medium text-[#221a16]">Kepentingan sah:</strong> mencegah penipuan, penyalahgunaan, menjaga keamanan sistem, dan meningkatkan kualitas layanan dengan tetap memperhatikan hak dan kebebasan pengguna.</li>
                        <li>Data KTP dan bukti transfer hanya diakses oleh admin yang berwenang untuk verifikasi dan tidak ditampilkan secara publik.</li>
                    </ul>
                </section>

                <section id="bagian-4" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">04</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Masa retensi data</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Data akun disimpan selama akun pengguna aktif dan selama diperlukan untuk penyediaan layanan.</li>
                        <li>Foto KTP dan data verifikasi disimpan selama masa kemitraan MUA dan untuk jangka waktu yang diperlukan guna memenuhi kewajiban hukum atau penyelesaian sengketa.</li>
                        <li>Data transaksi, pembayaran, pencairan, dan perpajakan disimpan sesuai jangka waktu yang diwajibkan oleh peraturan perpajakan, akuntansi, dan hukum yang berlaku.</li>
                        <li>Setelah masa retensi berakhir, data akan dihapus atau dianonimkan secara aman, kecuali terdapat kewajiban hukum untuk tetap menyimpannya.</li>
                    </ul>
                </section>

                <section id="bagian-5" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">05</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Berbagi data dengan pihak lain</h2>
                    <p class="mt-4">Kami tidak menjual data pribadi pengguna. Data dapat dibagikan secara terbatas kepada:</p>
                    <ul class="mt-3 list-disc space-y-2 pl-5">
                        <li>MUA atau klien terkait sejauh diperlukan untuk pelaksanaan reservasi, misalnya nama, nomor WhatsApp, jadwal, dan alamat acara.</li>
                        <li>Penyedia layanan teknologi yang mendukung operasional platform, seperti penyedia hosting, penyimpanan berkas cloud (saat ini Supabase), layanan email, dan pemeliharaan sistem, dengan kewajiban menjaga kerahasiaan data.</li>
                        <li>Penyedia analitik web, yaitu Google Analytics 4 (Google), untuk mengukur penggunaan situs berdasarkan persetujuan cookie analitik Anda.</li>
                        <li>Bank, lembaga pembayaran, atau pihak terkait lain yang diperlukan untuk memproses pembayaran dan pencairan dana.</li>
                        <li>Konsultan hukum, akuntan, atau auditor profesional sejauh diperlukan untuk kepatuhan dan penyelesaian sengketa.</li>
                        <li>Aparat penegak hukum atau pihak berwenang apabila diwajibkan oleh peraturan perundang-undangan atau perintah yang sah.</li>
                    </ul>
                </section>

                <section id="bagian-6" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">06</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Transfer data ke luar wilayah Indonesia</h2>
                    <p class="mt-4">
                        Sebagian penyedia layanan teknologi kami, termasuk penyimpanan berkas cloud dan layanan analitik web
                        (Google Analytics), dapat memproses atau menyimpan data di luar wilayah Indonesia. Dalam hal terjadi transfer lintas negara, kami akan
                        memastikan tersedianya tingkat perlindungan data yang memadai sesuai ketentuan UU PDP, antara lain
                        melalui perjanjian pemrosesan data, pengaturan akses, dan pengamanan teknis yang wajar.
                    </p>
                </section>

                <section id="bagian-7" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">07</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Keamanan data pribadi</h2>
                    <ul class="mt-4 list-disc space-y-2 pl-5">
                        <li>Kami menerapkan langkah teknis dan organisasi yang wajar, termasuk hashing password, verifikasi email, pembatasan akses berbasis peran, koneksi terenkripsi (HTTPS), serta pemantauan akses dan pembaruan sistem secara berkala.</li>
                        <li>Akses terhadap data sensitif seperti KTP dan bukti transfer dibatasi hanya untuk admin yang membutuhkan.</li>
                        <li>Meskipun demikian, tidak ada sistem yang sepenuhnya bebas risiko. Apabila terjadi kegagalan perlindungan data pribadi, kami akan menindaklanjuti sesuai prosedur dan memberitahukan kepada pengguna serta pihak berwenang sesuai ketentuan UU PDP.</li>
                        <li>Pengguna juga wajib menjaga kerahasiaan password dan tidak membagikan akses akun kepada pihak lain.</li>
                    </ul>
                </section>

                <section id="bagian-8" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">08</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Hak pengguna sebagai subjek data</h2>
                    <p class="mt-4">Sesuai UU PDP, pengguna berhak untuk:</p>
                    <ul class="mt-3 list-disc space-y-2 pl-5">
                        <li>Memperoleh informasi dan mengakses data pribadinya yang kami simpan.</li>
                        <li>Memperbarui atau mengoreksi data pribadi yang tidak akurat melalui pengaturan profil atau menghubungi admin.</li>
                        <li>Menarik kembali persetujuan pemrosesan data pribadi, dengan memahami bahwa layanan tertentu mungkin tidak dapat dilanjutkan setelahnya.</li>
                        <li>Meminta penghapusan data pribadi yang tidak lagi diperlukan, kecuali terdapat kewajiban hukum yang mengharuskan penyimpanan.</li>
                        <li>Mengajukan keberatan atas pemrosesan tertentu atau meminta pembatasan pemrosesan.</li>
                        <li>Memperoleh data pribadinya dalam format yang dapat dibaca secara elektronik dan mengirimkannya kepada pihak lain sejauh dimungkinkan secara teknis.</li>
                        <li>Mengajukan keluhan kepada otoritas pengawas perlindungan data pribadi yang berwenang.</li>
                    </ul>
                    <p class="mt-4">
                        Permintaan dapat disampaikan melalui kontak pada bagian 1. Kami dapat meminta verifikasi identitas
                        untuk melindungi akun Anda dan akan menindaklanjuti permintaan sesuai batas waktu yang ditentukan
                        dalam peraturan yang berlaku. Permintaan dapat ditolak secara terbatas apabila berhubungan dengan
                        kewajiban hukum, sengketa, atau hak pihak lain.
                    </p>
                </section>

                <section id="bagian-9" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">09</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Cookie dan teknologi serupa</h2>
                    <p class="mt-4">
                        Platform menggunakan cookie sesi yang diperlukan agar pengguna tetap masuk, melindungi formulir dari
                        serangan lintas situs, dan menjaga situs berfungsi dengan aman. Cookie sesi ini selalu aktif karena
                        dibutuhkan untuk operasional layanan.
                    </p>
                    <p class="mt-3">
                        Dengan persetujuan Anda, kami menggunakan Google Analytics 4 (GA4) dari Google untuk memahami jumlah
                        pengunjung, halaman atau tab yang dibuka, durasi keterlibatan, dan fitur yang digunakan. GA4 dapat
                        menetapkan cookie analitik (misalnya <code class="rounded bg-[#221a16]/5 px-1 py-0.5 text-[0.9em]">_ga</code> dan
                        <code class="rounded bg-[#221a16]/5 px-1 py-0.5 text-[0.9em]">_ga_*</code>) serta mengirimkan data teknis seperti
                        alamat IP, jenis perangkat/browser, halaman yang diakses, dan interaksi dengan fitur kepada Google,
                        yang dapat memproses data tersebut di luar wilayah Indonesia. Penyimpanan untuk iklan dan
                        personalisasi iklan kami atur dalam status ditolak.
                    </p>
                    <p class="mt-3">
                        Sebelum Anda memilih, penyimpanan analitik berada dalam status ditolak sesuai Consent Mode Google:
                        cookie analitik tidak dipasang, meskipun Google dapat menerima sinyal teknis agregat tanpa cookie.
                        Pilihan Anda disimpan di penyimpanan lokal browser dengan nama
                        <code class="rounded bg-[#221a16]/5 px-1 py-0.5 text-[0.9em]">temumua_cookie_consent</code>. Anda dapat menolak
                        cookie analitik tanpa kehilangan akses ke layanan, dan dapat mengubah atau menarik persetujuan
                        kapan saja melalui tombol di bawah ini atau dengan menghapus data situs di browser. Penarikan
                        persetujuan tidak memengaruhi keabsahan pemrosesan yang telah dilakukan sebelumnya.
                    </p>
                    @if (filled(config('analytics.ga4_id')) && config('analytics.enabled'))
                        <p class="mt-4">
                            <button type="button" onclick="window.temuOpenConsent && window.temuOpenConsent()" aria-controls="cookie-consent-banner"
                                class="inline-flex items-center justify-center border border-[#221a16] bg-white px-4 py-2.5 text-sm font-medium text-[#221a16] transition-colors hover:bg-[#221a16] hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 focus-visible:ring-offset-2">
                                Ubah preferensi cookie analitik
                            </button>
                        </p>
                    @endif
                </section>

                <section id="bagian-10" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">10</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Data anak</h2>
                    <p class="mt-4">
                        Layanan TemuMUA tidak ditujukan untuk anak di bawah usia 18 tahun tanpa persetujuan orang tua atau
                        wali yang sah. Apabila kami mengetahui adanya data anak yang dikumpulkan tanpa dasar yang sah, kami
                        akan menghapus data tersebut dengan upaya yang wajar.
                    </p>
                </section>

                <section id="bagian-11" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">11</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Perubahan kebijakan privasi</h2>
                    <p class="mt-4">
                        Kebijakan Privasi ini dapat diperbarui sesuai perkembangan layanan atau ketentuan hukum. Versi
                        terbaru selalu tersedia pada halaman ini dengan keterangan tanggal pembaruan. Perubahan material
                        akan diupayakan untuk diberitahukan melalui email atau pemberitahuan di platform sebelum berlaku.
                    </p>
                </section>

                <section id="bagian-12" class="scroll-mt-24 border-t border-[#221a16]/15 pt-8">
                    <span class="block font-display text-sm text-[#8c3d26]" aria-hidden="true">12</span>
                    <h2 class="mt-2 font-display text-[1.7rem] font-normal leading-tight tracking-[-0.02em] text-[#221a16]">Kontak</h2>
                    <p class="mt-4">Pertanyaan atau permintaan terkait data pribadi dapat disampaikan kepada:</p>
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
