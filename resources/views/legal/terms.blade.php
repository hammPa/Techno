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
    <header class="border-b border-ink/10 bg-paper">
        <div class="mx-auto flex h-16 max-w-4xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" class="font-display text-2xl font-medium tracking-tight">TemuMUA</a>
            <a href="{{ route('home') }}" class="text-sm text-ink/60 underline decoration-ink/25 underline-offset-4 hover:text-ink">Kembali ke beranda</a>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:py-14">
        <p class="text-xs font-medium uppercase tracking-wider text-ink/45">Legal</p>
        <h1 class="mt-2 font-display text-4xl font-normal tracking-tight">Syarat &amp; Ketentuan</h1>
        <p class="mt-3 text-sm text-ink/55">Terakhir diperbarui: 18 Desember 2026</p>

        <div class="mt-8 space-y-7 rounded-2xl border border-ink/10 bg-white p-6 text-sm leading-relaxed text-ink/75 sm:p-8">
            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">1. Tentang layanan</h2>
                <p class="mt-2">TemuMUA adalah direktori dan platform pemesanan jasa makeup artist (MUA) di Indonesia. TemuMUA mempertemukan klien dengan MUA mitra yang telah lolos verifikasi identitas. Perjanjian pelaksanaan jasa rias dibuat langsung antara klien dan MUA, dengan TemuMUA sebagai penyedia platform dan pengelola pembayaran.</p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">2. Akun pengguna</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Pengguna wajib memberikan data yang benar, terkini, dan dapat dipertanggungjawabkan saat mendaftar.</li>
                    <li>Pengguna bertanggung jawab menjaga kerahasiaan password dan seluruh aktivitas yang terjadi pada akunnya.</li>
                    <li>Akun MUA wajib melengkapi verifikasi identitas (KTP) sebelum dapat menerima reservasi dari klien.</li>
                    <li>TemuMUA berhak menolak, menangguhkan, atau menonaktifkan akun yang melanggar ketentuan atau melakukan penipuan.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">3. Pemesanan dan pembayaran</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Klien dapat memilih paket layanan yang tersedia pada profil MUA dan mengajukan jadwal sesuai ketersediaan MUA.</li>
                    <li>Setelah MUA menerima pengajuan, klien melakukan pembayaran melalui transfer manual ke rekening resmi platform yang tercantum pada halaman reservasi, baik DP 50% maupun pembayaran lunas.</li>
                    <li>Bukti transfer diverifikasi oleh admin TemuMUA. Pembayaran yang tidak sesuai nominal tagihan dapat ditolak.</li>
                    <li>Reservasi yang belum dibayar sampai batas waktu yang ditentukan dapat dibatalkan otomatis oleh sistem.</li>
                    <li>Kode penyelesaian 4 digit hanya diberikan kepada MUA setelah pelunasan terverifikasi dan sesi rias selesai dilaksanakan.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">4. Komisi dan pencairan dana</h2>
                <p class="mt-2">TemuMUA mengenakan komisi platform sebesar 5% dari nilai transaksi yang telah selesai. Pendapatan bersih MUA (setelah komisi) dapat diajukan untuk dicairkan ke rekening bank atas nama MUA sesuai ketentuan minimal penarikan yang berlaku. Pencairan diproses setelah disetujui admin dan bukti transfer tersedia di akun MUA.</p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">5. Pembatalan, perubahan jadwal, dan sengketa</h2>
                <p class="mt-2">Pembatalan mandiri melalui aplikasi hanya tersedia untuk reservasi yang belum memiliki pembayaran terverifikasi. Untuk pembatalan setelah pembayaran, perubahan jadwal, atau kendala pelaksanaan jasa, pengguna dapat menghubungi MUA atau admin TemuMUA. TemuMUA akan membantu mediasi berdasarkan bukti transaksi yang tersedia.</p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">6. Kewajiban MUA dan klien</h2>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>MUA wajib memberikan informasi layanan, harga, dan jadwal yang akurat serta melaksanakan jasa sesuai kesepakatan.</li>
                    <li>Klien wajib memberikan lokasi dan informasi acara yang benar serta hadir pada waktu yang disepakati.</li>
                    <li>Kedua pihak dilarang melakukan transaksi di luar platform dengan tujuan menghindari ketentuan layanan.</li>
                    <li>Ulasan yang diberikan harus berdasarkan pengalaman nyata dan tidak mengandung ujaran kebencian, fitnah, atau data pribadi pihak lain.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">7. Batasan tanggung jawab</h2>
                <p class="mt-2">TemuMUA menyediakan sarana penghubung, pencatatan transaksi, dan dukungan administrasi. Pelaksanaan teknis jasa rias merupakan tanggung jawab MUA sebagai penyedia jasa. TemuMUA tidak bertanggung jawab atas kerugian tidak langsung yang timbul dari kesepakatan di luar ketentuan platform, sepanjang telah melakukan upaya wajar sesuai hukum yang berlaku.</p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">8. Perubahan ketentuan</h2>
                <p class="mt-2">TemuMUA dapat memperbarui Syarat &amp; Ketentuan ini dari waktu ke waktu. Perubahan berlaku setelah dipublikasikan pada halaman ini. Pengguna disarankan meninjau halaman ini secara berkala.</p>
            </section>

            <section>
                <h2 class="font-display text-2xl font-normal tracking-tight text-ink">9. Kontak</h2>
                <p class="mt-2">Pertanyaan mengenai Syarat &amp; Ketentuan ini dapat disampaikan melalui kontak resmi TemuMUA yang tersedia di platform.</p>
            </section>
        </div>
    </main>
</body>
</html>
