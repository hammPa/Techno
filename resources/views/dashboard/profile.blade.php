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
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">

    {{-- Bilah atas --}}
    <header class="sticky top-0 z-30 border-b border-paper/10 bg-ink px-4 text-paper sm:px-6 lg:px-8">
        <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="rounded-sm font-display text-2xl font-medium tracking-tight text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/50">TemuMUA</a>
                <span class="rounded-md bg-paper/10 px-2 py-0.5 text-xs font-medium text-paper/65">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 rounded-sm text-sm text-paper/70 transition-colors hover:text-paper focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/50">
                <span aria-hidden="true">←</span> Kembali ke dashboard
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">

        <div class="mb-8">
            <h1 class="font-display text-3xl font-normal leading-tight tracking-tight lg:text-[2.5rem]">Edit profil</h1>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink/70">Perbarui informasi akun dan kredensial Anda.</p>
        </div>

        {{-- Flash message notifikasi sukses --}}
        @if (session('success'))
            <div role="status" class="mb-6 rounded-r-lg border-l-2 border-leaf bg-sage px-4 py-3 text-sm text-leaf">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[19rem_1fr]">

            {{-- Ringkasan identitas --}}
            <aside class="panel overflow-hidden">
                <div class="bg-ink p-6 text-paper">
                    <div class="flex size-14 items-center justify-center rounded-full border border-paper/15 bg-paper/10 text-lg font-medium uppercase">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <p class="mt-4 truncate font-display text-2xl font-normal leading-tight tracking-tight">{{ auth()->user()->name }}</p>
                    <p class="mt-1 truncate text-sm text-paper/60">{{ auth()->user()->email }}</p>
                </div>

                <div class="space-y-5 p-5 sm:p-6">
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="text-ink/65">Role</dt>
                            <dd class="font-medium">{{ ucfirst(auth()->user()->role) }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="text-ink/65">Telepon</dt>
                            <dd class="text-right font-medium">{{ auth()->user()->phone ?: 'Belum diisi' }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="text-ink/65">Verifikasi</dt>
                            <dd>
                                @if (auth()->user()->email_verified_at)
                                    <span class="inline-block rounded-md bg-sage px-2 py-0.5 text-xs font-medium text-leaf">Terverifikasi</span>
                                @else
                                    <span class="inline-block rounded-md bg-wheat px-2 py-0.5 text-xs font-medium text-wheat-ink">Belum terverifikasi</span>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    <p class="border-t border-ink/10 pt-4 text-xs leading-relaxed text-ink/70">
                        Pastikan alamat email dan nomor telepon aktif agar MUA atau admin TemuMUA mudah menghubungi Anda terkait reservasi.
                    </p>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="border-t border-ink/10 px-5 py-4 sm:px-6">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 rounded-sm text-sm font-medium text-ink/70 transition-colors hover:text-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar dari akun
                    </button>
                </form>
            </aside>

            {{-- Form edit --}}
            <div class="panel p-6 sm:p-8">
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Informasi akun --}}
                    <section class="space-y-4">
                        <div class="border-b border-ink/10 pb-4">
                            <h2 class="font-display text-xl font-normal tracking-tight">Informasi akun</h2>
                            <p class="mt-1 text-xs leading-relaxed text-ink/70">Nama dan kontak yang dipakai di seluruh layanan TemuMUA.</p>
                        </div>

                        <!-- Nama -->
                        <div>
                            <label for="name" class="field-label">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name"
                                class="field @error('name') border-berry @enderror">
                            @error('name')
                                <p class="mt-1 text-xs text-berry">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email & status verifikasi -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="email" class="field-label">Alamat email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required autocomplete="email"
                                    class="field @error('email') border-berry @enderror">
                                @error('email')
                                    <p class="mt-1 text-xs text-berry">{{ $message }}</p>
                                @else
                                    <p class="mt-1.5 text-xs text-ink/65">Mengganti email akan mengatur ulang status verifikasi.</p>
                                @enderror
                            </div>

                            <div>
                                <span class="field-label">Status verifikasi email</span>
                                <div class="flex items-center rounded-lg border border-ink/10 bg-paper px-3.5 py-2.5 text-sm text-ink/70">
                                    @if (auth()->user()->email_verified_at)
                                        <span class="mr-2 inline-block size-2 rounded-full bg-leaf" aria-hidden="true"></span>
                                        Terverifikasi ({{ auth()->user()->email_verified_at->format('d-m-Y') }})
                                    @else
                                        <span class="mr-2 inline-block size-2 rounded-full bg-wheat-ink" aria-hidden="true"></span>
                                        Belum terverifikasi
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Telepon & role -->
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="phone" class="field-label">Nomor telepon</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="08xxxxxxxxxx" autocomplete="tel"
                                    class="field @error('phone') border-berry @enderror">
                                @error('phone')
                                    <p class="mt-1 text-xs text-berry">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Role (hanya tampilan, tidak dikirim ke server) -->
                            <div>
                                <div class="mb-1.5 flex items-center justify-between">
                                    <label for="role" class="block text-xs font-medium text-ink/65">Role</label>
                                    <span class="rounded bg-ink/[0.06] px-2 py-0.5 text-xs text-ink/70">Hanya baca</span>
                                </div>
                                <input type="text" id="role" value="{{ ucfirst(auth()->user()->role) }}" readonly tabindex="-1"
                                    class="w-full cursor-not-allowed select-none rounded-lg border border-ink/10 bg-mist px-3.5 py-2.5 text-sm text-ink/70 focus:outline-none">
                            </div>
                        </div>
                    </section>

                    {{-- Ubah password --}}
                    <section class="space-y-4 border-t border-ink/10 pt-6">
                        <div>
                            <h2 class="font-display text-xl font-normal tracking-tight">Keamanan akun</h2>
                            <p class="mt-1 text-xs leading-relaxed text-ink/70">Kosongkan jika tidak ingin mengganti password saat ini. Password lama wajib diisi jika mengganti password.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label for="current_password" class="field-label">Password saat ini</label>
                                <input type="password" id="current_password" name="current_password" placeholder="Wajib diisi jika mengganti password" autocomplete="current-password"
                                    class="field @error('current_password') border-berry @enderror">
                                @error('current_password')
                                    <p class="mt-1 text-xs text-berry">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="password" class="field-label">Password baru</label>
                                <input type="password" id="password" name="password" placeholder="Opsional" autocomplete="new-password"
                                    class="field @error('password') border-berry @enderror">
                                @error('password')
                                    <p class="mt-1 text-xs text-berry">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="field-label">Konfirmasi password baru</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" autocomplete="new-password"
                                    class="field">
                            </div>
                        </div>
                    </section>

                    <!-- Tombol aksi -->
                    <div class="flex items-center justify-end gap-2 border-t border-ink/10 pt-5">
                        <a href="{{ route('dashboard') }}" class="btn-quiet">Batal</a>
                        <button type="submit" class="btn-ink">Simpan perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

</body>
</html>
