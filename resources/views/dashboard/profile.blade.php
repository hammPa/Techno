<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.analytics')
</head>
<body class="min-h-screen bg-[#f3ede2] font-sans text-[#221a16] antialiased">

    {{-- Bilah atas --}}
    <header class="sticky top-0 z-30 border-b border-[#f3ede2]/10 bg-[#221a16] px-4 text-[#f3ede2] sm:px-6 lg:px-8">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4">
            <div class="flex items-baseline gap-3">
                <a href="{{ route('home') }}" class="font-display text-2xl font-medium leading-none tracking-[-0.03em] text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50">TemuMUA</a>
                <span class="border border-[#f3ede2]/25 px-2 py-0.5 text-[10px] font-medium uppercase tracking-[0.18em] text-[#f3ede2]/60">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 text-[13px] text-[#f3ede2]/60 transition-colors hover:text-[#f3ede2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#f3ede2]/50">
                <span aria-hidden="true">←</span> Kembali ke dashboard
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">

        <div class="mb-10 border-b border-[#221a16]/15 pb-8">
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Pengaturan akun</span>
            <h1 class="mt-2.5 font-display text-[2.4rem] font-normal leading-[1.02] tracking-[-0.025em] lg:text-[3rem]">Edit profil</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-[#221a16]/60">Perbarui informasi akun dan kredensial Anda.</p>
        </div>

        {{-- Flash message notifikasi sukses --}}
        @if (session('success'))
            <div role="status" class="mb-6 border-l-2 border-[#3f5f44] bg-[#e3e9df] px-4 py-3 text-sm text-[#3f5f44]">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[19rem_1fr]">

            {{-- Ringkasan identitas --}}
            <aside class="overflow-hidden border border-[#221a16]/15 bg-white lg:sticky lg:top-24">
                <div class="relative overflow-hidden bg-[#221a16] p-6 text-[#f3ede2]">
                    <span class="pointer-events-none absolute -right-10 -top-10 size-32 border border-[#f3ede2]/10" aria-hidden="true"></span>
                    <div class="relative flex size-14 items-center justify-center border border-[#f3ede2]/20 bg-[#f3ede2]/5 text-lg font-medium uppercase">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <p class="relative mt-4 truncate font-display text-2xl font-normal leading-tight tracking-[-0.02em]">{{ auth()->user()->name }}</p>
                    <p class="relative mt-1 truncate text-sm text-[#f3ede2]/50">{{ auth()->user()->email }}</p>
                </div>

                <div class="space-y-5 p-5 sm:p-6">
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="text-[#221a16]/50">Role</dt>
                            <dd class="font-medium">{{ ucfirst(auth()->user()->role) }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="text-[#221a16]/50">Telepon</dt>
                            <dd class="text-right font-medium">{{ auth()->user()->phone ?: 'Belum diisi' }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="text-[#221a16]/50">Verifikasi</dt>
                            <dd>
                                @if (auth()->user()->email_verified_at)
                                    <span class="inline-block bg-[#e3e9df] px-2 py-0.5 text-xs font-medium text-[#3f5f44]">Terverifikasi</span>
                                @else
                                    <span class="inline-block bg-[#f1e3c0] px-2 py-0.5 text-xs font-medium text-[#73510f]">Belum terverifikasi</span>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    <p class="border-t border-[#221a16]/15 pt-4 text-xs leading-relaxed text-[#221a16]/55">
                        Pastikan alamat email dan nomor telepon aktif agar MUA atau admin TemuMUA mudah menghubungi Anda terkait reservasi.
                    </p>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="border-t border-[#221a16]/15 px-5 py-4 sm:px-6">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 text-sm font-medium text-[#221a16]/60 transition-colors hover:text-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar dari akun
                    </button>
                </form>
            </aside>

            {{-- Form edit --}}
            <div class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')

                    {{-- Informasi akun --}}
                    <section class="space-y-4">
                        <div class="flex items-baseline gap-3 border-b border-[#221a16]/15 pb-4">
                            <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">01</span>
                            <div>
                                <h2 class="font-display text-xl font-normal tracking-[-0.02em]">Informasi akun</h2>
                                <p class="mt-1 text-xs leading-relaxed text-[#221a16]/55">Nama dan kontak yang dipakai di seluruh layanan TemuMUA.</p>
                            </div>
                        </div>

                        <!-- Nama -->
                        <div>
                            <label for="name" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name"
                                class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0 @error('name') border-[#8c3d26] @enderror">
                            @error('name')
                                <p class="mt-1 text-xs text-[#8c3d26]">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email & status verifikasi -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="email" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Alamat email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required autocomplete="email"
                                    class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0 @error('email') border-[#8c3d26] @enderror">
                                @error('email')
                                    <p class="mt-1 text-xs text-[#8c3d26]">{{ $message }}</p>
                                @else
                                    <p class="mt-1.5 text-xs text-[#221a16]/50">Mengganti email akan mengatur ulang status verifikasi.</p>
                                @enderror
                            </div>

                            <div>
                                <span class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Status verifikasi email</span>
                                <div class="flex items-center border border-[#221a16]/15 bg-[#f3ede2] px-3.5 py-2.5 text-sm text-[#221a16]/60">
                                    @if (auth()->user()->email_verified_at)
                                        <span class="mr-2 inline-block size-2 bg-[#3f5f44]" aria-hidden="true"></span>
                                        Terverifikasi ({{ auth()->user()->email_verified_at->format('d-m-Y') }})
                                    @else
                                        <span class="mr-2 inline-block size-2 bg-[#73510f]" aria-hidden="true"></span>
                                        Belum terverifikasi
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Telepon & role -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="phone" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Nomor telepon</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="08xxxxxxxxxx" autocomplete="tel"
                                    class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0 @error('phone') border-[#8c3d26] @enderror">
                                @error('phone')
                                    <p class="mt-1 text-xs text-[#8c3d26]">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Role (hanya tampilan, tidak dikirim ke server) -->
                            <div>
                                <div class="mb-1.5 flex items-center justify-between">
                                    <label for="role" class="block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Role</label>
                                    <span class="bg-[#221a16]/[0.06] px-2 py-0.5 text-[10px] uppercase tracking-wide text-[#221a16]/55">Hanya baca</span>
                                </div>
                                <input type="text" id="role" value="{{ ucfirst(auth()->user()->role) }}" readonly tabindex="-1"
                                    class="w-full cursor-not-allowed select-none border border-[#221a16]/10 bg-[#e9e0d2] px-3.5 py-2.5 text-sm text-[#221a16]/55 focus:outline-none">
                            </div>
                        </div>
                    </section>

                    {{-- Ubah password --}}
                    <section class="space-y-4 border-t border-[#221a16]/15 pt-8">
                        <div class="flex items-baseline gap-3">
                            <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">02</span>
                            <div>
                                <h2 class="font-display text-xl font-normal tracking-[-0.02em]">Keamanan akun</h2>
                                <p class="mt-1 text-xs leading-relaxed text-[#221a16]/55">Kosongkan jika tidak ingin mengganti password saat ini. Password lama wajib diisi jika mengganti password.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label for="current_password" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Password saat ini</label>
                                <input type="password" id="current_password" name="current_password" placeholder="Wajib diisi jika mengganti password" autocomplete="current-password"
                                    class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0 @error('current_password') border-[#8c3d26] @enderror">
                                @error('current_password')
                                    <p class="mt-1 text-xs text-[#8c3d26]">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="password" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Password baru</label>
                                <input type="password" id="password" name="password" placeholder="Opsional" autocomplete="new-password"
                                    class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0 @error('password') border-[#8c3d26] @enderror">
                                @error('password')
                                    <p class="mt-1 text-xs text-[#8c3d26]">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Konfirmasi password baru</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" autocomplete="new-password"
                                    class="w-full border border-[#221a16]/20 bg-white px-3.5 py-2.5 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
                            </div>
                        </div>
                    </section>

                    <!-- Tombol aksi -->
                    <div class="flex items-center justify-end gap-2 border-t border-[#221a16]/15 pt-5">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-[#221a16]/60 transition-colors hover:text-[#221a16] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#221a16]/40 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">Batal</a>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2] disabled:cursor-not-allowed disabled:opacity-40">Simpan perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    @include('partials.cookie-consent')
</body>
</html>
