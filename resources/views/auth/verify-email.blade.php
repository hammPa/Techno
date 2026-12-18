<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Email - TemuMUA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper p-4 font-sans text-ink antialiased sm:p-6">
    <div class="js-auth-card w-full max-w-md rounded-2xl border border-ink/10 bg-white p-8 sm:p-10">
        <a href="{{ route('home') }}" class="font-display text-2xl font-medium tracking-tight">TemuMUA</a>

        <div class="mt-8">
            <h1 class="font-display text-3xl font-normal tracking-tight">Verifikasi email Anda</h1>
            <p class="mt-2.5 text-sm leading-relaxed text-ink/60">
                Link verifikasi telah dikirim untuk akun <span class="font-medium text-ink">{{ auth()->user()->email }}</span>.<br>
                @if(app()->environment('local'))
                    <span class="font-medium text-berry">(Mode Dev: Link ada di file storage/logs/laravel.log)</span>
                @endif
            </p>
        </div>

        @if (session('message'))
            <div role="status" class="mt-4 rounded-lg border border-leaf/25 bg-sage p-3 text-sm text-leaf">
                {{ session('message') }}
            </div>
        @endif

        <div class="mt-7 space-y-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="w-full rounded-lg bg-ink px-4 py-2.5 text-sm font-medium text-paper transition-colors hover:bg-berry focus:outline-none focus-visible:ring-2 focus-visible:ring-berry/50 focus-visible:ring-offset-2">
                    Kirim ulang link verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full rounded-lg py-2 text-sm font-medium text-ink/55 transition-colors hover:text-berry">
                    Keluar / Ganti akun
                </button>
            </form>
        </div>
    </div>
</body>
</html>
