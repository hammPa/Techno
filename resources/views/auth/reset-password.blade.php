<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur Ulang Password - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper p-4 font-sans text-ink antialiased sm:p-6">
    <div class="js-auth-card w-full max-w-md border border-ink/15 bg-white p-8 sm:p-10">
        <a href="{{ route('home') }}" class="inline-block font-display text-2xl font-medium leading-none tracking-[-0.03em]">TemuMUA</a>

        <div class="mt-9 border-t-2 border-ink pt-5">
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-berry">Pemulihan akun</span>
            <h1 class="mt-2.5 font-display text-[2.1rem] font-normal leading-[1.04] tracking-[-0.025em]">Atur ulang password.</h1>
            <p class="mt-3 text-sm leading-6 text-ink/60">Silakan buat kata sandi baru untuk akun Anda.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-5 border-l-2 border-berry bg-blush p-3.5 text-sm text-berry">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required readonly
                    class="w-full cursor-not-allowed border border-ink/10 bg-paper px-3.5 py-3 text-sm text-ink/60">
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Password baru</label>
                <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter"
                    class="w-full border border-ink/20 bg-white px-3.5 py-3 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-ink/55">Konfirmasi password baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi password baru"
                    class="w-full border border-ink/20 bg-white px-3.5 py-3 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink focus:outline-none focus:ring-0">
            </div>

            <button type="submit"
                class="mt-2 w-full bg-ink px-4 py-3.5 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                Simpan password baru
            </button>
        </form>
    </div>
</body>
</html>
