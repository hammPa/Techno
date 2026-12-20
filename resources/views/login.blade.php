<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper p-4 font-sans text-ink antialiased sm:p-6 lg:p-10">
    <div class="js-auth-card mx-auto grid w-full max-w-md overflow-hidden rounded-2xl border border-ink/10 bg-white md:max-w-[56rem] md:min-h-[600px] md:grid-cols-2 lg:max-w-[68rem] lg:min-h-[660px] lg:grid-cols-[1.05fr_1fr]">

        <!-- Sisi kiri (desktop) -->
        <div class="hidden flex-col justify-between gap-10 bg-ink p-10 text-paper md:flex lg:px-14 lg:py-12">
            <a href="{{ route('home') }}" class="self-start rounded-sm font-display text-2xl font-medium tracking-tight focus:outline-none focus-visible:ring-2 focus-visible:ring-paper/60 focus-visible:ring-offset-4 focus-visible:ring-offset-ink">TemuMUA</a>

            <div class="max-w-sm space-y-3">
                <h2 class="font-display text-3xl font-normal leading-[1.15] tracking-tight lg:text-[2.4rem]">
                    Temukan MUA terbaik untuk momen berhargamu.
                </h2>
                <p class="text-sm leading-relaxed text-paper/65 lg:text-[15px]">
                    Akses jadwal booking, portofolio, dan layanan makeup profesional dalam satu platform.
                </p>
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
        <div class="flex flex-col justify-center p-6 sm:p-10 lg:px-16 lg:py-14">
            <div class="mx-auto w-full max-w-[25rem]">

                <!-- Wordmark (mobile) -->
                <a href="{{ route('home') }}" class="mb-8 block text-center font-display text-2xl font-medium tracking-tight md:hidden">TemuMUA</a>

                <div class="mb-7 text-center md:text-left">
                    <h1 class="font-display text-3xl font-normal tracking-tight">Selamat datang</h1>
                    <p class="mt-2 text-sm text-ink/70">Masuk untuk melihat agenda reservasi MUA.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-lg border border-berry/25 bg-berry/[0.06] px-3.5 py-3 text-sm text-berry">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('status'))
                    <div role="status" class="mb-5 rounded-lg border border-leaf/25 bg-sage px-3.5 py-3 text-sm text-leaf">
                        {{ session('status') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-ink/75">Email</label>
                        <div class="flex items-center gap-3 rounded-lg border border-ink/15 bg-white px-3.5 transition-colors focus-within:border-ink/55 focus-within:ring-4 focus-within:ring-berry/10">
                            <svg class="size-5 shrink-0 text-ink/65" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com"
                                class="min-w-0 flex-1 border-0 bg-transparent py-2.5 text-sm text-ink placeholder:text-ink/65 focus:outline-none focus:ring-0">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-ink/75">Password</label>
                        <div class="flex items-center gap-3 rounded-lg border border-ink/15 bg-white px-3.5 transition-colors focus-within:border-ink/55 focus-within:ring-4 focus-within:ring-berry/10">
                            <svg class="size-5 shrink-0 text-ink/65" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Password Anda"
                                class="min-w-0 flex-1 border-0 bg-transparent py-2.5 text-sm text-ink placeholder:text-ink/65 focus:outline-none focus:ring-0">
                            <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                class="shrink-0 rounded-md p-1 text-ink/65 transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">
                                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
                        <label for="remember" class="flex cursor-pointer items-center gap-2">
                            <input id="remember" name="remember" type="checkbox" class="size-4 rounded border-ink/30 accent-berry focus:ring-2 focus:ring-berry/40">
                            <span class="text-sm text-ink/65">Ingat perangkat ini</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="rounded-sm text-sm text-ink/70 underline decoration-ink/25 underline-offset-4 transition-colors hover:text-ink hover:decoration-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">Lupa password?</a>
                    </div>

                    <button type="submit"
                        class="w-full rounded-lg bg-ink px-5 py-2.5 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                        Masuk
                    </button>
                </form>

                <p class="mt-7 border-t border-ink/10 pt-6 text-center text-sm text-ink/70">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="ml-1 rounded-sm font-medium text-ink underline decoration-ink/30 underline-offset-4 transition-colors hover:text-berry hover:decoration-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('togglePassword');
            var input = document.getElementById('password');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>
</body>
</html>
