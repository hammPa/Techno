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
    <header class="border-b border-ink/10 bg-paper">
        <div class="mx-auto flex h-16 max-w-4xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="font-display text-2xl font-medium tracking-tight">TemuMUA</a>
            <a href="{{ route('home') }}" class="text-sm text-ink/60 underline decoration-ink/25 underline-offset-4 hover:text-ink">Kembali ke beranda</a>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:py-14">
        <p class="text-xs font-medium uppercase tracking-wider text-ink/45">Legal</p>
        <h1 class="mt-2 font-display text-4xl font-normal tracking-tight">Kebijakan Privasi</h1>
        <p class="mt-3 text-sm text-ink/55">Terakhir diperbarui: 18 Desember 2026</p>

        <div class="mt-8 space-y-7 rounded-2xl border border-ink/10 bg-white p-6 text-sm leading-relaxed text-ink/75 sm:p-8">
            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">1. Data yang kami kumpulkan</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li><strong class="font-medium text-ink">Data akun:</strong> nama lengkap, alamat email, nomor WhatsApp/telepon, peran akun (klien/MUA), dan password yang disimpan dalam bentuk hash.</li>
                    <li><strong class="font-medium text-ink">Data profil MUA:</strong> nama studio, kota domisili, bio, username Instagram, foto portofolio, serta foto KTP untuk keperluan verifikasi identitas.</li>
                    <li><strong class="font-medium text-ink">Data transaksi:</strong> paket layanan, tanggal dan jam acara, alamat lokasi, catatan pesanan, nominal pembayaran, nama pengirim, bank/e-wallet, bukti transfer, data rekening tujuan pencairan, dan riwayat ulasan.</li>
                    <li><strong class="font-medium text-ink">Data teknis:</strong> alamat IP, jenis perangkat/browser, dan log aktivitas yang diperlukan untuk keamanan layanan.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">2. Tujuan penggunaan data</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Membuat, mengelola, dan mengamankan akun pengguna serta memverifikasi identitas MUA.</li>
                    <li>Memproses reservasi, memverifikasi pembayaran, menghitung komisi, dan memproses pencairan dana.</li>
                    <li>Menghubungkan klien dengan MUA yang relevan, termasuk menampilkan profil MUA terverifikasi di katalog.</li>
                    <li>Mengirimkan komunikasi transaksional, seperti verifikasi email dan pembaruan status pesanan.</li>
                    <li>Mencegah penipuan, penyalahgunaan, dan memenuhi kewajiban hukum yang berlaku.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">3. Dasar dan pembatasan pemrosesan</h2>
                <p class="mt-2">Kami memproses data pribadi berdasarkan persetujuan pengguna saat mendaftar, pelaksanaan perjanjian layanan, serta kepatuhan terhadap hukum. Data KTP dan bukti transfer hanya dapat diakses oleh admin yang berwenang untuk keperluan verifikasi dan tidak ditampilkan secara publik.</p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">4. Berbagi data dengan pihak lain</h2>
                <p class="mt-2">Kami tidak menjual data pribadi pengguna. Data dapat dibagikan secara terbatas kepada:</p>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>MUA atau klien terkait sejauh diperlukan untuk pelaksanaan reservasi (misalnya nama, nomor WhatsApp, jadwal, dan alamat acara).</li>
                    <li>Penyedia layanan teknologi yang mendukung operasional platform, seperti penyedia hosting, penyimpanan file, dan pengiriman email.</li>
                    <li>Aparat penegak hukum atau pihak berwenang apabila diwajibkan oleh peraturan perundang-undangan.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">5. Penyimpanan dan keamanan data</h2>
                <p class="mt-2">Kami menyimpan data selama akun pengguna aktif dan selama diperlukan untuk memenuhi kewajiban hukum, penyelesaian sengketa, serta pencatatan transaksi. Kami menerapkan langkah teknis dan organisasi yang wajar, termasuk pembatasan akses admin, hashing password, dan verifikasi email, untuk melindungi data pribadi pengguna.</p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">6. Hak pengguna</h2>
                <p class="mt-2">Sesuai Undang-Undang Perlindungan Data Pribadi, pengguna berhak mengakses, memperbarui, atau mengoreksi data pribadinya; menarik persetujuan; meminta penghapusan data yang tidak lagi diperlukan; serta mengajukan keberatan atas pemrosesan tertentu. Permintaan dapat disampaikan kepada admin TemuMUA dan akan ditindaklanjuti dengan mempertimbangkan kepentingan hukum serta kewajiban pencatatan transaksi.</p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">7. Cookie dan teknologi serupa</h2>
                <p class="mt-2">Platform menggunakan cookie sesi yang diperlukan agar pengguna tetap masuk dan situs berfungsi dengan aman. Kami dapat menggunakan penyimpanan lokal browser untuk preferensi tampilan.</p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">8. Perubahan kebijakan</h2>
                <p class="mt-2">Kebijakan Privasi ini dapat diperbarui sesuai perkembangan layanan atau ketentuan hukum. Versi terbaru selalu tersedia pada halaman ini.</p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">9. Kontak</h2>
                <p class="mt-2">Pertanyaan atau permintaan terkait data pribadi dapat disampaikan melalui kontak resmi TemuMUA yang tersedia di platform.</p>
            </section>
        </div>
    </main>
</body>
</html>
