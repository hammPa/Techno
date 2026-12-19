<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kebijakan Privasi - TemuMUA</title>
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
        <h1 class="mt-2 font-display text-4xl font-normal tracking-tight">Kebijakan Privasi</h1>
        <p class="mt-3 text-sm text-ink/55">
            Terakhir diperbarui: {{ config('legal.effective_date') }} · Versi {{ config('legal.version') }}
        </p>

        <div class="mt-8 space-y-8 rounded-2xl border border-ink/10 bg-white p-6 text-sm leading-relaxed text-ink/75 sm:p-8">
            <p>
                Kebijakan Privasi ini menjelaskan bagaimana TemuMUA mengumpulkan, menggunakan, menyimpan,
                melindungi, dan membagikan data pribadi pengguna sesuai dengan Undang-Undang Nomor 27 Tahun 2022
                tentang Perlindungan Data Pribadi (“UU PDP”). Dengan menggunakan layanan TemuMUA, Anda menyetujui
                praktik yang dijelaskan dalam kebijakan ini.
            </p>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">1. Pengendali data pribadi dan kontak</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Data pribadi pengguna diproses oleh {{ $operator }} sebagai pengelola platform TemuMUA.</li>
                    <li>Pertanyaan, permintaan hak subjek data, atau keluhan terkait data pribadi dapat disampaikan melalui email
                        @if($emailIsValid)
                            <a href="mailto:{{ $legalEmail }}" class="underline decoration-ink/25 underline-offset-4 hover:text-ink">{{ $legalEmail }}</a>
                        @else
                            {{ $legalEmail }}
                        @endif
                        atau alamat {{ $legalAddress }}.
                    </li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">2. Data pribadi yang kami kumpulkan</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li><strong class="font-medium text-ink">Data akun:</strong> nama lengkap, alamat email, nomor WhatsApp/telepon, peran akun (klien/MUA/admin), waktu persetujuan syarat dan kebijakan, serta password yang disimpan dalam bentuk hash.</li>
                    <li><strong class="font-medium text-ink">Data profil MUA:</strong> nama studio, kota domisili, bio, username Instagram, foto portofolio, jadwal operasional, serta foto KTP untuk keperluan verifikasi identitas.</li>
                    <li><strong class="font-medium text-ink">Data transaksi:</strong> paket layanan, tanggal dan jam acara, alamat lokasi janji rias, catatan pesanan, nominal pembayaran, nama pengirim, bank/e-wallet, bukti transfer, kode penyelesaian, data rekening pencairan, dan riwayat ulasan.</li>
                    <li><strong class="font-medium text-ink">Data komunikasi:</strong> korespondensi dengan admin atau informasi yang Anda kirimkan melalui layanan dukungan.</li>
                    <li><strong class="font-medium text-ink">Data teknis:</strong> alamat IP, jenis perangkat/browser, log akses, dan cookie sesi yang diperlukan untuk keamanan dan operasional layanan.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">3. Tujuan dan dasar hukum pemrosesan</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li><strong class="font-medium text-ink">Persetujuan:</strong> pemrosesan data akun dan penggunaan layanan berdasarkan persetujuan yang diberikan saat mendaftar dan mencentang Syarat &amp; Ketentuan.</li>
                    <li><strong class="font-medium text-ink">Pelaksanaan perjanjian:</strong> memproses reservasi, memverifikasi pembayaran, menghitung komisi, memproses pencairan dana, dan menghubungkan klien dengan MUA terkait.</li>
                    <li><strong class="font-medium text-ink">Kewajiban hukum:</strong> memenuhi ketentuan perpajakan, akuntansi, perlindungan konsumen, serta permintaan aparat penegak hukum yang berwenang.</li>
                    <li><strong class="font-medium text-ink">Kepentingan sah:</strong> mencegah penipuan, penyalahgunaan, menjaga keamanan sistem, dan meningkatkan kualitas layanan dengan tetap memperhatikan hak dan kebebasan pengguna.</li>
                    <li>Data KTP dan bukti transfer hanya diakses oleh admin yang berwenang untuk verifikasi dan tidak ditampilkan secara publik.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">4. Masa retensi data</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Data akun disimpan selama akun pengguna aktif dan selama diperlukan untuk penyediaan layanan.</li>
                    <li>Foto KTP dan data verifikasi disimpan selama masa kemitraan MUA dan untuk jangka waktu yang diperlukan guna memenuhi kewajiban hukum atau penyelesaian sengketa.</li>
                    <li>Data transaksi, pembayaran, pencairan, dan perpajakan disimpan sesuai jangka waktu yang diwajibkan oleh peraturan perpajakan, akuntansi, dan hukum yang berlaku.</li>
                    <li>Setelah masa retensi berakhir, data akan dihapus atau dianonimkan secara aman, kecuali terdapat kewajiban hukum untuk tetap menyimpannya.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">5. Berbagi data dengan pihak lain</h2>
                <p class="mt-2">Kami tidak menjual data pribadi pengguna. Data dapat dibagikan secara terbatas kepada:</p>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>MUA atau klien terkait sejauh diperlukan untuk pelaksanaan reservasi, misalnya nama, nomor WhatsApp, jadwal, dan alamat acara.</li>
                    <li>Penyedia layanan teknologi yang mendukung operasional platform, seperti penyedia hosting, penyimpanan berkas cloud (saat ini Supabase), layanan email, dan pemeliharaan sistem, dengan kewajiban menjaga kerahasiaan data.</li>
                    <li>Bank, lembaga pembayaran, atau pihak terkait lain yang diperlukan untuk memproses pembayaran dan pencairan dana.</li>
                    <li>Konsultan hukum, akuntan, atau auditor profesional sejauh diperlukan untuk kepatuhan dan penyelesaian sengketa.</li>
                    <li>Aparat penegak hukum atau pihak berwenang apabila diwajibkan oleh peraturan perundang-undangan atau perintah yang sah.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">6. Transfer data ke luar wilayah Indonesia</h2>
                <p class="mt-2">
                    Sebagian penyedia layanan teknologi kami, termasuk penyimpanan berkas cloud, dapat memproses atau
                    menyimpan data di luar wilayah Indonesia. Dalam hal terjadi transfer lintas negara, kami akan
                    memastikan tersedianya tingkat perlindungan data yang memadai sesuai ketentuan UU PDP, antara lain
                    melalui perjanjian pemrosesan data, pengaturan akses, dan pengamanan teknis yang wajar.
                </p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">7. Keamanan data pribadi</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Kami menerapkan langkah teknis dan organisasi yang wajar, termasuk hashing password, verifikasi email, pembatasan akses berbasis peran, koneksi terenkripsi (HTTPS), serta pemantauan akses dan pembaruan sistem secara berkala.</li>
                    <li>Akses terhadap data sensitif seperti KTP dan bukti transfer dibatasi hanya untuk admin yang membutuhkan.</li>
                    <li>Meskipun demikian, tidak ada sistem yang sepenuhnya bebas risiko. Apabila terjadi kegagalan perlindungan data pribadi, kami akan menindaklanjuti sesuai prosedur dan memberitahukan kepada pengguna serta pihak berwenang sesuai ketentuan UU PDP.</li>
                    <li>Pengguna juga wajib menjaga kerahasiaan password dan tidak membagikan akses akun kepada pihak lain.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">8. Hak pengguna sebagai subjek data</h2>
                <p class="mt-2">Sesuai UU PDP, pengguna berhak untuk:</p>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Memperoleh informasi dan mengakses data pribadinya yang kami simpan.</li>
                    <li>Memperbarui atau mengoreksi data pribadi yang tidak akurat melalui pengaturan profil atau menghubungi admin.</li>
                    <li>Menarik kembali persetujuan pemrosesan data pribadi, dengan memahami bahwa layanan tertentu mungkin tidak dapat dilanjutkan setelahnya.</li>
                    <li>Meminta penghapusan data pribadi yang tidak lagi diperlukan, kecuali terdapat kewajiban hukum yang mengharuskan penyimpanan.</li>
                    <li>Mengajukan keberatan atas pemrosesan tertentu atau meminta pembatasan pemrosesan.</li>
                    <li>Memperoleh data pribadinya dalam format yang dapat dibaca secara elektronik dan mengirimkannya kepada pihak lain sejauh dimungkinkan secara teknis.</li>
                    <li>Mengajukan keluhan kepada otoritas pengawas perlindungan data pribadi yang berwenang.</li>
                </ul>
                <p class="mt-2">
                    Permintaan dapat disampaikan melalui kontak pada bagian 1. Kami dapat meminta verifikasi identitas
                    untuk melindungi akun Anda dan akan menindaklanjuti permintaan sesuai batas waktu yang ditentukan
                    dalam peraturan yang berlaku. Permintaan dapat ditolak secara terbatas apabila berhubungan dengan
                    kewajiban hukum, sengketa, atau hak pihak lain.
                </p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">9. Cookie dan teknologi serupa</h2>
                <p class="mt-2">
                    Platform menggunakan cookie sesi yang diperlukan agar pengguna tetap masuk, melindungi formulir dari
                    serangan lintas situs, dan menjaga situs berfungsi dengan aman. Saat ini kami tidak menggunakan
                    cookie iklan atau cookie analitik pihak ketiga; apabila hal itu berubah, kami akan memperbarui
                    kebijakan ini.
                </p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">10. Data anak</h2>
                <p class="mt-2">
                    Layanan TemuMUA tidak ditujukan untuk anak di bawah usia 18 tahun tanpa persetujuan orang tua atau
                    wali yang sah. Apabila kami mengetahui adanya data anak yang dikumpulkan tanpa dasar yang sah, kami
                    akan menghapus data tersebut dengan upaya yang wajar.
                </p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">11. Perubahan kebijakan privasi</h2>
                <p class="mt-2">
                    Kebijakan Privasi ini dapat diperbarui sesuai perkembangan layanan atau ketentuan hukum. Versi
                    terbaru selalu tersedia pada halaman ini dengan keterangan tanggal pembaruan. Perubahan material
                    akan diupayakan untuk diberitahukan melalui email atau pemberitahuan di platform sebelum berlaku.
                </p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">12. Kontak</h2>
                <p class="mt-2">Pertanyaan atau permintaan terkait data pribadi dapat disampaikan kepada:</p>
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
