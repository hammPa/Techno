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
    @include('partials.analytics')
</head>
<body class="flex min-h-screen items-center justify-center bg-[#f3ede2] p-4 font-sans text-[#221a16] antialiased sm:p-6">
    <div class="js-auth-card w-full max-w-md border border-[#221a16]/15 bg-white p-8 sm:p-10">
        <a href="{{ route('home') }}" class="inline-block font-display text-2xl font-medium leading-none tracking-[-0.03em]">TemuMUA</a>

        <div class="mt-9 border-t-2 border-[#221a16] pt-5">
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Verifikasi akun</span>
            <h1 class="mt-2.5 font-display text-[2.1rem] font-normal leading-[1.04] tracking-[-0.025em]">Verifikasi email Anda.</h1>
            <p class="mt-3 text-sm leading-6 text-[#221a16]/60">
                Link verifikasi telah dikirim untuk akun <span class="font-medium text-[#221a16]">{{ auth()->user()->email }}</span>.<br>
                @if(app()->environment('local'))
                    <span class="font-medium text-[#8c3d26]">(Mode Dev: Link ada di file storage/logs/laravel.log)</span>
                @endif
            </p>
        </div>

        @if (session('message'))
            <div role="status" class="mt-5 border-l-2 border-[#3f5f44] bg-[#e3e9df] p-3.5 text-sm text-[#3f5f44]">
                {{ session('message') }}
            </div>
        @endif

        <div class="mt-7 space-y-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="w-full bg-[#221a16] px-4 py-3.5 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2">
                    Kirim ulang link verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full border border-[#221a16]/20 py-3 text-sm font-medium text-[#221a16]/65 transition-colors hover:border-[#221a16] hover:text-[#221a16]">
                    Keluar / Ganti akun
                </button>
            </form>
        </div>
    </div>
    @include('partials.cookie-consent')
</body>
</html>
