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
    $inputClass = 'w-full min-w-0 rounded-lg border border-ink/15 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/65 transition-colors focus:border-ink/55 focus:outline-none focus:ring-4 focus:ring-berry/10';
    $labelClass = 'mb-1.5 block text-sm font-medium text-ink/75';
    $roleClass  = 'flex cursor-pointer items-center justify-center rounded-lg border border-ink/15 bg-white px-3 py-2.5 text-sm font-medium text-ink/65 transition-colors hover:border-ink/35 hover:text-ink has-[:checked]:border-ink has-[:checked]:bg-ink has-[:checked]:text-paper has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-berry/50';
@endphp
<body class="flex min-h-screen items-center justify-center bg-paper p-4 font-sans text-ink antialiased sm:p-6 lg:p-10">
    <div class="js-auth-card mx-auto grid w-full max-w-md overflow-hidden rounded-2xl border border-ink/10 bg-white md:max-w-[56rem] md:min-h-[600px] md:grid-cols-[1fr_1.2fr] lg:max-w-[68rem] lg:min-h-[690px] lg:grid-cols-[1fr_1.35fr]">

        <!-- Sisi kiri (desktop) -->
        <div class="hidden flex-col justify-between gap-10 bg-ink p-10 text-paper md:flex lg:px-12 lg:py-12">
            <a href="{{ route('home') }}" class="self-start rounded-sm font-display text-2xl font-medium tracking-tight focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/60 focus-visible:ring-offset-4 focus-visible:ring-offset-ink">TemuMUA</a>

            <div class="space-y-5">
                <h2 class="font-display text-3xl font-normal leading-[1.15] tracking-tight lg:text-[2.3rem]">
                    Satu akun untuk mencari MUA atau menawarkan jasa rias.
                </h2>
                <ul class="space-y-3 text-sm text-paper/70 lg:text-[15px]">
                    @foreach(['Profil MUA terverifikasi', 'Booking dan jadwal yang rapi', 'Pembayaran dipantau admin'] as $point)
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 size-4 shrink-0 text-paper/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="flex items-center gap-1.5 pt-1" aria-hidden="true">
                    <span class="size-2.5 rounded-full bg-[#c77f9b]"></span>
                    <span class="size-2.5 rounded-full bg-[#e0b45f]"></span>
                    <span class="size-2.5 rounded-full bg-[#e59a83]"></span>
                    <span class="size-2.5 rounded-full bg-[#87b79d]"></span>
                </div>
            </div>

            <p class="text-xs text-paper/65 lg:text-sm">&copy; 2026 TemuMUA</p>
        </div>

        <!-- Sisi kanan (form) -->
        <div class="flex flex-col justify-center p-6 sm:p-10 lg:px-16 lg:py-12">
            <div class="mx-auto w-full max-w-md lg:max-w-xl">

                <a href="{{ route('home') }}" class="mb-8 block text-center font-display text-2xl font-medium tracking-tight md:hidden">TemuMUA</a>

                <div class="mb-6 text-center md:text-left">
                    <h1 class="font-display text-3xl font-normal tracking-tight">Buat akun</h1>
                    <p class="mt-2 text-sm text-ink/70">Daftar gratis sebagai klien atau makeup artist.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-lg border border-berry/25 bg-berry/[0.06] px-3.5 py-3 text-sm text-berry">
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

                    <label class="flex items-start gap-2.5 text-sm leading-relaxed text-ink/70">
                        <input type="checkbox" name="terms" value="1" required @checked(old('terms')) class="mt-0.5 size-4 shrink-0 rounded border-ink/30 accent-berry focus:ring-2 focus:ring-berry/40">
                        <span>Saya menyetujui <a href="{{ route('legal.terms') }}" target="_blank" rel="noopener" class="font-medium text-ink underline decoration-ink/30 underline-offset-4 hover:decoration-berry">Syarat &amp; Ketentuan</a> dan <a href="{{ route('legal.privacy') }}" target="_blank" rel="noopener" class="font-medium text-ink underline decoration-ink/30 underline-offset-4 hover:decoration-berry">Kebijakan Privasi</a> TemuMUA.</span>
                    </label>
                    @error('terms')
                        <p class="-mt-2 text-xs text-berry">{{ $message }}</p>
                    @enderror

                    <button type="submit"
                        class="w-full rounded-lg bg-ink px-5 py-2.5 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                        Daftar akun
                    </button>
                </form>

                <p class="mt-6 border-t border-ink/10 pt-6 text-center text-sm text-ink/70">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="ml-1 rounded-sm font-medium text-ink underline decoration-ink/30 underline-offset-4 transition-colors hover:text-berry hover:decoration-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
