<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $inputClass = 'w-full min-w-0 border border-ink/20 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0';
    $labelClass = 'mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55';
    $roleClass  = 'flex cursor-pointer items-center justify-center border border-ink/20 bg-white px-3 py-3 text-sm font-medium text-ink/60 transition-colors hover:border-ink/45 hover:text-ink has-[:checked]:border-ink has-[:checked]:bg-ink has-[:checked]:text-paper has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-berry/50';
@endphp
<body class="flex min-h-screen items-center justify-center bg-paper p-4 font-sans text-ink antialiased sm:p-6 lg:p-10">
    <div class="js-auth-card mx-auto grid w-full max-w-md border border-ink/15 bg-white md:max-w-[58rem] md:min-h-[620px] md:grid-cols-[1fr_1.25fr] lg:max-w-[72rem] lg:min-h-[700px] lg:grid-cols-[1fr_1.35fr]">

        <!-- Sisi kiri (desktop) -->
        <div class="relative hidden flex-col justify-between gap-10 overflow-hidden bg-ink p-10 text-paper md:flex lg:px-12 lg:py-12">
            <span class="pointer-events-none absolute -right-16 -top-16 size-64 border border-paper/10" aria-hidden="true"></span>
            <span class="pointer-events-none absolute -bottom-24 -left-10 size-72 border border-paper/10" aria-hidden="true"></span>

            <div class="relative flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="font-display text-2xl font-medium leading-none tracking-[-0.03em] focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/60 focus-visible:ring-offset-4 focus-visible:ring-offset-ink">TemuMUA</a>
                <span class="text-[10px] font-medium uppercase tracking-[0.24em] text-paper/40">Edisi 2026</span>
            </div>

            <div class="relative">
                <span class="block text-[10px] font-medium uppercase tracking-[0.24em] text-paper/45">Satu akun, dua peran</span>
                <h2 class="mt-4 font-display text-[2.3rem] font-normal leading-[1.04] tracking-[-0.025em] lg:text-[2.75rem]">
                    Satu akun untuk mencari MUA atau menawarkan jasa rias.
                </h2>
                <ul class="mt-8 space-y-4 border-t border-paper/15 pt-6 text-sm text-paper/60 lg:text-[15px]">
                    @foreach(['Profil MUA terverifikasi', 'Booking dan jadwal yang rapi', 'Pembayaran dipantau admin'] as $i => $point)
                        <li class="flex items-start gap-3">
                            <span class="font-display text-sm leading-6 text-paper/40" aria-hidden="true">0{{ $i + 1 }}</span>
                            <span class="leading-6">{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-8 flex items-center gap-1.5" aria-hidden="true">
                    <span class="h-1 w-10 bg-[#c77f9b]"></span>
                    <span class="h-1 w-10 bg-[#e0b45f]"></span>
                    <span class="h-1 w-10 bg-[#e59a83]"></span>
                    <span class="h-1 w-10 bg-[#87b79d]"></span>
                </div>
            </div>

            <p class="relative text-[11px] uppercase tracking-[0.18em] text-paper/35">&copy; 2026 TemuMUA &mdash; Indonesia</p>
        </div>

        <!-- Sisi kanan (form) -->
        <div class="flex flex-col justify-center p-6 sm:p-10 lg:px-16 lg:py-12">
            <div class="mx-auto w-full max-w-md lg:max-w-xl">

                <a href="{{ route('home') }}" class="mb-10 block text-center font-display text-2xl font-medium tracking-[-0.03em] md:hidden">TemuMUA</a>

                <div class="mb-7 border-t-2 border-ink pt-5 md:text-left">
                    <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Buat akun</span>
                    <h1 class="mt-2.5 font-display text-[2.4rem] font-normal leading-[1.02] tracking-[-0.025em]">Mulai bersama TemuMUA.</h1>
                    <p class="mt-3 text-sm leading-6 text-ink/60">Daftar gratis sebagai klien atau makeup artist.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-5 border-l-2 border-berry bg-blush px-4 py-3 text-sm text-berry">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Peran -->
                    <fieldset>
                        <legend class="{{ $labelClass }}">Daftar sebagai</legend>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="{{ $roleClass }}">
                                <input type="radio" name="role" value="client" {{ old('role', 'client') === 'client' ? 'checked' : '' }} class="sr-only">
                                <span>Klien</span>
                            </label>
                            <label class="{{ $roleClass }}">
                                <input type="radio" name="role" value="mua" {{ old('role') === 'mua' ? 'checked' : '' }} class="sr-only">
                                <span>MUA</span>
                            </label>
                        </div>
                    </fieldset>

                    <!-- Nama & email -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="{{ $labelClass }}">Nama lengkap</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama Anda" class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label for="email" class="{{ $labelClass }}">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com" class="{{ $inputClass }}">
                        </div>
                    </div>

                    <!-- WhatsApp -->
                    <div>
                        <label for="phone" class="{{ $labelClass }}">WhatsApp</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="08xxxxxxxxxx" class="{{ $inputClass }}">
                    </div>

                    <!-- Password -->
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="password" class="{{ $labelClass }}">Password</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label for="password_confirmation" class="{{ $labelClass }}">Konfirmasi password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" class="{{ $inputClass }}">
                        </div>
                    </div>

                    <label class="flex items-start gap-2.5 text-[13px] leading-6 text-ink/60">
                        <input type="checkbox" name="terms" value="1" required @checked(old('terms')) class="mt-1 size-4 shrink-0 rounded-none border-ink/30 accent-berry focus:ring-2 focus:ring-berry/40">
                        <span>Saya menyetujui <a href="{{ route('legal.terms') }}" target="_blank" rel="noopener" class="font-medium text-ink underline decoration-ink/30 underline-offset-4 hover:decoration-berry">Syarat &amp; Ketentuan</a> dan <a href="{{ route('legal.privacy') }}" target="_blank" rel="noopener" class="font-medium text-ink underline decoration-ink/30 underline-offset-4 hover:decoration-berry">Kebijakan Privasi</a> TemuMUA.</span>
                    </label>
                    @error('terms')
                        <p class="-mt-2 text-xs text-berry">{{ $message }}</p>
                    @enderror

                    <button type="submit"
                        class="w-full bg-ink px-5 py-3.5 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                        Daftar akun
                    </button>
                </form>

                <p class="mt-7 border-t border-ink/15 pt-6 text-center text-sm text-ink/55">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="ml-1 font-medium text-ink underline decoration-berry/50 underline-offset-4 transition-colors hover:text-berry hover:decoration-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
