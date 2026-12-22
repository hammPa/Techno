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
    @include('partials.analytics')
</head>
<body class="flex min-h-screen items-center justify-center bg-[#f3ede2] p-4 font-sans text-[#221a16] antialiased sm:p-6">
    <div class="js-auth-card w-full max-w-md border border-[#221a16]/15 bg-white p-8 sm:p-10">
        <a href="{{ route('home') }}" class="inline-block font-display text-2xl font-medium leading-none tracking-[-0.03em]">TemuMUA</a>

        <div class="mt-9 border-t-2 border-[#221a16] pt-5">
            <span class="block text-[10px] font-medium uppercase tracking-[0.22em] text-[#8c3d26]">Pemulihan akun</span>
            <h1 class="mt-2.5 font-display text-[2.1rem] font-normal leading-[1.04] tracking-[-0.025em]">Atur ulang password.</h1>
            <p class="mt-3 text-sm leading-6 text-[#221a16]/60">Silakan buat kata sandi baru untuk akun Anda.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-5 border-l-2 border-[#8c3d26] bg-[#f2ddd1] p-3.5 text-sm text-[#8c3d26]">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required readonly
                    class="w-full cursor-not-allowed border border-[#221a16]/10 bg-[#f3ede2] px-3.5 py-3 text-sm text-[#221a16]/60">
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Password baru</label>
                <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter"
                    class="w-full border border-[#221a16]/20 bg-white px-3.5 py-3 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-[11px] font-medium uppercase tracking-[0.14em] text-[#221a16]/55">Konfirmasi password baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi password baru"
                    class="w-full border border-[#221a16]/20 bg-white px-3.5 py-3 text-sm text-[#221a16] placeholder:text-[#221a16]/35 transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0">
            </div>

            <button type="submit"
                class="mt-2 w-full bg-[#221a16] px-4 py-3.5 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2">
                Simpan password baru
            </button>
        </form>
    </div>
    @include('partials.cookie-consent')
</body>
</html>
