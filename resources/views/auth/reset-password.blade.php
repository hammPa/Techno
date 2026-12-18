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
    <div class="js-auth-card w-full max-w-md rounded-2xl border border-ink/10 bg-white p-8 sm:p-10">
        <a href="{{ route('home') }}" class="font-display text-2xl font-medium tracking-tight">TemuMUA</a>

        <div class="mt-8 mb-6">
            <h1 class="font-display text-3xl font-normal tracking-tight">Atur ulang password</h1>
            <p class="mt-2.5 text-sm text-ink/60">Silakan buat kata sandi baru untuk akun Anda.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-lg border border-berry/25 bg-berry/[0.06] p-3 text-sm text-berry">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-ink/75">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required readonly
                    class="w-full cursor-not-allowed rounded-lg border border-ink/10 bg-paper px-3.5 py-2.5 text-sm text-ink/55">
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-ink/75">Password baru</label>
                <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter"
                    class="w-full rounded-lg border border-ink/15 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink/40 focus:outline-none focus:ring-4 focus:ring-ink/[0.05]">
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-ink/75">Konfirmasi password baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi password baru"
                    class="w-full rounded-lg border border-ink/15 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 transition-colors focus:border-ink/40 focus:outline-none focus:ring-4 focus:ring-ink/[0.05]">
            </div>

            <button type="submit"
                class="mt-2 w-full rounded-lg bg-ink px-4 py-2.5 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                Simpan password baru
            </button>
        </form>
    </div>
</body>
</html>
